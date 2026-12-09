<?php
/*
 * LifeBook Publishing auto-update
 * --------------------------------
 * Runs on the SiteGround server from a cron job every few minutes.
 * It reads manifest.json from the public GitHub branch "lifebooks-live"
 * (DLSCREATIVEWORKS/Faith-Clinic-Church), downloads any page file that
 * changed, checks each file's fingerprint (SHA-256) against the manifest,
 * and only then puts it in place. Afterwards it clears SiteGround's cache
 * for the folder that changed.
 *
 * Safety rules:
 *  - No passwords, keys or tokens: GitHub is read as a public website.
 *  - Only folders listed in $ALLOWED_DIRS can be written.
 *  - Only plain page files (HTML, CSS, JS, JSON, images, PDF) are written.
 *    PHP files and .htaccess are never written by this script.
 *  - Nothing is ever deleted. Review logs and backup signups on the server
 *    are not in the manifest, so they are never touched.
 *  - A file whose fingerprint doesn't match is skipped (retried next run).
 *  - Create a file named PAUSE next to this script to stop all updates.
 */

$REPO   = 'DLSCREATIVEWORKS/Faith-Clinic-Church';
$BRANCH = 'lifebooks-live';
$RAW    = "https://raw.githubusercontent.com/$REPO/$BRANCH/";
$HERE   = __DIR__;
$SITE   = dirname($HERE) . '/public_html';     // ~/www/lifebookspublishing.com/public_html
$HOST   = 'lifebookspublishing.com';
$ALLOWED_DIRS = ['living-in-agreement/'];
$ALLOWED_EXT  = ['html','css','js','json','txt','xml','jpg','jpeg','png','webp','gif','svg','ico','pdf','mp4','webm','mp3'];
$STATE  = "$HERE/state.json";
$LOG    = "$HERE/sync.log";

function logline($msg) {
    global $LOG;
    $line = date('Y-m-d H:i:s T') . "  $msg\n";
    $old = is_file($LOG) ? file($LOG) : [];
    $old = array_slice($old, -300);
    file_put_contents($LOG, implode('', $old) . $line, LOCK_EX);
    if (PHP_SAPI === 'cli') echo $line;
}

function get($url, &$code = null) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 60,
        CURLOPT_USERAGENT      => 'LifeBook-AutoUpdate/1.0',
        CURLOPT_HTTPHEADER     => ['Cache-Control: no-cache'],
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $code === 200 ? $body : false;
}

function purge($path) {
    // Ask SiteGround's cache (on this same server) to drop its saved copies.
    global $HOST;
    $done = [];
    foreach ([$HOST, "www.$HOST"] as $h) {
        foreach (['https' => 443, 'http' => 80] as $scheme => $port) {
            $ch = curl_init("$scheme://$h/" . ltrim($path, '/') . '(.*)');
            curl_setopt_array($ch, [
                CURLOPT_CUSTOMREQUEST  => 'PURGE',
                CURLOPT_RESOLVE        => ["$h:$port:127.0.0.1"],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => 0,
            ]);
            curl_exec($ch);
            $done[] = "$scheme://$h " . curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
        }
    }
    // SiteGround's own command-line tool, when the server allows it.
    if (function_exists('exec')) {
        @exec('site-tools-client domain-all update id=1 flush_cache=1 2>&1', $out, $rc);
        $done[] = "site-tools-client rc=$rc";
    }
    return implode(', ', $done);
}

if (is_file("$HERE/PAUSE")) { exit(0); }
if (!is_dir("$SITE/living-in-agreement")) { logline("Website folder not found at $SITE. Nothing changed."); exit(1); }

$lock = fopen("$HERE/.lock", 'c');
if (!flock($lock, LOCK_EX | LOCK_NB)) { exit(0); }

$manifestRaw = get($RAW . 'lifebooks-sync/manifest.json?t=' . time(), $code);
if ($manifestRaw === false) { logline("Could not read the manifest from GitHub (HTTP $code). Will try again next run."); exit(0); }
$manifest = json_decode($manifestRaw, true);
if (!is_array($manifest) || !isset($manifest['files']) || !is_array($manifest['files'])) { logline('Manifest is not valid. Nothing changed.'); exit(0); }

$state = is_file($STATE) ? (json_decode(file_get_contents($STATE), true) ?: []) : [];
$version = $manifest['version'] ?? '';
if ($version !== '' && ($state['version'] ?? '') === $version && empty($state['pending'])) { exit(0); }

$changedDirs = [];
$updated = 0; $failed = 0; $skipped = 0;

foreach ($manifest['files'] as $rel => $sha) {
    $rel = str_replace('\\', '/', $rel);
    $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
    $okDir = false;
    foreach ($ALLOWED_DIRS as $d) { if (strpos($rel, $d) === 0) { $okDir = true; $dir = $d; } }
    if (!$okDir || strpos($rel, '..') !== false || $rel[0] === '/' || !in_array($ext, $ALLOWED_EXT, true)
        || !preg_match('/^[A-Za-z0-9._\/-]+$/', $rel) || !preg_match('/^[a-f0-9]{64}$/', (string)$sha)) {
        logline("Refused $rel (not an allowed page file).");
        $skipped++;
        continue;
    }
    $dest = "$SITE/$rel";
    if (is_file($dest) && hash_file('sha256', $dest) === $sha) { continue; }

    $body = get($RAW . $rel . '?v=' . substr($sha, 0, 12), $code);
    if ($body === false || hash('sha256', $body) !== $sha) {
        logline("Skipped $rel for now (download " . ($body === false ? "failed, HTTP $code" : 'did not match its fingerprint yet') . ').');
        $failed++;
        continue;
    }
    if (!is_dir(dirname($dest))) { mkdir(dirname($dest), 0755, true); }
    $tmp = $dest . '.incoming';
    file_put_contents($tmp, $body);
    if (is_file($dest) && !is_file("$dest.before-autoupdate")) { @copy($dest, "$dest.before-autoupdate"); }
    rename($tmp, $dest);
    @chmod($dest, 0644);
    $updated++;
    $changedDirs[$dir] = true;
    logline("Updated $rel");
}

foreach (array_keys($changedDirs) as $d) {
    logline("Cleared cache for /$d: " . purge($d));
}

$state['pending'] = $failed > 0;
if ($failed === 0) { $state['version'] = $version; }
$state['last_run'] = date('c');
file_put_contents($STATE, json_encode($state, JSON_PRETTY_PRINT));

if ($updated || $failed) {
    logline("Run finished: version " . substr($version, 0, 12) . ", $updated updated, $failed waiting, $skipped refused.");
}

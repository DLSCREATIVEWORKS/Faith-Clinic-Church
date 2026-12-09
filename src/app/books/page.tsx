import Link from 'next/link'
import { NextStep, PageHero, Verse } from '@/components/Blocks'
import { site, pageMeta } from '@/lib'

export const metadata = pageMeta('Books by Dr. Lee A. Simpson', 'Books by Dr. Lee A. Simpson, pastor of Faith Clinic Church: Living in Agreement (read the free preview); Lord, Teach Us to Pray; Transformation: Change Begins Within; and a free book for new believers.', '/books/')

const preview = '/books/living-in-agreement-free-preview.pdf'

export default function Books() {
  return (
    <>
      <PageHero eyebrow="LifeBook Publishing" title="Words that lead you deeper into God.">
        <p>Books by Dr. Lee A. Simpson on prayer and spiritual transformation, written out of his prayer life, his study of Scripture, and more than 40 years of ministry.</p>
      </PageHero>

      <section id="living-in-agreement">
        <div className="wrap split">
          <div className="photo cover-shot reveal" style={{ maxWidth: 340, justifySelf: 'center' }}>
            <a href={preview} target="_blank" rel="noopener">
              <img src="/images/cover-living-in-agreement-final.jpg" alt="Book cover: Living in Agreement, How the Power of Amen Releases Healing, Miracles, and the Promises of God, by Dr. Lee A. Simpson" />
            </a>
          </div>
          <div className="prose reveal">
            <p className="tag">New release · December 15, 2026</p>
            <h2>Living in Agreement</h2>
            <p><i>How the Power of Amen Releases Healing, Miracles, and the Promises of God</i></p>
            <p>The prayer might take two minutes. The agreement may have to hold for months. Dr. Simpson shows you what amen really means, and how to keep agreeing with God after you say it: in the hospital room, at the kitchen table, and in the long wait before the answer comes.</p>
            <p>Pray. Believe. Agree. Receive. Read the Introduction and Chapter One free, today.</p>
            <div className="cta" style={{ marginTop: 6 }}>
              <a className="btn gold" href={preview} target="_blank" rel="noopener">Read the free preview</a>
              <a className="btn line" href={preview} download>Download the PDF</a>
            </div>
            <p style={{ fontSize: '.9rem', marginTop: 10 }}>Free PDF, 26 pages. The complete book arrives December 15, 2026, on Amazon and from LifeBook Publishing.</p>
          </div>
        </div>
      </section>

      <section className="alt">
        <div className="wrap">
          <div className="sec-head reveal">
            <h2>More from Dr. Simpson</h2>
          </div>
          <div className="shelf">
            <a className="book reveal" href={site.ltutp}>
              <div className="cover"><img src="/images/cover-lord-teach-us-to-pray.jpg" alt="Book cover: Lord, Teach Us to Pray by Dr. Lee A. Simpson" /></div>
              <p className="tag">Prayer · Intimacy · Presence</p>
              <h3>Lord, Teach Us to Pray</h3>
              <p>A journey to the heart of intimacy with God. Prayer as a living conversation, not a duty. Paperback $12.99 · Kindle $7.99 on Amazon.</p>
            </a>
            <a className="book reveal" href={site.transformation}>
              <div className="cover"><img src="/images/cover-transformation.jpg" alt="Book cover: Transformation, Change Begins Within" /></div>
              <p className="tag">Identity · Growth · Renewal</p>
              <h3>Transformation: Change Begins Within</h3>
              <p>The journey to your best self. Spirit-led growth into the person God created you to be. Available on Amazon.</p>
            </a>
            <div className="book reveal">
              <div className="cover text"><b>They Are Not Aliens</b><span>Spiritual warfare</span></div>
              <p className="tag">Coming soon</p>
              <h3>They Are Not Aliens</h3>
              <p>Spiritual warfare prayers and biblical teaching for believers in an era of UFO disclosure.</p>
            </div>
            <a className="book reveal" href={site.newBelievers}>
              <div className="cover"><img src="/images/cover-new-believers.jpg" alt="Book cover: I Gave My Life to Jesus. Now What?" /></div>
              <p className="tag">Free ebook</p>
              <h3>I Gave My Life to Jesus. Now What?</h3>
              <p>A new believer&rsquo;s guide to knowing God, growing in faith, and living the Christian life.</p>
            </a>
          </div>
          <div className="cta">
            <a className="btn line" href={site.books}>Visit LifeBook Publishing</a>
          </div>
        </div>
      </section>

      <section>
        <div className="wrap" style={{ maxWidth: 760 }}>
          <Verse text="One thing I have asked of the Lord, that will I seek after." cite="Psalm 27:4" />
        </div>
      </section>
      <NextStep />
    </>
  )
}

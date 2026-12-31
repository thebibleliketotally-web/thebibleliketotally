<?php
if (!defined('ABSPATH')) exit;
tblt_meta('The Bible, Like Totally — A Totally Chill Take on Timeless Truth', 'The entire Bible — in a totally chill, relatable voice. Verse by verse, rooted in the KJV, re-imagined in modern language. Read the first 5 chapters of Genesis free, join to read all 66 Books, or listen on YouTube.');
add_action('wp_head', function () { ?>
<style>
  /* ── HERO ── */
  .hero {
    background: linear-gradient(135deg, var(--navy) 0%, #2A3F6F 40%, #1A4A6B 70%, #0E3D4F 100%);
    min-height: 90vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 80px 60px;
  }
  .hero::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 700px; height: 700px;
    background: radial-gradient(circle, rgba(14,155,138,0.14) 0%, transparent 70%);
    pointer-events: none;
  }
  .hero::after {
    content: '';
    position: absolute;
    bottom: -30%; left: -5%;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(91,45,142,0.18) 0%, transparent 70%);
    pointer-events: none;
  }
  .hero-content {
    max-width: 660px;
    position: relative;
    z-index: 2;
    animation: fadeInUp 0.8s ease both;
  }
  .hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(14,155,138,0.18);
    border: 1px solid rgba(14,155,138,0.35);
    color: #5EEAD4;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 28px;
  }
  .hero-badge .dot {
    width: 6px; height: 6px;
    background: var(--teal);
    border-radius: 50%;
    animation: pulse 2s infinite;
  }
  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(44px, 5.5vw, 74px);
    font-weight: 900;
    color: var(--white);
    line-height: 1.07;
    margin-bottom: 10px;
  }
  .hero h1 .highlight { color: var(--teal); font-style: italic; }
  .hero-tagline {
    font-family: 'Dancing Script', cursive;
    font-size: clamp(22px, 2.8vw, 30px);
    color: var(--amber);
    margin-bottom: 26px;
    display: block;
  }
  .hero-desc {
    font-size: 17px;
    color: rgba(255,255,255,0.76);
    line-height: 1.78;
    margin-bottom: 44px;
    max-width: 540px;
  }
  .hero-desc strong { color: var(--white); }
  .hero-buttons { display: flex; gap: 14px; flex-wrap: wrap; align-items: center; }
  .hero-stats {
    display: flex;
    gap: 40px;
    margin-top: 52px;
    padding-top: 36px;
    border-top: 1px solid rgba(255,255,255,0.1);
  }
  .hero-stat .number {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    font-weight: 900;
    color: var(--white);
    display: block;
    line-height: 1;
  }
  .hero-stat .label {
    font-size: 11px;
    color: rgba(255,255,255,0.5);
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-top: 4px;
  }
  .hero-visual {
    position: absolute;
    right: 60px;
    top: 0;
    bottom: 0;
    z-index: 2;
    animation: fadeInRight 1s ease 0.3s both;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 20px;
    padding: 24px 0;
  }
  .verse-card {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 24px;
    padding: 28px 34px;
    max-width: 400px;
    position: relative;
  }
  .verse-card .verse-tag {
    display: inline-block;
    background: rgba(14,155,138,0.18);
    color: #5EEAD4;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 50px;
    margin-bottom: 18px;
  }
  .verse-card p {
    font-family: 'Playfair Display', serif;
    font-size: 17px;
    font-style: italic;
    color: var(--white);
    line-height: 1.6;
    margin-bottom: 14px;
  }
  .verse-card .verse-ref {
    font-family: 'Dancing Script', cursive;
    font-size: 22px;
    color: var(--amber);
  }

  /* ── ABOUT ── */
  .about-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
    background: var(--white);
  }
  .about-features { display: flex; flex-direction: column; gap: 18px; margin-top: 36px; }
  .feature-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 18px 22px;
    background: var(--off-white);
    border-radius: 14px;
    border-left: 4px solid var(--teal);
    transition: transform 0.2s;
  }
  .feature-item:hover { transform: translateX(4px); }
  .feature-item:nth-child(2) { border-left-color: var(--purple); }
  .feature-item:nth-child(3) { border-left-color: var(--amber); }
  .feature-icon { font-size: 22px; flex-shrink: 0; margin-top: 2px; }
  .feature-text h4 { font-size: 14px; font-weight: 800; color: var(--navy); margin-bottom: 3px; }
  .feature-text p { font-size: 13px; color: var(--text-muted); line-height: 1.6; }
  .about-card-main {
    background: var(--navy);
    border-radius: 24px;
    padding: 44px 40px;
    color: var(--white);
    position: relative;
    overflow: hidden;
  }
  .about-card-main::before {
    content: '';
    position: absolute;
    top: -50px; right: -50px;
    width: 180px; height: 180px;
    background: radial-gradient(circle, rgba(14,155,138,0.25) 0%, transparent 70%);
  }
  .about-card-main::after {
    content: '';
    position: absolute;
    bottom: -40px; left: -40px;
    width: 150px; height: 150px;
    background: radial-gradient(circle, rgba(91,45,142,0.22) 0%, transparent 70%);
  }
  .about-card-main .card-label {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--teal);
    margin-bottom: 18px;
    display: block;
  }
  .about-card-main blockquote {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-style: italic;
    line-height: 1.7;
    color: var(--white);
    margin-bottom: 20px;
    position: relative;
    z-index: 1;
  }
  .about-card-main .quote-source {
    font-family: 'Dancing Script', cursive;
    font-size: 19px;
    color: var(--amber);
  }
  .about-card-floating {
    position: absolute;
    bottom: -24px; right: -24px;
    background: var(--teal);
    border-radius: 16px;
    padding: 18px 22px;
    color: var(--white);
    box-shadow: 0 12px 36px rgba(14,155,138,0.28);
    z-index: 2;
  }
  .about-card-floating .big-number {
    font-family: 'Playfair Display', serif;
    font-size: 34px;
    font-weight: 900;
    display: block;
    line-height: 1;
  }
  .about-card-floating .small-label { font-size: 11px; font-weight: 700; opacity: 0.85; }
  .about-visual { position: relative; padding-bottom: 32px; }

  /* ── TESTAMENT CARDS ── */
  .testament-section { background: var(--off-white); text-align: center; }
  .testament-header { margin-bottom: 52px; }
  .testament-header .section-subtitle { margin: 0 auto; }
  .testament-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    max-width: 860px;
    margin: 0 auto;
  }
  .testament-card {
    border-radius: 24px;
    padding: 48px 44px;
    text-align: left;
    text-decoration: none;
    position: relative;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    display: block;
  }
  .testament-card:hover { transform: translateY(-6px); box-shadow: 0 24px 56px rgba(27,42,74,0.18); }
  .testament-card.old { background: linear-gradient(135deg, var(--navy) 0%, #2A3F6F 100%); }
  .testament-card.new { background: linear-gradient(135deg, var(--purple) 0%, #3D1F6E 100%); }
  .testament-card::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 180px; height: 180px;
    background: radial-gradient(circle, rgba(255,255,255,0.07) 0%, transparent 70%);
  }
  .testament-card .t-label {
    font-size: 10px; font-weight: 800; letter-spacing: 2.5px;
    text-transform: uppercase; color: rgba(255,255,255,0.48);
    margin-bottom: 14px; display: block;
  }
  .testament-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 32px; font-weight: 900;
    color: var(--white); margin-bottom: 10px; line-height: 1.1;
  }
  .testament-card p { font-size: 14px; color: rgba(255,255,255,0.62); line-height: 1.65; margin-bottom: 28px; }
  .testament-card .book-count {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.14);
    color: var(--white);
    padding: 8px 16px; border-radius: 50px;
    font-size: 13px; font-weight: 700;
  }
  .testament-card.old .book-count { border-color: rgba(14,155,138,0.4); color: #5EEAD4; }
  .testament-card.new .book-count { border-color: rgba(201,146,26,0.4); color: #FCD34D; }
  .testament-arrow {
    position: absolute; bottom: 44px; right: 44px;
    width: 42px; height: 42px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px;
    transition: background 0.2s, transform 0.2s;
    color: white;
  }
  .testament-card:hover .testament-arrow { background: rgba(255,255,255,0.18); transform: translateX(4px); }

  /* ── YOUTUBE SECTION ── */
  .youtube-section { background: var(--off-white); text-align: center; }
  .youtube-btn {
    display: inline-flex; align-items: center; gap: 10px;
    background: #FF0000; color: var(--white);
    padding: 15px 34px; border-radius: 50px;
    font-weight: 800; font-size: 15px; text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 8px 28px rgba(255,0,0,0.22);
    margin-bottom: 52px;
    font-family: 'Nunito', sans-serif;
  }
  .youtube-btn:hover { background: #CC0000; transform: translateY(-2px); }
  .books-grid {
    display: flex; flex-wrap: wrap; gap: 10px;
    max-width: 860px; margin: 0 auto; justify-content: center;
  }
  .book-pill {
    background: var(--white);
    border: 1.5px solid rgba(27,42,74,0.12);
    border-radius: 50px;
    padding: 7px 16px;
    font-size: 12px; font-weight: 700; color: var(--navy);
    transition: all 0.2s; cursor: pointer; text-decoration: none;
    display: inline-block;
  }
  .book-pill:hover { background: var(--navy); color: var(--white); border-color: var(--navy); transform: scale(1.05); }
  .book-pill.teal { border-color: var(--teal); color: var(--teal); }
  .book-pill.teal:hover { background: var(--teal); color: var(--white); }
  .book-pill.purple { border-color: var(--purple); color: var(--purple); }
  .book-pill.purple:hover { background: var(--purple); color: var(--white); }
  .book-pill.amber { border-color: var(--amber); color: var(--amber); }
  .book-pill.amber:hover { background: var(--amber); color: var(--white); }

  @media (max-width: 900px) {
    .hero { padding: 60px 24px; min-height: auto; }
    .hero-visual { display: none; }
    .hero { justify-content: center; text-align: center; }
    .hero-content { margin: 0 auto; }
    .hero-desc { margin-left: auto; margin-right: auto; }
    .hero-buttons { justify-content: center; }
    .hero-stats { justify-content: center; }
    .about-section { grid-template-columns: 1fr; gap: 40px; }
    .testament-grid { grid-template-columns: 1fr; }
  }
</style>
<?php }, 30);
get_header();
?>
<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">
      <span class="dot"></span>
      All 66 Books of the Bible
    </div>
    <h1>The Bible.<br><span class="highlight">Like Totally.</span></h1>
    <span class="hero-tagline">A totally chill take on timeless truth.</span>
    <p class="hero-desc">
      The Bible can feel intimidating. Old language. Long chapters. Hard-to-follow stories.
      <strong>The Bible, Like Totally</strong> was created to change that — verse by verse,
      in a voice that feels familiar, modern, and surprisingly relatable.
    </p>
    <div class="hero-buttons">
      <a href="<?php echo esc_url(home_url('/old-testament/genesis/')); ?>" class="btn-primary">📖 Read Genesis 1–5 Free</a>
      <a href="https://www.youtube.com/@TheBibleLikeTotally" target="_blank" class="btn-ghost yt-solid">🎧 Listen on YouTube</a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat">
        <span class="number">66</span>
        <span class="label">Books of the Bible</span>
      </div>
      <div class="hero-stat">
        <span class="number">1,189</span>
        <span class="label">Chapters covered</span>
      </div>
      <div class="hero-stat">
        <span class="number">KJV</span>
        <span class="label">Original text foundation</span>
      </div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="verse-card">
      <span class="verse-tag">Featured Verse</span>
      <p>"The LORD is, like, totally my shepherd — so I’m not gonna be wanting for anything. … Surely goodness and mercy are gonna be, like, following me around every single day of my life — and I’m gonna dwell in the house of the LORD forever."</p>
      <span class="verse-ref">Psalm 23:1, 6</span>
    </div>
    <div class="verse-card">
      <span class="verse-tag">Featured Verse</span>
      <p>"God totally loved the world so much that he gave his one and only Son, so that anyone who, like, believes in him will not perish but will have everlasting forever life, bro."</p>
      <span class="verse-ref">John 3:16</span>
    </div>
  </div>
</section>

<!-- TRUST BAR -->
<div class="trust-bar">
  <div class="trust-item"><span class="icon">📖</span> Rooted in the KJV</div>
  <div class="trust-item"><span class="icon">🌊</span> Modern Language</div>
  <div class="trust-item"><span class="icon">🎧</span> Audio on <a class="yt-pill" href="https://www.youtube.com/@TheBibleLikeTotally" target="_blank" rel="noopener">YouTube</a></div>
  <div class="trust-item"><span class="icon">✝️</span> Respectful &amp; Sincere</div>
  <div class="trust-item"><span class="icon">💛</span> Free Sample: Genesis 1–5</div>
</div>

<!-- ABOUT SECTION -->
<section class="about-section fade-in">
  <div class="about-content">
    <span class="section-label">About This Translation</span>
    <h2 class="section-title">Scripture that sounds like <em>real life.</em></h2>
    <p class="section-subtitle">
      Every verse is rooted in the original King James Version text and re-imagined
      with lighthearted language, modern expressions, and a gentle wink of fun —
      while always honoring the core meaning of Scripture.
    </p>
    <div class="about-features">
      <div class="feature-item">
        <span class="feature-icon">💬</span>
        <div class="feature-text">
          <h4>Everyday Conversational Tone</h4>
          <p>Natural language that sounds like a friend telling you the story — not a textbook reading at you.</p>
        </div>
      </div>
      <div class="feature-item">
        <span class="feature-icon">❤️</span>
        <div class="feature-text">
          <h4>Creative Vibe, Respectful Heart</h4>
          <p>Playful and fun on the outside. Completely sincere on the inside. The truth never gets lost.</p>
        </div>
      </div>
      <div class="feature-item">
        <span class="feature-icon">📚</span>
        <div class="feature-text">
          <h4>Not a Replacement — A Conversation</h4>
          <p>Think of it like a commentary in the form of a chat. Use it alongside your traditional Bible.</p>
        </div>
      </div>
    </div>
  </div>
  <div class="about-visual">
    <div class="about-card-main">
      <span class="card-label">How it opens — Genesis 1:1–4</span>
      <blockquote>
        "So, like, in the beginning, God, you know, totally created the heavens and the earth. Then God was all, 'Let there be light,' and boom, there was light. And God saw the light, and He was like, 'WHOA, this is, like, so good!'"
      </blockquote>
      <span class="quote-source">Genesis 1:1–4 — The Bible, Like Totally</span>
    </div>
    <div class="about-card-floating">
      <span class="big-number">66</span>
      <span class="small-label">Books Available</span>
    </div>
  </div>
</section>

<!-- TESTAMENT NAVIGATION -->
<section class="testament-section fade-in">
  <div class="testament-header">
    <span class="section-label">Explore the Scripture</span>
    <h2 class="section-title">Where would you like to start?</h2>
    <p class="section-subtitle">All 66 Books of the Bible in a totally chill, relatable voice. Pick a Testament and dive in.</p>
  </div>
  <div class="testament-grid">
    <a href="<?php echo esc_url(home_url('/old-testament/')); ?>" class="testament-card old">
      <span class="t-label">39 Books</span>
      <h3>Old Testament</h3>
      <p>From Creation to the Prophets — the foundation of everything. Genesis, Exodus, Psalms, Daniel, and 35 more Books waiting for you.</p>
      <span class="book-count">🌊 Start with Genesis</span>
      <div class="testament-arrow">→</div>
    </a>
    <a href="<?php echo esc_url(home_url('/new-testament/')); ?>" class="testament-card new">
      <span class="t-label">27 Books</span>
      <h3>New Testament</h3>
      <p>The Gospels, the Letters, and Revelation — the story of Jesus and the early church in a voice that finally makes it click.</p>
      <span class="book-count">✨ Start with Matthew</span>
      <div class="testament-arrow">→</div>
    </a>
  </div>
</section>

<!-- FEATURED VERSE -->
<section class="verse-section fade-in">
  <div class="inner">
    <blockquote>
      "Blessed is that person who's totally not cruising with shady vibes, not, like, standing around with the troublemakers — instead, they're, like, totally stoked on the LORD's whole deal, meditating on His law day and night, just soaking it all in."
    </blockquote>
    <span class="cite">Psalm 1:1–2</span>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/psalms/" class="btn-white">📖 Read All of Psalms</a>
  </div>
</section>

<!-- REVIEWS -->
<section style="background:var(--white); padding:90px 60px; text-align:center;" class="fade-in">
  <span class="section-label">What People Are Saying</span>
  <h2 class="section-title" style="margin-bottom:52px;">Real readers. Real reactions.</h2>
  <div class="reviews-grid">
    <div class="review-card">
      <div class="review-stars">★★★★★</div>
      <p class="review-text">"It actually connects to real life instead of feeling super old-school. It's a great supplemental tool alongside traditional translations."</p>
      <div class="review-author">Sally M.</div>
      <div class="review-location">Oklahoma</div>
    </div>
    <div class="review-card teal-bg">
      <div class="review-stars">★★★★★</div>
      <p class="review-text">"I like that it explains things without talking down to you. I actually finished a whole chapter, which is new for me."</p>
      <div class="review-author">Haylee K.</div>
      <div class="review-location">Texas</div>
    </div>
    <div class="review-card">
      <div class="review-stars">★★★★★</div>
      <p class="review-text">"It keeps the structure of Scripture while making it feel fresh, relatable, and easy to understand."</p>
      <div class="review-author">Jon D.</div>
      <div class="review-location">Arizona</div>
    </div>
    <div class="review-card purple-bg">
      <div class="review-stars">★★★★★</div>
      <p class="review-text">"This helped me understand stories I've heard my whole life but never really got — and it doesn't feel like homework."</p>
      <div class="review-author">Zac J.</div>
      <div class="review-location">North Carolina</div>
    </div>
  </div>
</section>

<!-- YOUTUBE SECTION -->
<section class="youtube-section fade-in">
  <span class="section-label">Now on <a class="yt-pill" href="https://www.youtube.com/@TheBibleLikeTotally" target="_blank" rel="noopener">YouTube</a></span>
  <h2 class="section-title" style="margin-bottom:16px;">Prefer to <em>listen?</em></h2>
  <p class="section-subtitle" style="margin:0 auto 40px;">Listen to the Books of the Bible on our <a class="yt-pill" href="https://www.youtube.com/@TheBibleLikeTotally" target="_blank" rel="noopener">YouTube</a> channel, with more added as they're released. Perfect for commutes, workouts, or just chilling at home.</p>
  <a href="https://www.youtube.com/@TheBibleLikeTotally" class="youtube-btn" target="_blank">▶ Listen on YouTube</a>
  <div class="books-grid">
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/genesis/" class="book-pill teal">Genesis</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/exodus/" class="book-pill">Exodus</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/leviticus/" class="book-pill">Leviticus</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/numbers/" class="book-pill amber">Numbers</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/deuteronomy/" class="book-pill">Deuteronomy</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/joshua/" class="book-pill purple">Joshua</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/judges/" class="book-pill">Judges</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/ruth/" class="book-pill teal">Ruth</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/i-samuel/" class="book-pill">1 Samuel</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/ii-samuel/" class="book-pill">2 Samuel</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/i-kings/" class="book-pill amber">1 Kings</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/ii-kings/" class="book-pill">2 Kings</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/i-chronicles/" class="book-pill">1 Chronicles</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/ii-chronicles/" class="book-pill purple">2 Chronicles</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/ezra/" class="book-pill">Ezra</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/nehemiah/" class="book-pill teal">Nehemiah</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/esther/" class="book-pill">Esther</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/job/" class="book-pill amber">Job</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/psalms/" class="book-pill">Psalms</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/proverbs/" class="book-pill purple">Proverbs</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/ecclesiastes/" class="book-pill">Ecclesiastes</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/song-of-solomon/" class="book-pill teal">Song of Solomon</a>
    <a href="<?php echo esc_url(home_url('/')); ?>old-testament/daniel/" class="book-pill amber">Daniel</a>
    <a href="<?php echo esc_url(home_url('/new-testament/')); ?>" class="book-pill purple">+ 43 more Books →</a>
  </div>
</section>

<!-- EMAIL SIGNUP -->
<section class="signup-section fade-in">
  <div class="signup-inner">
    <span class="section-label">Stay in the Know</span>
    <h2 class="section-title">Like, totally stay in the know.</h2>
    <p class="section-subtitle">Join our email list.</p>
    <div class="signup-form">
      <?php
      $tblt_kit = do_shortcode('[convertkit form="10032240"]');
      if (trim($tblt_kit) !== '') { echo $tblt_kit; } else { ?>
      <a href="https://the-bible-like-totally.kit.com/66062f99f6" class="btn-primary" style="border-radius:50px; padding:15px 28px; font-size:14px; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:8px; background:var(--teal); color:var(--white); box-shadow:0 8px 28px rgba(14,155,138,0.3); font-family:'Nunito',sans-serif;">Subscribe 🌊</a>
      <?php } ?>
    </div>
    <p class="signup-note">No spam. No weirdness. Just Scripture, like totally delivered to your inbox.</p>
  </div>
</section>

<!-- FOOTER -->
<?php get_footer(); ?>

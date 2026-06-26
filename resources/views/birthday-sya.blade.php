<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Happy Birthday Kawan! 🐱</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Pacifico&display=swap" rel="stylesheet"/>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Nunito', sans-serif;
      background: #fff0f6;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* ── Confetti ── */
    .confetti-container {
      position: fixed;
      top: 0; left: 0; width: 100%; height: 100%;
      pointer-events: none;
      z-index: 0;
      overflow: hidden;
    }
    .confetti-piece {
      position: absolute;
      top: -20px;
      width: 10px; height: 10px;
      border-radius: 50%;
      animation: fall linear infinite;
    }
    @keyframes fall {
      to { transform: translateY(110vh) rotate(720deg); opacity: 0; }
    }

    /* ── Layout ── */
    .page {
      position: relative;
      z-index: 1;
      max-width: 680px;
      margin: 0 auto;
      padding: 2rem 1rem 4rem;
    }

    /* ── Hero ── */
    .hero {
      text-align: center;
      padding: 2rem 1rem 1rem;
      animation: fadeInDown 0.8s ease;
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .cat-face {
      font-size: 5rem;
      display: inline-block;
      animation: bounce 2s ease-in-out infinite;
      filter: drop-shadow(0 4px 8px rgba(255,105,180,.3));
    }
    @keyframes bounce {
      0%,100% { transform: translateY(0) rotate(-5deg); }
      50%      { transform: translateY(-12px) rotate(5deg); }
    }

    .title {
      font-family: 'Pacifico', cursive;
      font-size: 2.2rem;
      color: #d63384;
      margin: .5rem 0 .25rem;
      text-shadow: 3px 3px 0 #ffb3d1;
      line-height: 1.2;
    }
    .subtitle {
      font-size: 1.1rem;
      color: #e91e8c;
      font-weight: 700;
      letter-spacing: .5px;
    }

    .paw-divider {
      text-align: center;
      font-size: 1.3rem;
      margin: .8rem 0;
      color: #ff69b4;
      letter-spacing: 4px;
    }

    /* ── Balloon row ── */
    .balloon-row {
      display: flex;
      justify-content: center;
      gap: .5rem;
      font-size: 2.2rem;
      margin: 1rem 0;
      animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
      0%,100% { transform: translateY(0); }
      50%      { transform: translateY(-8px); }
    }

    /* ── Quote box ── */
    .message-box {
      background: linear-gradient(135deg, #fff0f8, #ffe0ee);
      border-radius: 20px;
      padding: 1.25rem 1.5rem;
      border-left: 5px solid #ff69b4;
      font-size: .95rem;
      color: #555;
      line-height: 1.85;
      font-weight: 600;
      font-style: italic;
    }

    /* ── Cat row ── */
    .cat-row {
      display: flex;
      justify-content: center;
      gap: 1rem;
      font-size: 2rem;
      margin: .5rem 0 1rem;
      animation: wiggle 3s ease-in-out infinite;
    }
    @keyframes wiggle {
      0%,100% { transform: scale(1); }
      50%      { transform: scale(1.1); }
    }

    /* ── Cards ── */
    .card {
      background: #fff;
      border-radius: 24px;
      padding: 1.5rem;
      margin: 1rem 0;
      box-shadow: 0 6px 30px rgba(255,105,180,.18);
      border: 2px solid #ffe0f0;
      animation: fadeInUp 0.7s ease both;
    }
    .card:nth-child(1) { animation-delay: .10s; }
    .card:nth-child(2) { animation-delay: .25s; }
    .card:nth-child(3) { animation-delay: .40s; }
    .card:nth-child(4) { animation-delay: .55s; }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .card-header {
      display: flex;
      align-items: center;
      gap: .75rem;
      margin-bottom: 1rem;
    }
    .card-icon {
      font-size: 2rem;
      background: linear-gradient(135deg, #ff9ecb, #ff69b4);
      width: 52px; height: 52px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(255,105,180,.3);
    }
    .card-title {
      font-family: 'Pacifico', cursive;
      font-size: 1.25rem;
      color: #c2185b;
    }

    .doa-text {
      font-size: .95rem;
      color: #444;
      line-height: 1.8;
      font-weight: 600;
    }
    .highlight { color: #d63384; font-weight: 800; }
    .star-accent { color: #FFD700; font-size: 1.1rem; }

    /* ── Button ── */
    .wish-btn {
      display: block;
      width: 100%;
      padding: 1rem;
      background: linear-gradient(135deg, #ff69b4, #d63384);
      color: #fff;
      font-family: 'Pacifico', cursive;
      font-size: 1.1rem;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      margin-top: 1.5rem;
      box-shadow: 0 6px 20px rgba(214,51,132,.4);
      transition: transform .2s, box-shadow .2s;
      letter-spacing: .5px;
    }
    .wish-btn:hover  { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(214,51,132,.5); }
    .wish-btn:active { transform: translateY(0); }

    /* ── Sparkle popup ── */
    .sparkle-popup {
      display: none;
      text-align: center;
      font-size: 2.5rem;
      animation: pop .5s ease;
      margin-top: 1rem;
    }
    @keyframes pop {
      0%  { transform: scale(0); opacity: 0; }
      70% { transform: scale(1.2); }
      100%{ transform: scale(1);  opacity: 1; }
    }

    /* ── Footer ── */
    .footer-cat {
      text-align: center;
      margin-top: 2rem;
      font-size: .85rem;
      color: #f48fb1;
      font-weight: 700;
    }
    .paw-prints { font-size: 1.4rem; letter-spacing: 6px; display: block; margin-bottom: .3rem; }

    /* ── Responsive ── */
    @media (max-width: 480px) {
      .title { font-size: 1.7rem; }
      .cat-face { font-size: 3.5rem; }
      .card { padding: 1.2rem; }
    }
  </style>
</head>
<body>

<div class="confetti-container" id="confetti"></div>

<div class="page">

  {{-- Hero Section --}}
  <div class="hero">
    <div class="cat-face">🐱</div>
    <h1 class="title">Happy Birthday!</h1>
    <p class="subtitle">✨ Untuk Kawan Terbaik Aku ✨</p>
    <div class="paw-divider">🐾 🐾 🐾</div>

    <div class="balloon-row">🎈🎂🎁🎉🎈</div>

    <div class="message-box">
      "Meow~ On your special day, semoga semua impian dan harapan kau jadi kenyataan.
      Kau memang the best friend yang pernah ada dalam hidup aku — lagi best dari kucing pun! 🐾✨"
    </div>
  </div>

  <div class="cat-row">😺 😻 😸 😺</div>

  {{-- Doa Kerjaya --}}
  <div class="card">
    <div class="card-header">
      <div class="card-icon">💼</div>
      <div class="card-title">Doa untuk Kerjaya</div>
    </div>
    <p class="doa-text">
      <span class="star-accent">✦</span>
      Semoga Allah bukakan <span class="highlight">pintu rezeki yang luas</span> untuk kau,
      and every effort yang kau buat tu diberkati and rewarded in the best way possible.<br><br>
      <span class="star-accent">✦</span>
      May you land a career yang <span class="highlight">kau betul-betul passionate about</span>
      — kerja yang buat kau excited nak bangun pagi, bukan drag je. That's the dream, kan? 🐾<br><br>
      <span class="star-accent">✦</span>
      Dengan kerja keras kau yang memang dah terbukti, semoga nama kau
      <span class="highlight">dikenali ramai</span> and people always say, "eh, dia memang top lah!" 🌟
    </p>
  </div>

  {{-- Doa Pengajian --}}
  <div class="card">
    <div class="card-header">
      <div class="card-icon">📚</div>
      <div class="card-title">Doa untuk Pengajian</div>
    </div>
    <p class="doa-text">
      <span class="star-accent">✦</span>
      Semoga every subject yang kau belajar tu <span class="highlight">senang je nak faham</span>
      and stick dalam kepala kau macam kucing yang tak pernah lupa jalan balik rumah. 🏠<br><br>
      <span class="star-accent">✦</span>
      May your assignments, exams, and thesis all go <span class="highlight">smooth and lancar</span> —
      and semoga all your lecturers suka kau, sebab kau memang layak dapat yang terbaik!<br><br>
      <span class="star-accent">✦</span>
      Semoga kau grad dengan <span class="highlight">result yang membanggakan</span>,
      and ilmu yang kau dapat tu bermanfaat untuk diri sendiri, keluarga, and orang ramai. Amin! 🎓
    </p>
  </div>

  {{-- Doa Yang Terbaik --}}
  <div class="card">
    <div class="card-header">
      <div class="card-icon">✨</div>
      <div class="card-title">Doa yang Terbaik</div>
    </div>
    <p class="doa-text">
      <span class="star-accent">✦</span>
      Semoga hidup kau dipenuhi dengan <span class="highlight">ketenangan dan kebahagiaan</span>
      — the kind of happiness yang genuine, bukan yang surface-level je. 🌸<br><br>
      <span class="star-accent">✦</span>
      May Allah grant kau <span class="highlight">kesihatan yang baik</span>, sebab without health,
      nothing else matters kan? Stay healthy, stay happy, and keep being the amazing person you are! 💪🐾<br><br>
      <span class="star-accent">✦</span>
      Semoga every chapter baru dalam hidup kau lebih <span class="highlight">indah dari sebelumnya</span>,
      and semua yang terbaik tu datang pada masa yang paling perfect untuk kau. Trust the process! ✨
    </p>
  </div>

  {{-- Penutup dari Kawan --}}
  <div class="card">
    <div class="card-header">
      <div class="card-icon">🌟</div>
      <div class="card-title">From Your Best Friend</div>
    </div>
    <p class="doa-text">
      Hari ni kau dah bertambah <span class="highlight">satu tahun lagi wise, lagi awesome, and lagi kuat</span>.
      Every doa yang orang ucapkan hari ni adalah bukti yang kau memang disayangi ramai. 🤍<br><br>
      Just like a cat yang always lands on its feet no matter how high the fall —
      <span class="highlight">kau pun akan okay</span> dalam apa jua dugaan yang datang dalam hidup kau.<br><br>
      <em>Happy Birthday, kawan terbaik aku! Semoga Allah sentiasa jaga dan lindungi kau. 🐾✨</em>
    </p>

    <button class="wish-btn" onclick="makeAWish()">🐱 Tiup Lilin Birthday! 🎂</button>
    <div class="sparkle-popup" id="sparkle">
      🎊 🎉 🐱 🌟 🎈 ✨<br>
      <span style="font-family:'Nunito';font-size:1rem;color:#d63384;font-weight:800;">
        Happy Birthday, kawan terbaik! May all your duas be answered! 🐾
      </span>
    </div>
  </div>

  <div class="footer-cat">
    <span class="paw-prints">🐾 🐾 🐾 🐾 🐾</span>
    Made with so much sayang — as many as cats in this world 🐱✨
  </div>

</div>

{{-- JavaScript --}}
<script>
  const colors = ['#ff69b4','#ffb3d1','#ff85c2','#ffd6e8','#ff4499','#ffcc00','#ff6eb4'];

  function makeAWish() {
    document.getElementById('sparkle').style.display = 'block';
    launchBurst(80);
  }

  function launchBurst(count) {
    const container = document.getElementById('confetti');
    for (let i = 0; i < count; i++) {
      const p = document.createElement('div');
      p.className = 'confetti-piece';
      p.style.left   = Math.random() * 100 + 'vw';
      p.style.width  = (Math.random() * 10 + 6) + 'px';
      p.style.height = (Math.random() * 10 + 6) + 'px';
      p.style.background  = colors[Math.floor(Math.random() * colors.length)];
      p.style.borderRadius = Math.random() > 0.5 ? '50%' : '2px';
      p.style.animationDuration = (Math.random() * 2 + 1.5) + 's';
      p.style.animationDelay   = (Math.random() * 0.5) + 's';
      container.appendChild(p);
      setTimeout(() => p.remove(), 4000);
    }
  }

  // Confetti ringan masa page load
  window.addEventListener('load', () => {
    for (let i = 0; i < 20; i++) {
      setTimeout(() => launchBurst(1), i * 250);
    }
  });
</script>

</body>
</html>
<?php
header('Content-Type: text/html; charset=utf-8');
$catalog = json_decode(file_get_contents(__DIR__ . '/apps_catalog.json'), true) ?: ['apps' => []];
$apps = $catalog['apps'] ?? [];
$liveApps = array_values(array_filter($apps, fn($a) => !empty($a['is_live'])));
$soonApps = array_values(array_filter($apps, fn($a) => empty($a['is_live'])));
$cats = $catalog['categories'] ?? [];
$totalCount = count($apps);
$liveCount = count($liveApps);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>متجر ومنظومة تطبيقات النمر الرسمية على App Store | المهندس محمود النمر</title>
<meta name="description" content="استكشف وحمّل أكثر من <?= $liveCount ?> تطبيقاً رسمياً على Apple App Store من تطوير المهندس محمود النمر — شركة النمر للحلول الرقمية (elnemer-ai.com).">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #050914;
    --bg2: #0b1428;
    --card: #0f1c36;
    --border: rgba(250, 204, 21, 0.22);
    --gold: #facc15;
    --gold2: #eab308;
    --green: #10b981;
    --txt: #f8fafc;
    --muted: #94a3b8;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Cairo', sans-serif;
    background: radial-gradient(circle at top, #102042 0%, var(--bg) 55%);
    color: var(--txt);
    min-height: 100vh;
    line-height: 1.7;
  }
  .hero {
    padding: 54px 20px 38px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    background: linear-gradient(180deg, rgba(250,204,21,0.08) 0%, rgba(5,9,20,0) 100%);
  }
  .badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(250,204,21,0.12);
    border: 1px solid var(--gold);
    color: var(--gold);
    padding: 6px 20px; border-radius: 999px;
    font-size: 13.5px; font-weight: 800; margin-bottom: 16px;
  }
  h1 { font-size: clamp(26px, 4vw, 42px); font-weight: 900; margin-bottom: 10px; color: #fff; }
  h1 span { color: var(--gold); }
  .sub { max-width: 760px; margin: 0 auto 24px; color: #cbd5e1; font-size: 16px; }
  .stats {
    display: flex; justify-content: center; flex-wrap: wrap; gap: 14px; margin-bottom: 24px;
  }
  .stat-box {
    background: rgba(15,28,54,0.85); border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px; padding: 12px 24px; min-width: 155px;
  }
  .stat-num { font-size: 26px; font-weight: 900; color: var(--gold); line-height: 1.2; }
  .stat-lbl { font-size: 12.5px; color: var(--muted); }
  .controls {
    max-width: 1220px; margin: 26px auto 18px; padding: 0 18px;
  }
  .search-wrap {
    display: flex; gap: 12px; margin-bottom: 16px; flex-wrap: wrap;
  }
  .search-input {
    flex: 1; min-width: 260px;
    background: #091224; border: 1px solid #243b6b; color: #fff;
    padding: 13px 18px; border-radius: 14px; font-family: inherit; font-size: 15px;
    outline: none;
  }
  .search-input:focus { border-color: var(--gold); }
  .pills { display: flex; flex-wrap: wrap; gap: 8px; }
  .pill {
    background: #0d1a33; border: 1px solid #213866; color: #e2e8f0;
    padding: 7px 16px; border-radius: 999px; font-family: inherit;
    font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.2s;
  }
  .pill:hover, .pill.active {
    background: var(--gold); color: #060c1a; border-color: var(--gold);
  }
  .grid {
    max-width: 1220px; margin: 0 auto; padding: 8px 18px 60px;
    display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px;
  }
  .card {
    background: linear-gradient(155deg, #101f3d 0%, #0a1326 100%);
    border: 1px solid rgba(255,255,255,0.09);
    border-radius: 20px; padding: 18px;
    display: flex; flex-direction: column; justify-content: space-between;
    transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
  }
  .card:hover {
    transform: translateY(-4px);
    border-color: var(--gold);
    box-shadow: 0 16px 35px rgba(0,0,0,0.45);
  }
  .card-top { display: flex; gap: 14px; align-items: center; margin-bottom: 12px; }
  .app-icon {
    width: 68px; height: 68px; border-radius: 16px; object-fit: cover;
    background: #16284c; border: 1px solid rgba(255,255,255,0.14); flex-shrink: 0;
  }
  .icon-fallback {
    width: 68px; height: 68px; border-radius: 16px;
    background: linear-gradient(135deg, #facc15, #ca8a04);
    color: #060c1a; font-weight: 900; font-size: 24px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
  }
  .app-title { font-size: 16.5px; font-weight: 800; color: #fff; line-height: 1.35; margin-bottom: 4px; }
  .cat-tag {
    display: inline-block; font-size: 11.5px; font-weight: 700;
    color: #7dd3fc; background: rgba(56,189,248,0.12);
    padding: 2px 10px; border-radius: 999px;
  }
  .tagline {
    color: #cbd5e1; font-size: 13.5px; margin-bottom: 16px;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
  }
  .card-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
  .dl-btn {
    flex: 1; text-align: center; text-decoration: none;
    background: var(--gold); color: #050914; font-weight: 800; font-size: 13.5px;
    padding: 9px 14px; border-radius: 12px; transition: 0.2s;
  }
  .dl-btn:hover { background: #fde047; }
  .dl-btn.soon {
    background: rgba(255,255,255,0.08); color: #fde047; border: 1px solid rgba(250,204,21,0.35);
  }
  .ver-lbl { font-size: 12px; color: var(--muted); font-weight: 600; }
  footer {
    text-align: center; padding: 30px 18px; color: var(--muted); font-size: 13.5px;
    border-top: 1px solid rgba(255,255,255,0.08);
  }
  footer a { color: var(--gold); text-decoration: none; font-weight: 700; }
</style>
</head>
<body>

<header class="hero">
  <div class="badge"> المتجر الرسمي المعتمد لتطبيقات iOS — شركة النمر للحلول الرقمية</div>
  <h1>منظومة تطبيقات <span>المهندس محمود النمر</span> على App Store</h1>
  <p class="sub">مجموعة متكاملة تضم <?= $totalCount ?> تطبيقاً عربياً وعالمياً مصمماً بأعلى معايير الجودة والسرعة والخصوصية لأجهزة iPhone و iPad.</p>
  <div class="stats">
    <div class="stat-box">
      <div class="stat-num"><?= $liveCount ?>+</div>
      <div class="stat-lbl">تطبيق متاح للتحميل الفوري</div>
    </div>
    <div class="stat-box">
      <div class="stat-num"><?= $totalCount ?></div>
      <div class="stat-lbl">إجمالي منظومة التطبيقات</div>
    </div>
    <div class="stat-box">
      <div class="stat-num">100%</div>
      <div class="stat-lbl">حماية خصوصية بدون تتبع</div>
    </div>
    <div class="stat-box">
      <div class="stat-num">iOS 16+</div>
      <div class="stat-lbl">دعم كامل لـ iPhone و iPad</div>
    </div>
  </div>
</header>

<section class="controls">
  <div class="search-wrap">
    <input type="text" id="searchInput" class="search-input" placeholder="🔍 ابحث عن اسم التطبيق أو القسم (مثال: قرآن، أذكار، ذهب، مترو، درع النمر، موسوعة)...">
  </div>
  <div class="pills" id="catPills">
    <button class="pill active" data-cat="all">الكل (<?= $totalCount ?>)</button>
    <button class="pill" data-cat="live_only">🟢 متاح بالمتجر الآن (<?= $liveCount ?>)</button>
    <?php foreach ($cats as $ck => $cv): ?>
      <button class="pill" data-cat="<?= htmlspecialchars($ck) ?>"><?= htmlspecialchars($cv) ?></button>
    <?php endforeach; ?>
  </div>
</section>

<main class="grid" id="appsGrid">
  <?php foreach ($apps as $app):
    $isLive = !empty($app['is_live']);
    $icon = $app['itunes_icon'] ?? $app['icon_url'] ?? '';
    $firstChar = mb_substr($app['name'], 0, 1, 'UTF-8');
  ?>
  <article class="card"
           data-cat="<?= htmlspecialchars($app['category']) ?>"
           data-live="<?= $isLive ? '1' : '0' ?>"
           data-search="<?= htmlspecialchars(mb_strtolower($app['name'] . ' ' . $app['category_ar'] . ' ' . $app['tagline'], 'UTF-8')) ?>">
    <div>
      <div class="card-top">
        <?php if ($icon): ?>
          <img class="app-icon" src="<?= htmlspecialchars($icon) ?>" alt="<?= htmlspecialchars($app['name']) ?>" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
          <div class="icon-fallback" style="display:none;"><?= htmlspecialchars($firstChar) ?></div>
        <?php else: ?>
          <div class="icon-fallback"><?= htmlspecialchars($firstChar) ?></div>
        <?php endif; ?>
        <div>
          <h2 class="app-title"><?= htmlspecialchars($app['name']) ?></h2>
          <span class="cat-tag"><?= htmlspecialchars($app['category_ar']) ?></span>
        </div>
      </div>
      <p class="tagline"><?= htmlspecialchars($app['tagline']) ?></p>
    </div>
    <div class="card-foot">
      <?php if ($isLive): ?>
        <a class="dl-btn" href="<?= htmlspecialchars($app['store_url']) ?>" target="_blank" rel="noopener"> تحميل من App Store</a>
      <?php else: ?>
        <a class="dl-btn soon" href="<?= htmlspecialchars($app['store_url']) ?>" target="_blank" rel="noopener">⏳ قريباً على App Store</a>
      <?php endif; ?>
      <span class="ver-lbl">v<?= htmlspecialchars($app['version']) ?></span>
    </div>
  </article>
  <?php endforeach; ?>
</main>

<footer>
  جميع الحقوق محفوظة © <?= date('Y') ?> <strong>المهندس محمود النمر — شركة النمر للحلول الرقمية</strong> •
  <a href="https://elnemer-ai.com" target="_blank">elnemer-ai.com</a> •
  واجهة المطورين للترويج التبادلي: <a href="/api.php" target="_blank">Cross-Promo JSON API</a>
</footer>

<script>
  const searchInput = document.getElementById('searchInput');
  const pills = document.querySelectorAll('#catPills .pill');
  const cards = document.querySelectorAll('#appsGrid .card');
  let activeCat = 'all';

  function filterCards() {
    const q = searchInput.value.trim().toLowerCase();
    cards.forEach(c => {
      const cat = c.dataset.cat;
      const isLive = c.dataset.live === '1';
      const hay = c.dataset.search || '';
      const matchCat = (activeCat === 'all') || (activeCat === 'live_only' && isLive) || (cat === activeCat);
      const matchQ = !q || hay.includes(q);
      c.style.display = (matchCat && matchQ) ? 'flex' : 'none';
    });
  }

  pills.forEach(p => {
    p.addEventListener('click', () => {
      pills.forEach(x => x.classList.remove('active'));
      p.classList.add('active');
      activeCat = p.dataset.cat;
      filterCards();
    });
  });

  searchInput.addEventListener('input', filterCards);
</script>
</body>
</html>

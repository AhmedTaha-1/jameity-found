<?php
require __DIR__ . '/db.php';
$items = [];
if ($pdo) {
    $items = $pdo->query('SELECT * FROM items ORDER BY created_at DESC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
}
$posted = isset($_GET['posted']);
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="لوحة طلابية بسيطة للمفقودات والمعثورات في الجامعة.">
  <title>لقيتها؟ — مفقودات الجامعة</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="#home" aria-label="لقيتها؟ الصفحة الرئيسية"><span class="brand-icon">ل</span><span>لقيتها؟<small>لوحة المفقودات الجامعية</small></span></a>
  <nav aria-label="التنقل الرئيسي"><a href="#listings">الإعلانات</a><a href="#how">كيف تعمل؟</a><a class="nav-cta" href="#add-form">أضف إعلانًا <span>＋</span></a></nav>
</header>

<main id="home">
  <section class="hero">
    <div class="hero-copy">
      <span class="eyebrow"><span class="live-dot"></span> مساحة طلابية للتعاون</span>
      <h1>حاجة ضاعت منك؟<br><span>يمكن حد لقاها.</span></h1>
      <p>مكان بسيط يجمع طلاب الجامعة عشان نساعد بعض نلاقي الحاجات اللي ضاعت أو نرجّع اللي لقيناه.</p>
      <div class="hero-actions"><a class="button button-dark" href="#listings">شوف الإعلانات <span>←</span></a><a class="text-link" href="#add-form">انشر إعلانك <span>↗</span></a></div>
      <div class="community-proof"><div class="avatar-stack"><i>ط</i><i>م</i><i>س</i></div><span>كلنا بنساعد بعض في الجامعة</span></div>
    </div>
    <div class="hero-art" aria-label="رسم توضيحي لحقيبة وأغراض طلابية">
      <div class="art-note note-top"><span>✳</span> ممكن تكون هنا!</div>
      <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
      <div class="sun-shape"></div>
      <div class="bag"><div class="bag-handle"></div><div class="bag-pocket"><span>✳</span></div><div class="bag-tag">uni.</div></div>
      <div class="floating-card card-id"><span class="mini-icon id-icon">▤</span><span><b>بطاقة جامعية</b><small>اتلاقت عند المكتبة</small></span><i>✓</i></div>
      <div class="floating-card card-keys"><span class="mini-icon key-icon">⌘</span><span><b>مفاتيح</b><small>لسه بندور عليها</small></span><i>⌕</i></div>
      <div class="sparkle sparkle-one">✦</div><div class="sparkle sparkle-two">✦</div>
    </div>
    <div class="hero-bottom"><span>من طالب لطالب، الحكاية أسهل</span><span>↓</span></div>
  </section>

  <section class="list-section" id="listings">
    <div class="section-heading"><div><span class="eyebrow">دور يمكن تلاقيها</span><h2>آخر الإعلانات <span class="heading-dot">.</span></h2><p>يمكن غرضك مستنيك في إعلان هنا.</p></div><a class="text-link all-link" href="#add-form">معاك حاجة؟ انشرها <span>↗</span></a></div>

    <?php if (!$pdo): ?>
      <div class="notice notice-error">مش قادرين نتصل بقاعدة البيانات. شغّل MySQL في XAMPP واستورد ملف <code>database.sql</code>.</div>
    <?php elseif ($posted): ?>
      <div class="notice notice-success">تم نشر إعلانك بنجاح. شكرًا لمساعدتك! <a href="#listings">شوف الإعلان</a></div>
    <?php elseif ($error === 'invalid'): ?>
      <div class="notice notice-error">راجع البيانات: كل الخانات مطلوبة وتاريخ الغرض لازم يكون صحيحًا.</div>
    <?php elseif ($error === 'database'): ?>
      <div class="notice notice-error">تعذّر حفظ الإعلان. تأكد من تشغيل قاعدة البيانات.</div>
    <?php endif; ?>

    <div class="toolbar"><div class="filters" role="group" aria-label="تصفية الإعلانات"><button class="filter active" data-filter="all">الكل <span><?= count($items) ?></span></button><button class="filter" data-filter="lost">مفقود <span>⌕</span></button><button class="filter" data-filter="found">معثور عليه <span>✓</span></button></div><label class="search-box"><span aria-hidden="true">⌕</span><input id="search" type="search" placeholder="دور على غرض أو مكان..." aria-label="البحث في الإعلانات"><kbd>⌘ K</kbd></label></div>

    <div class="card-grid" id="card-grid">
      <?php foreach ($items as $item): $isLost = $item['type'] === 'lost'; ?>
        <?php
          $isEmail = filter_var($item['contact'], FILTER_VALIDATE_EMAIL);
          $contactHref = $isEmail
              ? 'mailto:' . $item['contact']
              : 'tel:' . preg_replace('/[^0-9+]/', '', $item['contact']);
        ?>
        <article class="item-card" data-type="<?= e($item['type']) ?>" data-search="<?= e(mb_strtolower($item['title'] . ' ' . $item['description'] . ' ' . $item['location'] . ' ' . $item['publisher'], 'UTF-8')) ?>">
          <div class="item-top"><span class="item-icon <?= $isLost ? 'icon-lost' : 'icon-found' ?>"><?= $isLost ? '⌕' : '✓' ?></span><span class="badge <?= $isLost ? 'badge-lost' : 'badge-found' ?>"><i></i><?= $isLost ? 'مفقود' : 'معثور عليه' ?></span></div>
          <h3><?= e($item['title']) ?></h3><p class="item-description"><?= e($item['description']) ?></p>
          <div class="item-meta"><span><span class="meta-pin">⌖</span><?= e($item['location']) ?></span><span>◷ <?= e(date('d/m/Y', strtotime($item['item_date']))) ?></span></div>
          <div class="item-footer"><span class="publisher"><i><?= e(mb_substr($item['publisher'], 0, 1, 'UTF-8')) ?></i> نشره <?= e($item['publisher']) ?></span><a class="contact-link" href="<?= e($contactHref) ?>">تواصل معه <span>↗</span></a></div>
        </article>
      <?php endforeach; ?>
      <div class="empty-state" id="empty-state" <?= count($items) ? 'hidden' : '' ?>><span>⌕</span><h3>لسه مفيش إعلانات</h3><p>أول إعلان ممكن يكون منك.</p><a href="#add-form">أضف إعلانًا جديدًا ↗</a></div>
      <div class="empty-state" id="no-results" hidden><span>◌</span><h3>مفيش نتائج دلوقتي</h3><p>جرّب كلمة بحث مختلفة أو اختار تصفية تانية.</p></div>
    </div>
  </section>

  <section class="how-section" id="how"><div class="how-intro"><span class="eyebrow">مش محتاجة خطوات كتير</span><h2>سهلها على نفسك<br>وعلى غيرك.</h2><p>كل اللي عليك تكتب شوية تفاصيل، والباقي على مجتمع الجامعة.</p><a href="#add-form" class="button button-light">ابدأ دلوقتي <span>←</span></a></div><div class="steps"><article><span class="step-number">01</span><div class="step-icon">⌕</div><h3>دور أو أعلن</h3><p>اكتب اسم الغرض في البحث، أو انشر إعلانًا لو لسه بتدور عليه.</p></article><article><span class="step-number">02</span><div class="step-icon">✎</div><h3>اكتب التفاصيل</h3><p>حدّد المكان والتاريخ، عشان تسهّل على اللي بيبحث يوصل له.</p></article><article><span class="step-number">03</span><div class="step-icon">♡</div><h3>اتواصل واستلم</h3><p>كلم صاحب الإعلان واتفقوا على مكان مناسب للاستلام.</p></article></div></section>

  <section class="form-section" id="add-form"><div class="form-heading"><span class="eyebrow">حاجة ضاعت أو لقيتها؟</span><h2>خلّيها توصل لصاحبها.</h2><p>اكتب التفاصيل اللي فاكرها، ويمكن إعلانك يفرق مع حد.</p></div><form class="post-form" action="add.php" method="post"><div class="form-row"><label>نوع الإعلان<select name="type" required><option value="lost">غرض مفقود — بدور عليه</option><option value="found">غرض معثور عليه — لقيته</option></select></label><label>اسم الغرض<input name="title" maxlength="120" placeholder="مثال: بطاقة جامعية" required></label></div><label>التفاصيل<textarea name="description" rows="3" placeholder="وصف بسيط يساعدنا نميّزه..." required></textarea></label><div class="form-row three-cols"><label>المكان<input name="location" maxlength="120" placeholder="مثال: مكتبة الجامعة" required></label><label>التاريخ<input name="item_date" type="date" value="<?= date('Y-m-d') ?>" required></label><label>اسمك<input name="publisher" maxlength="80" placeholder="اسمك الأول" required></label></div><label>طريقة التواصل<input name="contact" maxlength="120" placeholder="بريد إلكتروني أو رقم هاتف" required></label><button class="button button-dark submit-button" type="submit">انشر الإعلان <span>↗</span></button><small class="privacy-note">اكتب وسيلة تواصل مناسبة، وتجنّب مشاركة بيانات شخصية حساسة.</small></form></section>
</main>
<footer><a class="brand footer-brand" href="#home"><span class="brand-icon">ل</span><span>لقيتها؟<small>الجامعة بتجمعنا.</small></span></a><span>مشروع طلابي للتعلّم والتعاون <b>✳</b></span><a href="#home">الرجوع لفوق ↑</a></footer>
<script src="app.js"></script>
</body>
</html>

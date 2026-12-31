<section class="hero">
  <div class="container hero__inner">
    <div class="hero__copy">
      <span class="eyebrow">24/7 SOC · Toshkent, O‘zbekiston</span>
      <h1 class="h1">Infratuzilmangizni qo‘riqlaydigan xizmatlar.</h1>
      <p class="lead">Kiberxavfsizlik, bulut, DevOps va tarmoq yo‘nalishlarida tayyor xizmatlarni tanlang, bir necha daqiqada buyurtma bering — qolganini bizning jamoamiz bajaradi.</p>
      <div class="hero__cta">
        <a class="btn btn--primary" href="/services">Xizmatlarni ko‘rish <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
        <a class="btn btn--outline-light" href="/contact">Bepul maslahat olish</a>
      </div>
      <p class="hero__meta"><?= (int) $stats['services'] ?> ta tayyor xizmat · <?= (int) $stats['categories'] ?> yo‘nalish · Javob vaqti 2 soat</p>
    </div>

    <nav class="index-panel" aria-label="Xizmat yo‘nalishlari">
      <div class="index-panel__head">
        <span>Yo‘nalishlar</span>
        <span>Xizmatlar</span>
      </div>
      <?php foreach ($categories as $index => $category): ?>
        <a class="index-row" href="/services?category=<?= e($category['slug']) ?>">
          <span class="index-row__num"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="index-row__name"><?= e($category['name']) ?></span>
          <span class="index-row__count"><?= (int) $category['service_count'] ?> ta</span>
          <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
        </a>
      <?php endforeach; ?>
    </nav>
  </div>
</section>

<section class="section section--dark section--after-hero" id="yonalishlar" aria-labelledby="yonalishlar-title">
  <div class="container">
    <div class="section-head section-head--row">
      <div>
        <span class="eyebrow">Yo‘nalishlar</span>
        <h2 class="h2" id="yonalishlar-title">Bitta jamoa — beshta yo‘nalish</h2>
      </div>
      <p class="section-head__note">Har bir yo‘nalish alohida mutaxassislar jamoasi tomonidan yuritiladi.</p>
    </div>

    <div class="tile-grid">
      <?php foreach ($categories as $index => $category): ?>
        <a class="tile <?= $index < 2 ? 'tile--wide' : 'tile--half' ?>" href="/services?category=<?= e($category['slug']) ?>">
          <img src="<?= asset('img/' . ($category['image'] ?: 'cat-cybersecurity.jpg')) ?>" alt="" width="800" height="533" loading="<?= $index < 2 ? 'eager' : 'lazy' ?>">
          <span class="tile__body">
            <span class="tile__index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="tile__name"><?= e($category['name']) ?></span>
            <span class="tile__tag"><?= e($category['tagline']) ?></span>
            <span class="tile__count"><?= (int) $category['service_count'] ?> ta xizmat</span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="mashhur-title">
  <div class="container">
    <div class="section-head section-head--row">
      <div>
        <span class="eyebrow">Ko‘p buyurtma qilinadi</span>
        <h2 class="h2" id="mashhur-title">Mashhur xizmatlar</h2>
      </div>
      <a class="link-arrow" href="/services">Barcha xizmatlar <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
    </div>

    <div class="card-grid">
      <?php foreach ($featured as $service): ?>
        <?= view('partials/service-card', ['service' => $service]) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--tight" id="jarayon" aria-labelledby="jarayon-title">
  <div class="container split">
    <div class="split__main">
      <span class="eyebrow">Nima uchun QALQON</span>
      <h2 class="h2" id="jarayon-title">Xizmat emas — aniq javobgarlik</h2>
      <p class="lead">Har bir shartnoma aniq muddat, mas’ul mutaxassis va o‘lchanadigan natija bilan boshlanadi.</p>

      <ul class="feature-list">
        <li>
          <span class="check" aria-hidden="true"><svg><use href="#i-check"></use></svg></span>
          <div>
            <h3>Hisobot va shaffoflik</h3>
            <p>Har oy bajarilgan ishlar, topilgan xatarlar va keyingi qadamlar bo‘yicha yozma hisobot olasiz.</p>
          </div>
        </li>
        <li>
          <span class="check" aria-hidden="true"><svg><use href="#i-check"></use></svg></span>
          <div>
            <h3>Mahalliy qo‘llab-quvvatlash</h3>
            <p>Jamoa Toshkentda — til va vaqt mintaqasi bo‘yicha to‘siq yo‘q, yig‘ilishlar o‘zbek yoki rus tilida o‘tkaziladi.</p>
          </div>
        </li>
        <li>
          <span class="check" aria-hidden="true"><svg><use href="#i-check"></use></svg></span>
          <div>
            <h3>Aniq narx, yashirin to‘lovlarsiz</h3>
            <p>Katalogdagi har bir xizmat narxi oldindan ma’lum. Qo‘shimcha ishlar faqat sizning tasdiqingiz bilan boshlanadi.</p>
          </div>
        </li>
      </ul>
    </div>

    <div class="split__side">
      <span class="eyebrow">Ish jarayoni</span>
      <ol class="steps">
        <li class="step">
          <span class="step__num">01</span>
          <div>
            <h3>Tanishtiruv va audit</h3>
            <p>Joriy holatni ko‘rib chiqamiz va ehtiyojni aniqlaymiz. Dastlabki suhbat bepul.</p>
          </div>
        </li>
        <li class="step">
          <span class="step__num">02</span>
          <div>
            <h3>Reja va taklif</h3>
            <p>Ish hajmi, muddati va narxi ko‘rsatilgan taklifni tasdiqlaysiz.</p>
          </div>
        </li>
        <li class="step">
          <span class="step__num">03</span>
          <div>
            <h3>Joriy etish</h3>
            <p>Mutaxassislar jamoasi ishni boshlaydi, jarayon har hafta hisobot qilinadi.</p>
          </div>
        </li>
        <li class="step">
          <span class="step__num">04</span>
          <div>
            <h3>Qo‘llab-quvvatlash</h3>
            <p>Xizmat ishga tushgach, monitoring va qo‘llab-quvvatlash davom etadi.</p>
          </div>
        </li>
      </ol>
    </div>
  </div>
</section>

<section class="section section--dark" aria-labelledby="standart-title">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Har bir shartnomaga kiradi</span>
      <h2 class="h2" id="standart-title">Standart shartlar</h2>
    </div>
    <div class="standards-grid">
      <div class="standard">
        <span class="standard__value">24/7</span>
        <h3>Doimiy kuzatuv</h3>
        <p>Signallar kecha-yu kunduz tahlil qilinadi, ish vaqti cheklovi yo‘q.</p>
      </div>
      <div class="standard">
        <span class="standard__value">15 daq</span>
        <h3>Kritik javob vaqti</h3>
        <p>Eng yuqori darajali hodisalarga o‘n besh daqiqada munosabat bildiramiz.</p>
      </div>
      <div class="standard">
        <span class="standard__value">2 soat</span>
        <h3>Menejer aloqasi</h3>
        <p>Buyurtmadan so‘ng mas’ul menejer ikki soat ichida bog‘lanadi.</p>
      </div>
      <div class="standard">
        <span class="standard__value">Har oy</span>
        <h3>Yozma hisobot</h3>
        <p>Bajarilgan ishlar va tavsiyalar bo‘yicha hisobot taqdim etiladi.</p>
      </div>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="cta-title">
  <div class="container">
    <div class="cta">
      <div>
        <span class="eyebrow">Bepul maslahat</span>
        <h2 class="h2" id="cta-title">Qaysi xizmat kerakligini bilmayapsizmi?</h2>
        <p class="cta__text">Joriy holatingizni qisqa suhbatda ko‘rib chiqamiz va birinchi navbatda qaysi xizmatlar kerakligini aytamiz. Bu bepul.</p>
      </div>
      <div class="cta__actions">
        <a class="btn btn--primary" href="/contact">Bepul maslahat olish</a>
        <a class="btn btn--outline-light" href="/register">Hisob yaratish</a>
      </div>
    </div>
  </div>
</section>

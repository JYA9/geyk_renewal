<?php defined( "ABSPATH" ) || exit; ?>
<a class="skip" href="#main">본문 바로가기</a>
  <header>
    <a class="logo" href="<?= esc_url( geyk_url( "index", "ko", "", "home" ) ) ?>" aria-label="GEYK 홈"><img src="<?= esc_url( geyk_asset( "assets/geyk-logo.png" ) ) ?>" alt="GEYK" width="1351" height="418"></a>
    <div class="record-header-actions"><a class="text-link" href="<?= esc_url( geyk_url( "index", "ko", "", "press" ) ) ?>">활동 아카이브</a>
    <a class="language-switch" href="<?= esc_url( geyk_url( "press", "en", "", "" ) ) ?>" lang="en" hreflang="en" aria-label="영어로 보기">EN</a></div>
  </header>
  <main id="main" class="section">
    <section class="press" aria-labelledby="press-title">
      <div class="section-title">
        <h1 id="press-title">GEYK 언론 보도·기고</h1>
      </div>
      <div id="press-list" data-press-all></div>
    </section>
  </main>
  <footer>
    <div class="footer-top">
      <a class="logo" href="<?= esc_url( geyk_url( "index", "ko", "", "home" ) ) ?>"><img src="<?= esc_url( geyk_asset( "assets/geyk-logo.png" ) ) ?>" alt="GEYK" width="1351" height="418"></a>
      <p>Green Environment Youth Korea · 기후변화청년단체 GEYK</p>
    </div>
  </footer>

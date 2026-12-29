{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'page']}{/block}
{set $tw = $_modx->getPlaceholder('tw')}
{set $t = $tw.t}
{set $langLinks = $tw.lang_links}
<!DOCTYPE html>
<html lang="{$tw.lang}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{$tw.csrf}">
  <title>{$_modx->resource.longtitle ?: $_modx->resource.pagetitle} | 2rism</title>
  <meta name="description" content="{$_modx->resource.description ?: $_modx->resource.introtext | escape}">
  <meta name="theme-color" content="#0f172a">
  {$tw.seo_head}

  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>✈️</text></svg>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap">

  <link rel="stylesheet" href="/assets/templates/2rism/css/style.css">
  <link rel="stylesheet" href="/assets/templates/2rism/libs/custom-select/custom-select.css">
  <link rel="stylesheet" href="/assets/templates/2rism/autoComplete.js-10.2.7/docs/demo/css/autoComplete.01.css">
  <link rel="stylesheet" href="/assets/templates/2rism/css/navbtn.css">
  <link rel="stylesheet" href="/assets/templates/2rism/css/media.css">
  <link rel="stylesheet" href="/assets/templates/2rism/css/multipage.css?v=5">
</head>
<body>
  {block 'header'}
  <header class="header header--inner" style="background-image: url('{$tw.detail.image ?: '/assets/templates/2rism/image/header/AdobeStock_251238249 1.webp'}');">
    <div class="container container--header">
      <div class="nav-bar-wrapper">
        {include 'file:chunks/navbar.tpl' tw=$tw t=$t langLinks=$langLinks}
      </div>

      <div class="page-hero">
        {include 'file:chunks/breadcrumbs.tpl' breadcrumbs=$tw.breadcrumbs}
        <h1 class="page-hero__title">{$_modx->resource.pagetitle}</h1>
        {if $_modx->resource.introtext}
          <p class="page-hero__desc">{$_modx->resource.introtext}</p>
        {/if}
        {block 'hero_meta'}{/block}
      </div>
    </div>
  </header>
  {/block}

  <div class="mobail__nav-fade" id="nav-fade" aria-hidden="true"></div>
  <nav class="mobail__nav" id="mobile-nav" aria-label="Mobile Navigation" aria-hidden="true">
    <div class="mobail__nav-header">
      <a href="{$tw.prefix ?: '/'}" class="logo__nav" aria-label="2rism Homepage">
        <img src="/assets/templates/2rism/image/header/logo.svg" alt="2rism logo" width="94" height="28">
      </a>
      <button class="mobail__nav-close" id="btn-close-mobile-nav" aria-label="Close navigation menu">&times;</button>
    </div>
    <div class="mobail__nav-user">
      <img src="/assets/templates/2rism/image/header/tNCH0sKSZbA.webp" alt="User avatar" width="40" height="40">
      <div>
        <div class="mobail__nav-username">Valeriya Cherniavskaya</div>
        <div class="mobail__nav-status">{$t.user_role}</div>
      </div>
    </div>
    <div style="padding:12px 24px 0;display:flex;gap:8px;">
      <a href="{$langLinks.en_url}" class="tab-chip{if $tw.lang == 'en'} is-active{/if}">EN</a>
      <a href="{$langLinks.ru_url}" class="tab-chip{if $tw.lang == 'ru'} is-active{/if}">RU</a>
      <a href="{$tw.my_trips_url}" class="tab-chip">{$t.nav_my_trips}</a>
    </div>
    <ul class="mobail__nav-list">
      {foreach $tw.nav as $item}
        <li><a href="{$item.url}" class="mobile-link{if $item.active} active{/if}">{$item.label}</a></li>
      {/foreach}
    </ul>
  </nav>

  <main class="main{block 'main_class'} main--inner{/block}">
    {block 'content'}{/block}
  </main>

  <footer class="footer" id="contact">
    <div class="container">
      <div class="footer__row">
        <div class="footer__row-copyright">
          <div class="row-contacts__logo">
            <a href="{$tw.prefix ?: '/'}" class="logo__nav" aria-label="2rism Homepage">
              <img src="/assets/templates/2rism/image/footer/logo.svg" alt="2rism logo" width="94" height="28" loading="lazy">
            </a>
          </div>
          <p class="row-contacts__text">{$t.footer_text}</p>
          <div class="row-contacts-social">
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="icon__facebook" aria-label="Facebook">
              <img src="/assets/templates/2rism/image/footer/facebook.svg" alt="" width="20" height="20" loading="lazy">
            </a>
            <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="icon__twitter" aria-label="Twitter">
              <img src="/assets/templates/2rism/image/footer/twitter.svg" alt="" width="20" height="20" loading="lazy">
            </a>
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="icon__instagram" aria-label="Instagram">
              <img src="/assets/templates/2rism/image/footer/instagram.svg" alt="" width="20" height="20" loading="lazy">
            </a>
          </div>
        </div>

        <nav class="footer__row-navigation" aria-label="Footer Navigation">
          <div class="nav__container">
            <h3 class="nav__logo">{$t.footer_destinations}</h3>
            <ul class="nav__items">
              <li class="nav__item"><a href="{$tw.prefix}/destinations/?region=usa">{$t.filter_usa}</a></li>
              <li class="nav__item"><a href="{$tw.prefix}/destinations/?region=europe">{$t.filter_europe}</a></li>
              <li class="nav__item"><a href="{$tw.prefix}/hotels/">{$t.nav_hotels}</a></li>
              <li class="nav__item"><a href="{$tw.prefix}/activities/">{$t.nav_activities}</a></li>
            </ul>
          </div>
          <div class="nav__container">
            <h3 class="nav__logo">{$t.footer_company}</h3>
            <ul class="nav__items">
              <li class="nav__item"><a href="{$tw.prefix}/about/">{$t.nav_about}</a></li>
              <li class="nav__item"><a href="{$tw.prefix}/guides/">{$t.nav_guides}</a></li>
              <li class="nav__item"><a href="{$tw.my_trips_url}">{$t.nav_my_trips}</a></li>
              <li class="nav__item"><a href="/sitemap.xml">Sitemap XML</a></li>
            </ul>
          </div>
          <div class="nav__container">
            <h3 class="nav__logo">{$t.footer_support}</h3>
            <ul class="nav__items">
              <li class="nav__item"><a href="{$tw.prefix}/contact/">{$t.nav_contact}</a></li>
              <li class="nav__item"><a href="{$tw.search_url}">{$t.search_btn}</a></li>
              <li class="nav__item"><a href="{$langLinks.en_url}">English</a></li>
              <li class="nav__item"><a href="{$langLinks.ru_url}">Русский</a></li>
            </ul>
          </div>
        </nav>

        <div class="footer__row-subscribe">
          <h3 class="row-subscribe__title">{$t.newsletter_title}</h3>
          <p class="row-subscribe__desc">{$t.newsletter_desc}</p>
          <form class="row-subscribe__input" id="newsletter-form" method="POST">
            <div class="subscribe__input-wrapper">
              <input type="email" class="input__subscribe" id="subscribe-email" name="email" required placeholder=" " aria-label="{$t.newsletter_ph}">
              <label for="subscribe-email" class="input__label">{$t.newsletter_ph}</label>
            </div>
            <button class="button-arrow" type="submit" aria-label="Subscribe">
              <img src="/assets/templates/2rism/image/footer/arrow.svg" alt="" width="24" height="24" loading="lazy">
            </button>
          </form>
          <div class="newsletter-feedback" id="newsletter-feedback" aria-live="polite"></div>
        </div>
      </div>

      <div class="footer__bottom">
        <p class="footer__copyright">{$t.footer_copy}</p>
        <div class="footer__links">
          <a href="{$tw.prefix}/about/">{$t.nav_about}</a>
          <span class="divider">&middot;</span>
          <a href="{$tw.prefix}/contact/">{$t.nav_contact}</a>
          <span class="divider">&middot;</span>
          <a href="/sitemap.xml">Sitemap</a>
        </div>
      </div>
    </div>
  </footer>

  <button class="btn-back-to-top" id="btn-back-to-top" aria-label="Back to top" type="button">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
  </button>
  <div class="toast-container" id="toast-container" aria-live="polite"></div>

  <script defer src="/assets/templates/2rism/libs/custom-select/custom-select.min.js"></script>
  <script defer src="/assets/templates/2rism/autoComplete.js-10.2.7/dist/autoComplete.min.js"></script>
  <script defer src="/assets/templates/2rism/libs/easepick/easepick.min.js"></script>
  <script defer src="/assets/templates/2rism/js/modx-app.js?v=3"></script>
</body>
</html>

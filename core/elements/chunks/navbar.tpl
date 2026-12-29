<nav class="nav" aria-label="Main Navigation">
  <a href="{$tw.prefix ?: '/'}" class="logo__nav" aria-label="2rism Homepage">
    <img src="/assets/templates/2rism/image/header/logo.svg" alt="2rism logo" width="94" height="28">
  </a>
  <ul class="nav__menu">
    {foreach $tw.nav as $item}
      <li class="nav__menu-item">
        <a class="nav__menu-link{if $item.active} nav__menu-link--active{/if}" href="{$item.url}">{$item.label}</a>
      </li>
    {/foreach}
  </ul>
  <div class="header__tools">
    <div class="lang-pill" role="group" aria-label="Language switch">
      <a href="{$langLinks.en_url}" class="lang-pill__link{if $tw.lang == 'en'} is-active{/if}">EN</a>
      <a href="{$langLinks.ru_url}" class="lang-pill__link{if $tw.lang == 'ru'} is-active{/if}">RU</a>
    </div>
    <a href="{$tw.my_trips_url}" class="nav__user" aria-label="{$t.nav_my_trips}">
      <div class="user">
        <div class="user-content">
          <div class="user-content__welcome">{$t.nav_my_trips}</div>
          <div class="user-content__name">Lelya <span class="nav__trips-badge" data-trips-count style="display:none;">0</span></div>
        </div>
        <div class="user__avatar">
          <img src="/assets/templates/2rism/image/header/tNCH0sKSZbA.webp" alt="User avatar" width="48" height="48">
        </div>
      </div>
    </a>
  </div>
  <button class="nav-button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-nav">
    <span class="nav-button-icon"></span>
  </button>
</nav>

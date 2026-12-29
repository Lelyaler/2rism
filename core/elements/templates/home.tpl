{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'home']}{/block}
{block 'main_class'}{/block}

{block 'header'}
<header class="header" id="home">
  <div class="container container--header">
    <div class="nav-bar-wrapper">
      {include 'file:chunks/navbar.tpl' tw=$tw t=$t langLinks=$langLinks}
    </div>

    <div class="header-content">
      <span class="header-content__eyebrow">{$t.hero_eyebrow}</span>
      <h1 class="header-content__title">{$t.hero_title}</h1>
      <p class="header-content__tagline">{$t.hero_tagline}</p>
    </div>

    <form class="form" id="search-form" action="{$tw.search_url}" method="GET" role="search" aria-label="Search destinations">
      <div class="form__input-wrapper form__input--location">
        <label for="location" class="form__label">{$t.search_location}</label>
        <input autocomplete="off" type="text" class="form__input" id="location" name="location" placeholder="{$t.search_location_ph}">
      </div>
      <div class="form__input-wrapper form__input--activity">
        <label for="activity" class="form__label">{$t.search_activity}</label>
        <select class="form__select" name="activity" id="activity">
          <option value="All">{$t.search_all_activities}</option>
          <option value="Culture">{$t.search_act_culture}</option>
          <option value="Sport">{$t.search_act_sport}</option>
          <option value="Extreme">{$t.search_act_extreme}</option>
          <option value="Relax">{$t.search_act_relax}</option>
        </select>
      </div>
      <div class="form__input-wrapper form__input--date">
        <label for="date" class="form__label">{$t.search_when}</label>
        <input type="text" class="form__input" id="date" name="date" placeholder="{$t.search_when_ph}" readonly>
      </div>
      <div class="form__input-wrapper form__input--guests">
        <label for="guests" class="form__label">{$t.search_guests}</label>
        <select class="form__select" name="guests" id="guests">
          <option value="1">{$t.guest_1}</option>
          <option value="2" selected>{$t.guest_2}</option>
          <option value="3">{$t.guest_3}</option>
          <option value="4+">{$t.guest_4}</option>
        </select>
      </div>
      <button class="button-search" type="submit" aria-label="{$t.search_btn}">
        <img src="/assets/templates/2rism/image/header/Vector2.svg" alt="" width="24" height="24">
      </button>
    </form>
  </div>
</header>
{/block}

{block 'content'}
<section class="section" id="destinations">
  <div class="container">
    <div class="section__header">
      <div class="section__header-text">
        <span class="section__eyebrow">{$t.sec_dest_eyebrow}</span>
        <h2 class="header__cards">{$t.sec_dest_title}</h2>
      </div>
      <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
        <div class="section__tabs" id="home-dest-tabs" role="tablist">
          <button class="tab-chip is-active" type="button" data-filter="all">{$t.filter_all}</button>
          <button class="tab-chip" type="button" data-filter="usa">{$t.filter_usa}</button>
          <button class="tab-chip" type="button" data-filter="europe">{$t.filter_europe}</button>
          <button class="tab-chip" type="button" data-filter="asia">{$t.filter_asia}</button>
        </div>
        <a class="button-more" href="{$tw.prefix}/destinations/">
          <span>{$t.sec_dest_more}</span>
          <img src="/assets/templates/2rism/image/hotels/arrow-more.svg" alt="" width="16" height="16">
        </a>
      </div>
    </div>
    <div class="section__cards" id="destinations-grid">
      {foreach $tw.destinations as $dest}
        {include 'file:chunks/card_destination.tpl' item=$dest t=$t}
      {/foreach}
    </div>
  </div>
</section>

<section class="section" id="hotels">
  <div class="container">
    <div class="section__header">
      <div class="section__header-text">
        <span class="section__eyebrow">{$t.sec_hotels_eyebrow}</span>
        <h2 class="header__cards">{$t.sec_hotels_title}</h2>
      </div>
      <div class="hotels__header-controls">
        <div class="currency-selector" role="radiogroup" aria-label="{$t.currency_label}">
          <button type="button" class="currency-chip is-active" data-currency="USD" role="radio" aria-checked="true">USD ($)</button>
          <button type="button" class="currency-chip" data-currency="EUR" role="radio" aria-checked="false">EUR (€)</button>
          <button type="button" class="currency-chip" data-currency="GBP" role="radio" aria-checked="false">GBP (£)</button>
        </div>
        <a class="button-more" href="{$tw.prefix}/hotels/">
          <span>{$t.sec_hotels_more}</span>
          <img src="/assets/templates/2rism/image/hotels/arrow-more.svg" alt="" width="16" height="16">
        </a>
      </div>
    </div>
    <div class="section__cards section__cards--hotels">
      {foreach $tw.hotels as $hotel}
        {include 'file:chunks/card_hotel.tpl' item=$hotel t=$t}
      {/foreach}
    </div>
  </div>
</section>

<section class="section" id="tips">
  <div class="container">
    <div class="section__header">
      <div class="section__header-text">
        <span class="section__eyebrow">{$t.sec_guides_eyebrow}</span>
        <h2 class="header__cards">{$t.sec_guides_title}</h2>
      </div>
      <a class="button-more" href="{$tw.prefix}/guides/">
        <span>{$t.sec_guides_more}</span>
        <img src="/assets/templates/2rism/image/hotels/arrow-more.svg" alt="" width="16" height="16">
      </a>
    </div>
    <div class="section__travel">
      {foreach $tw.guides as $guide}
        {include 'file:chunks/card_guide.tpl' item=$guide t=$t}
      {/foreach}
    </div>
  </div>
</section>

<section class="section" id="activities">
  <div class="container">
    <div class="section__header">
      <div class="section__header-text">
        <span class="section__eyebrow">{$t.sec_act_eyebrow}</span>
        <h2 class="header__cards">{$t.sec_act_title}</h2>
      </div>
      <a class="button-more" href="{$tw.prefix}/activities/">
        <span>{$t.sec_act_more}</span>
        <img src="/assets/templates/2rism/image/hotels/arrow-more.svg" alt="" width="16" height="16">
      </a>
    </div>
    <div class="section__cards section__cards--activities">
      {foreach $tw.activities as $act}
        {include 'file:chunks/card_activity.tpl' item=$act t=$t}
      {/foreach}
    </div>
  </div>
</section>

{if $tw.about}
<section class="section" id="about">
  <div class="container">
    <div class="section__about">
      <div class="section__about-content">
        <span class="section__eyebrow">{$t.sec_about_eyebrow}</span>
        <h2 class="about-content__title">{$tw.about.longtitle}</h2>
        <p class="about-content__text">{$tw.about.introtext}</p>
        {if $tw.about.stats | count > 0}
          <div class="about__stats-grid">
            {foreach $tw.about.stats as $st}
              <div class="stat-card">
                <div class="stat-card__number">{$st.value}</div>
                <div class="stat-card__label">{$st.label}</div>
              </div>
            {/foreach}
          </div>
        {/if}
        <div class="button-more__btn" style="margin-top:24px;">
          <a class="button-more" href="{$tw.about.url}">
            <span>{$t.sec_about_more}</span>
            <img src="/assets/templates/2rism/image/hotels/arrow-more.svg" alt="" width="16" height="16">
          </a>
        </div>
      </div>
      <div class="about-image-wrap">
        <img class="images__about" src="/assets/templates/2rism/image/about/about.webp?v=2" alt="2rism Travel Philosophy" width="626" height="417" loading="lazy">
      </div>
    </div>

    <div class="cta-banner">
      <div>
        <span class="cta-banner__eyebrow">{$t.cta_banner_eyebrow}</span>
        <h3 class="cta-banner__title">{$t.cta_banner_title}</h3>
        <p class="cta-banner__desc">{$t.cta_banner_desc}</p>
      </div>
      <a class="cta-banner__btn" href="{$tw.prefix}/contact/?topic=custom">{$t.cta_banner_btn}</a>
    </div>
  </div>
</section>
{/if}
{/block}

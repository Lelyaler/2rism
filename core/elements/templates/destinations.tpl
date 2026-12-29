{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'destinations']}{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <form class="filter-bar" id="catalog-filter-form" data-catalog-type="destinations" method="GET">
      <input type="hidden" name="region" value="{$tw.filters.region | escape}">
      <div class="section__tabs" role="tablist">
        <button class="tab-chip{if $tw.filters.region == 'all' || !$tw.filters.region} is-active{/if}" type="button" data-region-val="all">{$t.filter_all}</button>
        <button class="tab-chip{if $tw.filters.region == 'usa'} is-active{/if}" type="button" data-region-val="usa">{$t.filter_usa}</button>
        <button class="tab-chip{if $tw.filters.region == 'europe'} is-active{/if}" type="button" data-region-val="europe">{$t.filter_europe}</button>
        <button class="tab-chip{if $tw.filters.region == 'asia'} is-active{/if}" type="button" data-region-val="asia">{$t.filter_asia}</button>
      </div>
      <div class="filter-bar__controls">
        <div class="currency-selector" role="radiogroup" aria-label="{$t.currency_label}">
          <button type="button" class="currency-chip is-active" data-currency="USD" role="radio" aria-checked="true">USD ($)</button>
          <button type="button" class="currency-chip" data-currency="EUR" role="radio" aria-checked="false">EUR (€)</button>
          <button type="button" class="currency-chip" data-currency="GBP" role="radio" aria-checked="false">GBP (£)</button>
        </div>
        <input class="filter-input" type="search" name="s" value="{$tw.filters.q | escape}" placeholder="{$t.search_location_ph}">
        <select class="filter-select" name="sort" aria-label="{$t.filter_sort}">
          <option value="popular"{if $tw.filters.sort == 'popular'} selected{/if}>{$t.sort_popular}</option>
          <option value="price_asc"{if $tw.filters.sort == 'price_asc'} selected{/if}>{$t.sort_price_asc}</option>
          <option value="price_desc"{if $tw.filters.sort == 'price_desc'} selected{/if}>{$t.sort_price_desc}</option>
          <option value="rating"{if $tw.filters.sort == 'rating'} selected{/if}>{$t.sort_rating}</option>
        </select>
        <span class="filter-count"><strong id="catalog-count">{$tw.items | count}</strong> {$t.search_found}</span>
      </div>
    </form>

    <div class="section__cards section__cards--catalog" id="catalog-grid">
      {foreach $tw.items as $dest}
        {include 'file:chunks/card_destination.tpl' item=$dest t=$t}
      {foreachelse}
        <div class="empty-state" style="grid-column:1/-1;">{$t.search_empty}</div>
      {/foreach}
    </div>

    <div class="feature-band">
      <div class="section__header" style="margin-bottom:24px;">
        <div class="section__header-text">
          <span class="section__eyebrow">{$t.seasonal_eyebrow}</span>
          <h2 class="header__cards">{$t.seasonal_title}</h2>
        </div>
      </div>
      <div class="feature-grid-4">
        <a class="feature-tile" href="{$tw.prefix}/destinations/madrid/">
          <span class="feature-tile__eyebrow">{if $tw.lang == 'ru'}Весна · Апрель–Июнь{else}Spring · Apr–Jun{/if}</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Мадрид и Амальфи{else}Madrid &amp; Amalfi{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Цветущие парки, мягкое солнце +23°C и открытые террасы без летней жары.{else}Blossoming gardens, warm 23°C sunshine, and relaxed cliffside terraces before peak crowds.{/if}</p>
        </a>
        <a class="feature-tile" href="{$tw.prefix}/destinations/big-sur/">
          <span class="feature-tile__eyebrow">{if $tw.lang == 'ru'}Лето · Июнь–Август{else}Summer · Jun–Aug{/if}</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Биг-Сур и Мичиган{else}Big Sur &amp; Lake Michigan{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Свежий океанский бриз, закаты у маяков и прогулки под парусом.{else}Crisp coastal breezes, lighthouse sunsets, and long golden evenings by the water.{/if}</p>
        </a>
        <a class="feature-tile" href="{$tw.prefix}/destinations/prescott/">
          <span class="feature-tile__eyebrow">{if $tw.lang == 'ru'}Осень · Сентябрь–Ноябрь{else}Autumn · Sep–Nov{/if}</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Прескотт и Тусон{else}Prescott &amp; Tucson{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Идеальные температуры для треккинга в каньонах, озёрных маршрутов и виноделен.{else}Prime canyon trekking weather, clear desert skies, and harvest vineyard tastings.{/if}</p>
        </a>
        <a class="feature-tile" href="{$tw.prefix}/destinations/udaipur/">
          <span class="feature-tile__eyebrow">{if $tw.lang == 'ru'}Зима · Декабрь–Март{else}Winter · Dec–Mar{/if}</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Удайпур и Флорида{else}Udaipur &amp; Fort Myers{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Сухой бархатный сезон в Индии и тёплые пляжи Мексиканского залива.{else}Dry golden season across Rajasthan palaces and warm Gulf island escapes.{/if}</p>
        </a>
      </div>
    </div>
  </div>
</section>
{/block}

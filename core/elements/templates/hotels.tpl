{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'hotels']}{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <form class="filter-bar" id="catalog-filter-form" data-catalog-type="hotels" method="GET">
      <input type="hidden" name="region" value="{$tw.filters.region | escape}">
      <div class="section__tabs" role="tablist">
        <button class="tab-chip{if $tw.filters.region == 'all' || !$tw.filters.region} is-active{/if}" type="button" data-region-val="all">{$t.filter_all}</button>
        <button class="tab-chip{if $tw.filters.region == 'europe'} is-active{/if}" type="button" data-region-val="europe">{$t.filter_europe}</button>
        <button class="tab-chip{if $tw.filters.region == 'asia'} is-active{/if}" type="button" data-region-val="asia">{$t.filter_asia}</button>
        <button class="tab-chip{if $tw.filters.region == 'usa'} is-active{/if}" type="button" data-region-val="usa">{$t.filter_usa}</button>
      </div>
      <div class="filter-bar__controls">
        <div class="currency-selector" role="radiogroup" aria-label="{$t.currency_label}">
          <button type="button" class="currency-chip is-active" data-currency="USD" role="radio" aria-checked="true">USD ($)</button>
          <button type="button" class="currency-chip" data-currency="EUR" role="radio" aria-checked="false">EUR (€)</button>
          <button type="button" class="currency-chip" data-currency="GBP" role="radio" aria-checked="false">GBP (£)</button>
        </div>
        <select class="filter-select" name="max_price" aria-label="{$t.filter_price}">
          <option value="">{$t.filter_price}: {$t.filter_all}</option>
          <option value="550"{if $tw.filters.max_price == '550'} selected{/if}>≤ $550</option>
          <option value="700"{if $tw.filters.max_price == '700'} selected{/if}>≤ $700</option>
          <option value="900"{if $tw.filters.max_price == '900'} selected{/if}>≤ $900</option>
        </select>
        <select class="filter-select" name="sort" aria-label="{$t.filter_sort}">
          <option value="popular"{if $tw.filters.sort == 'popular'} selected{/if}>{$t.sort_popular}</option>
          <option value="price_asc"{if $tw.filters.sort == 'price_asc'} selected{/if}>{$t.sort_price_asc}</option>
          <option value="price_desc"{if $tw.filters.sort == 'price_desc'} selected{/if}>{$t.sort_price_desc}</option>
          <option value="rating"{if $tw.filters.sort == 'rating'} selected{/if}>{$t.sort_rating}</option>
        </select>
        <span class="filter-count"><strong id="catalog-count">{$tw.items | count}</strong> {$t.search_found}</span>
      </div>
    </form>

    <div class="section__cards section__cards--hotels-3" id="catalog-grid">
      {foreach $tw.items as $hotel}
        {include 'file:chunks/card_hotel.tpl' item=$hotel t=$t}
      {foreachelse}
        <div class="empty-state" style="grid-column:1/-1;">{$t.search_empty}</div>
      {/foreach}
    </div>

    <div class="feature-band">
      <div class="section__header" style="margin-bottom:24px;">
        <div class="section__header-text">
          <span class="section__eyebrow">{$t.guarantee_eyebrow}</span>
          <h2 class="header__cards">{$t.guarantee_title}</h2>
        </div>
      </div>
      <div class="feature-grid-4">
        <div class="feature-tile">
          <span class="feature-tile__icon">✓</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Личная инспекция{else}Personally Inspected{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}В каталог попадает менее 8% отелей — каждый объект проверен нашими кураторами лично.{else}Fewer than 8% of reviewed properties qualify — every stay is vetted on site by our team.{/if}</p>
        </div>
        <div class="feature-tile">
          <span class="feature-tile__icon">✦</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Прямые VIP-привилегии{else}Direct VIP Perks{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Ранний заезд, апгрейд категории номера и завтраки по прямым контрактам с отелями.{else}Complimentary breakfast, room upgrades when available, and early check-in via direct contracts.{/if}</p>
        </div>
        <div class="feature-tile">
          <span class="feature-tile__icon">↺</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Гибкая отмена{else}Flexible Cancellation{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Бесплатный перенос дат или отмена без штрафа до 7 дней до заезда на большинстве тарифов.{else}Free date changes or penalty-free cancellation up to 7 days prior to check-in on most rates.{/if}</p>
        </div>
        <div class="feature-tile">
          <span class="feature-tile__icon">24</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Консьерж 24/7{else}24/7 Concierge{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Помощь с частными трансферами, столиками в ресторанах Мишлен и экскурсиями на месте.{else}Instant WhatsApp &amp; phone support for transfers, Michelin reservations, and private tours.{/if}</p>
        </div>
      </div>
    </div>
  </div>
</section>
{/block}

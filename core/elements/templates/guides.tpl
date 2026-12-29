{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'guides']}{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <div class="filter-bar">
      <div class="section__tabs" id="guides-filter-tabs" role="tablist">
        <button class="tab-chip is-active" type="button" data-guide-filter="all">{$t.filter_all} ({$tw.items | count})</button>
        <button class="tab-chip" type="button" data-guide-filter="{if $tw.lang == 'ru'}гастро{else}food{/if}">{if $tw.lang == 'ru'}Гастро и культура{else}Food &amp; Culture{/if}</button>
        <button class="tab-chip" type="button" data-guide-filter="{if $tw.lang == 'ru'}фото{else}photo{/if}">{if $tw.lang == 'ru'}Фотография{else}Photography{/if}</button>
        <button class="tab-chip" type="button" data-guide-filter="{if $tw.lang == 'ru'}морск{else}coastal{/if}">{if $tw.lang == 'ru'}Морские маршруты{else}Coastal Routes{/if}</button>
        <button class="tab-chip" type="button" data-guide-filter="{if $tw.lang == 'ru'}уикенд{else}city{/if}">{if $tw.lang == 'ru'}Уикенд в городе{else}City Breaks{/if}</button>
      </div>
    </div>

    <div class="section__travel" id="guides-grid">
      {foreach $tw.items as $guide}
        {include 'file:chunks/card_guide.tpl' item=$guide t=$t}
      {/foreach}
    </div>

    <div class="cta-banner">
      <div>
        <span class="cta-banner__eyebrow">{$t.cta_banner_eyebrow}</span>
        <h2 class="cta-banner__title">{$t.cta_banner_title}</h2>
        <p class="cta-banner__desc">{$t.cta_banner_desc}</p>
      </div>
      <a class="cta-banner__btn" href="{$tw.prefix}/contact/?topic=custom">{$t.cta_banner_btn}</a>
    </div>
  </div>
</section>
{/block}

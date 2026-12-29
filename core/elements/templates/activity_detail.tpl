{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'activity_detail']}{/block}

{block 'hero_meta'}
<div class="page-hero__meta">
  {if $tw.detail.exp_count}<span class="hero-pill">✦ {$tw.detail.exp_count}</span>{/if}
  <span class="hero-pill">{$tw.detail.activity_type}</span>
</div>
{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <div class="detail-card">
      <div class="detail-prose">{$tw.detail.content}</div>
    </div>

    {if $tw.related_destinations | count > 0}
      <div class="section__header" style="margin-top:40px;">
        <h2 class="header__cards">{$t.related_destinations}</h2>
      </div>
      <div class="section__cards">
        {foreach $tw.related_destinations as $dest}
          {include 'file:chunks/card_destination.tpl' item=$dest t=$t}
        {/foreach}
      </div>
    {/if}
  </div>
</section>
{/block}

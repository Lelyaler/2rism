{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'guide_detail']}{/block}

{block 'hero_meta'}
<div class="page-hero__meta">
  <span class="hero-pill">✍ {$tw.detail.author_name}</span>
  <span class="hero-pill">⏱ {$tw.detail.read_time}</span>
  {if $tw.detail.badge}<span class="hero-pill">{$tw.detail.badge}</span>{/if}
</div>
{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <div class="detail-grid">
      <div>
        <img class="detail-cover" src="{$tw.detail.image}" alt="{$tw.detail.pagetitle}">
        <div class="detail-card">
          <div class="detail-prose">{$tw.detail.content}</div>
        </div>

        {if $tw.detail.itinerary | count > 0}
        <div class="detail-card">
          <h2 class="detail-card__title">{$t.itinerary_title}</h2>
          <div class="timeline-list">
            {foreach $tw.detail.itinerary as $step}
              <div class="timeline-item">
                <span class="timeline-item__time">{$step.time}</span>
                <h3 class="timeline-item__title">{$step.title}</h3>
                <p class="timeline-item__desc">{$step.desc}</p>
              </div>
            {/foreach}
          </div>
        </div>
        {/if}

        {include 'file:chunks/reviews.tpl' comments=$tw.comments detail=$tw.detail t=$t}
      </div>

      <aside class="booking-panel">
        <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:10px;">{$tw.detail.pagetitle}</h3>
        <p style="font-size:14px;color:var(--text-muted);margin-bottom:18px;">{$tw.detail.duration}</p>
        <button
          class="btn-primary-full"
          type="button"
          data-save-guide="{$tw.detail.alias}"
          data-title="{$tw.detail.pagetitle}"
          style="margin-bottom:14px;"
        >
          ★ {$t.save_itinerary}
        </button>
        <a class="btn-outline-full" href="{$tw.prefix}/guides/">← {$t.sec_guides_more}</a>
      </aside>
    </div>
  </div>
</section>
{/block}

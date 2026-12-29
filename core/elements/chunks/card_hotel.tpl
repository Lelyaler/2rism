<article class="section__card section__card--hotel" data-hotel-id="{$item.alias}">
  <div class="hotel__img-wrap">
    <img class="section__img--hotels" src="{$item.image}" alt="{$item.pagetitle}" width="320" height="380" loading="lazy">
    {if $item.badge}
      <span class="hotel__badge">{$item.badge}</span>
    {/if}
    <span class="hotel__price" data-price-usd="{$item.price_usd}" data-price-suffix=" <small>{$t.per_night}</small>">${$item.price_usd} <small>{$t.per_night}</small></span>
  </div>
  <div class="hotel__body">
    <h3 class="section__title--hotels"><a href="{$item.url}">{$item.pagetitle}</a></h3>
    <div class="card__location">
      <span class="section__subtitle">
        <img class="subtitle__svg" src="/assets/templates/2rism/image/hotels/location.svg" alt="" width="14" height="14">
        <span>{$item.location_label}</span>
      </span>
      <div class="rating" aria-label="{$item.rating} / 5">
        <span style="color:#f59e0b;font-weight:600;font-size:14px;">★ {$item.rating}</span>
      </div>
    </div>
    {if $item.perk}
      <p class="hotel__perk">{$item.perk}</p>
    {/if}
    <a class="card__action-link" href="{$item.url}">{$t.view_details}</a>
  </div>
</article>

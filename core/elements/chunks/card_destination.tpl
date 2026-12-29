<article class="section__card" data-region="{$item.region}" data-name="{$item.pagetitle | lower}" data-country="{$item.country | lower}">
  <div class="section__img-wrap">
    <img class="section__img" src="{$item.image}" alt="{$item.pagetitle}" width="400" height="320" loading="lazy">
    <span class="card__chip" data-price-usd="{$item.price_usd}" data-price-prefix="{$t.from_price} ">{$t.from_price} ${$item.price_usd}</span>
    <button
      class="card__btn-favorite"
      type="button"
      aria-label="{$t.save_favorite}: {$item.pagetitle}"
      data-id="{$item.alias}"
      data-title="{$item.pagetitle}"
      data-url="{$item.url}"
      data-location="{$item.location_label}"
      data-price="{$item.price_usd}"
    >
      <svg class="heart-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
    </button>
  </div>
  <div class="section__card-body">
    <div class="card__meta">
      <h3 class="section__title">{$item.pagetitle}</h3>
      <span class="card__rating">★ {$item.rating}</span>
    </div>
    <div class="section__subtitle section__subtitle--nocenter">
      <img class="subtitle__svg" src="/assets/templates/2rism/image/hotels/location.svg" alt="" width="14" height="14">
      <span>{$item.location_label}</span>
    </div>
    <div class="card__tags">
      {foreach $item.tags as $tag}
        {if $tag@index < 1}
          <span class="tag-pill">{$tag}</span>
        {/if}
      {/foreach}
      {if $item.duration}
        <span class="tag-pill">{$item.duration}</span>
      {/if}
    </div>
  </div>
  <a href="{$item.url}" class="card__link" aria-label="{$item.pagetitle}"></a>
</article>

<article class="section__card section__card--activity">
  <div class="activity__img-wrap">
    <img class="section__img--activity" src="{$item.image}" alt="{$item.pagetitle}" width="320" height="380" loading="lazy">
    <div class="activity__overlay">
      {if $item.exp_count}
        <span class="activity__count">{$item.exp_count}</span>
      {/if}
      <h3 class="section__title--activity">{$item.pagetitle}</h3>
      <p class="activity__desc">{$item.introtext}</p>
    </div>
  </div>
  <a href="{$item.url}" class="card__link" aria-label="{$item.pagetitle}"></a>
</article>

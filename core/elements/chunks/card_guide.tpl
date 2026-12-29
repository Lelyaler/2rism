<div class="section__travel-block" data-badge="{$item.badge | escape}">
  <div class="travel-block__img-wrap">
    <img class="section__img section__img--no-margin section__img--h100" src="{$item.image}" alt="{$item.pagetitle}" width="600" height="400" loading="lazy">
    <span class="story__tag">{$item.badge} · {$item.read_time}</span>
  </div>
  <div class="travel-block__content">
    <h3 class="block__content-title">{$item.pagetitle}</h3>
    <p class="block__content-subtitle">{$item.introtext}</p>
    <a class="button-itinerary" href="{$item.url}">{$t.explore_itinerary}</a>
    <footer class="block__content-footer">
      <div class="footer__meta-item">
        <img src="/assets/templates/2rism/image/travel/user.svg" alt="" width="16" height="16">
        <span class="footer__text">{$item.author_name}</span>
      </div>
      <div class="footer__meta-item">
        <img src="/assets/templates/2rism/image/travel/comm.svg" alt="" width="16" height="16">
        <span class="footer__text">{$item.reviews_count} {$t.comments_count}</span>
      </div>
    </footer>
  </div>
  <a href="{$item.url}" class="card__link" aria-label="{$item.pagetitle}"></a>
</div>

{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'my_trips']}{/block}

{block 'content'}
<section class="detail-section" id="my-trips-root" data-empty-text="{$t.my_trips_empty | escape}">
  <div class="container">
    <div style="display:flex;justify-content:flex-end;margin-bottom:24px;">
      <button class="btn-outline-full" id="btn-clear-trips" type="button" style="width:auto;padding:9px 18px;">{$t.my_trips_clear}</button>
    </div>

    <div style="margin-bottom:44px;">
      <h2 class="header__cards" style="margin-bottom:20px;">{$t.my_trips_bookings}</h2>
      <div class="trips-grid" id="my-trips-bookings"></div>
    </div>

    <div style="margin-bottom:44px;">
      <h2 class="header__cards" style="margin-bottom:20px;">{$t.my_trips_favorites}</h2>
      <div class="trips-grid" id="my-trips-favorites"></div>
    </div>

    <div>
      <h2 class="header__cards" style="margin-bottom:20px;">{$t.my_trips_itineraries}</h2>
      <div class="trips-grid" id="my-trips-guides"></div>
    </div>
  </div>
</section>
{/block}

{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'search']}{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <form class="filter-bar" action="{$tw.search_url}" method="GET">
      <div class="filter-bar__controls" style="flex:1;">
        <input class="filter-input" style="flex:1;min-width:220px;" type="search" name="location" value="{$tw.search_params.location | escape}" placeholder="{$t.search_location_ph}">
        <select class="filter-select" name="activity" aria-label="{$t.search_activity}">
          <option value="All"{if $tw.search_params.activity == 'All'} selected{/if}>{$t.search_all_activities}</option>
          <option value="Culture"{if $tw.search_params.activity == 'Culture'} selected{/if}>{$t.search_act_culture}</option>
          <option value="Sport"{if $tw.search_params.activity == 'Sport'} selected{/if}>{$t.search_act_sport}</option>
          <option value="Extreme"{if $tw.search_params.activity == 'Extreme'} selected{/if}>{$t.search_act_extreme}</option>
          <option value="Relax"{if $tw.search_params.activity == 'Relax'} selected{/if}>{$t.search_act_relax}</option>
        </select>
        <button class="btn-primary-full" style="width:auto;padding:10px 22px;" type="submit">{$t.search_btn}</button>
      </div>
      <span class="filter-count"><strong>{$tw.search_results.total}</strong> {$t.search_found}</span>
    </form>

    {if $tw.search_results.total == 0}
      <div class="empty-state">{$t.search_empty}</div>
    {else}
      {if $tw.search_results.destinations | count > 0}
        <h2 class="header__cards" style="margin-bottom:20px;">{$t.nav_destinations}</h2>
        <div class="section__cards section__cards--catalog" style="margin-bottom:44px;">
          {foreach $tw.search_results.destinations as $dest}
            {include 'file:chunks/card_destination.tpl' item=$dest t=$t}
          {/foreach}
        </div>
      {/if}

      {if $tw.search_results.hotels | count > 0}
        <h2 class="header__cards" style="margin-bottom:20px;">{$t.nav_hotels}</h2>
        <div class="section__cards section__cards--hotels-3" style="margin-bottom:44px;">
          {foreach $tw.search_results.hotels as $hotel}
            {include 'file:chunks/card_hotel.tpl' item=$hotel t=$t}
          {/foreach}
        </div>
      {/if}

      {if $tw.search_results.guides | count > 0}
        <h2 class="header__cards" style="margin-bottom:20px;">{$t.nav_guides}</h2>
        <div class="section__travel" style="margin-bottom:44px;">
          {foreach $tw.search_results.guides as $guide}
            {include 'file:chunks/card_guide.tpl' item=$guide t=$t}
          {/foreach}
        </div>
      {/if}

      {if $tw.search_results.activities | count > 0}
        <h2 class="header__cards" style="margin-bottom:20px;">{$t.nav_activities}</h2>
        <div class="section__cards section__cards--activities">
          {foreach $tw.search_results.activities as $act}
            {include 'file:chunks/card_activity.tpl' item=$act t=$t}
          {/foreach}
        </div>
      {/if}
    {/if}
  </div>
</section>
{/block}

{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'about']}{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <div class="section__about">
      <div class="section__about-content">
        <span class="section__eyebrow">{$t.sec_about_eyebrow}</span>
        <h2 class="about-content__title">{$tw.detail.longtitle}</h2>
        <div class="detail-prose" style="margin-bottom:24px;">{$tw.detail.content}</div>
        {if $tw.detail.stats | count > 0}
          <div class="about__stats-grid">
            {foreach $tw.detail.stats as $st}
              <div class="stat-card">
                <div class="stat-card__number">{$st.value}</div>
                <div class="stat-card__label">{$st.label}</div>
              </div>
            {/foreach}
          </div>
        {/if}
      </div>
      <div class="about-image-wrap">
        <img class="images__about" src="/assets/templates/2rism/image/about/about.webp?v=2" alt="2rism About" width="626" height="417">
      </div>
    </div>

    <div class="feature-band">
      <div class="section__header" style="margin-bottom:24px;">
        <div class="section__header-text">
          <span class="section__eyebrow">{$t.process_eyebrow}</span>
          <h2 class="header__cards">{$t.process_title}</h2>
        </div>
      </div>
      <div class="feature-grid-4">
        <div class="feature-tile">
          <span class="feature-tile__icon">01</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Бриф и стиль отдыха{else}Discovery Call{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Обсуждаем темп поездки, любимую кухню, архитектуру и желаемые активности.{else}We map out your travel pace, favorite cuisines, architectural taste, and bucket-list experiences.{/if}</p>
        </div>
        <div class="feature-tile">
          <span class="feature-tile__icon">02</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Авторский маршрут{else}Tailored Blueprint{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}За 24 часа вы получаете детальную программу с вариантами бутик-отелей и трансферов.{else}Within 24 hours you receive a curated itinerary with verified boutique stays and private logistics.{/if}</p>
        </div>
        <div class="feature-tile">
          <span class="feature-tile__icon">03</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Бронирование и привилегии{else}Direct Reservations{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Фиксируем лучшие номера, столики в ресторанах и локальных гидов по прямым тарифам.{else}We secure prime suites, Michelin tables, and certified local guides at direct partner rates.{/if}</p>
        </div>
        <div class="feature-tile">
          <span class="feature-tile__icon">04</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Сопровождение в пути{else}24/7 On-Trip Concierge{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Ваш куратор на связи каждый день поездки для любых изменений и спонтанных идей.{else}Your dedicated specialist remains on call throughout the journey for seamless adjustments.{/if}</p>
        </div>
      </div>
    </div>

    <div class="feature-band">
      <div class="section__header" style="margin-bottom:24px;">
        <div class="section__header-text">
          <span class="section__eyebrow">{$t.team_eyebrow}</span>
          <h2 class="header__cards">{$t.team_title}</h2>
        </div>
      </div>
      <div class="feature-grid-3">
        <div class="feature-tile">
          <span class="feature-tile__eyebrow">{if $tw.lang == 'ru'}Средиземноморье и Италия{else}Mediterranean &amp; Italy{/if}</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}София Моретти{else}Sofia Moretti{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}11 лет в индустрии бутик-отелей Амальфи и Комо. Знает лично владельцев семейных виноделен и капитанов.{else}11 years curating Amalfi and Lake Como sanctuaries, private wooden boats, and family vineyards.{/if}</p>
        </div>
        <div class="feature-tile">
          <span class="feature-tile__eyebrow">{if $tw.lang == 'ru'}Северная Америка и природа{else}North America &amp; Outdoors{/if}</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Джеймс Кальцони{else}James Calzoni{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Эксперт по национальным паркам США, Highway 1 и треккингу в Аризоне. Фотограф и автор гайдов.{else}Specialist in California coastal drives, Arizona canyons, and private wilderness retreats.{/if}</p>
        </div>
        <div class="feature-tile">
          <span class="feature-tile__eyebrow">{if $tw.lang == 'ru'}Азия и культурные туры{else}Asia &amp; Heritage Routes{/if}</span>
          <h3 class="feature-tile__title">{if $tw.lang == 'ru'}Мария Филипс{else}Maria Philips{/if}</h3>
          <p class="feature-tile__desc">{if $tw.lang == 'ru'}Создаёт гастрономические и культурные программы в Раджастхане, Испании и Нью-Йорке.{else}Designs heritage palace journeys across Rajasthan alongside culinary walks in Madrid and NYC.{/if}</p>
        </div>
      </div>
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

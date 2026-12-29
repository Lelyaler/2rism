{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'activities']}{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <div class="section__cards section__cards--activities">
      {foreach $tw.items as $act}
        {include 'file:chunks/card_activity.tpl' item=$act t=$t}
      {/foreach}
    </div>

    <div class="feature-band">
      <div class="section__header" style="margin-bottom:24px;">
        <div class="section__header-text">
          <span class="section__eyebrow">{$t.sec_act_eyebrow}</span>
          <h2 class="header__cards">{$t.activity_guide_title}</h2>
        </div>
      </div>
      <div class="activity-table-wrap">
        <table class="activity-table">
          <thead>
            <tr>
              <th>{if $tw.lang == 'ru'}Активность{else}Activity{/if}</th>
              <th>{if $tw.lang == 'ru'}Лучший сезон{else}Peak Season{/if}</th>
              <th>{if $tw.lang == 'ru'}Уровень подготовки{else}Skill Level{/if}</th>
              <th>{if $tw.lang == 'ru'}Снаряжение{else}Equipment{/if}</th>
              <th>{if $tw.lang == 'ru'}Группа{else}Group Size{/if}</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>{if $tw.lang == 'ru'}Яхтинг{else}Sailing{/if}</strong></td>
              <td>{if $tw.lang == 'ru'}Май – Октябрь{else}May – October{/if}</td>
              <td>{if $tw.lang == 'ru'}Любой (с капитаном){else}All Levels (Skippered){/if}</td>
              <td>{if $tw.lang == 'ru'}Яхта, снорклинг, SUP{else}Yacht, Snorkel, SUP{/if}</td>
              <td>2–8</td>
            </tr>
            <tr>
              <td><strong>{if $tw.lang == 'ru'}Скалолазание{else}Climbing{/if}</strong></td>
              <td>{if $tw.lang == 'ru'}Апрель – Ноябрь{else}April – November{/if}</td>
              <td>{if $tw.lang == 'ru'}Средний / Продвинутый{else}Intermediate / Advanced{/if}</td>
              <td>{if $tw.lang == 'ru'}Сертифицированное IFMGA{else}IFMGA Certified Gear{/if}</td>
              <td>1–4</td>
            </tr>
            <tr>
              <td><strong>{if $tw.lang == 'ru'}Горные лыжи{else}Skiing{/if}</strong></td>
              <td>{if $tw.lang == 'ru'}Декабрь – Апрель{else}December – April{/if}</td>
              <td>{if $tw.lang == 'ru'}Начинающий – Фрирайд{else}Beginner – Off-Piste{/if}</td>
              <td>{if $tw.lang == 'ru'}Подбор в шале + ски-пасс{else}In-Chalet Fitting + Pass{/if}</td>
              <td>2–6</td>
            </tr>
            <tr>
              <td><strong>{if $tw.lang == 'ru'}Треккинг{else}Hiking{/if}</strong></td>
              <td>{if $tw.lang == 'ru'}Круглый год{else}Year-Round{/if}</td>
              <td>{if $tw.lang == 'ru'}Лёгкий – Средний{else}Easy – Moderate{/if}</td>
              <td>{if $tw.lang == 'ru'}Палки, ланч, гид{else}Poles, Gourmet Lunch, Guide{/if}</td>
              <td>2–8</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
{/block}

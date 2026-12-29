{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => '404']}{/block}

{block 'content'}
<section class="not-found">
  <div class="container">
    <div class="not-found__code">404</div>
    <h2 class="not-found__title">{$t.not_found_title}</h2>
    <p class="not-found__desc">{$t.not_found_desc}</p>
    <a class="btn-primary-full" style="max-width:260px;margin:0 auto;" href="{$tw.prefix ?: '/'}">{$t.not_found_btn}</a>
  </div>
</section>
{/block}

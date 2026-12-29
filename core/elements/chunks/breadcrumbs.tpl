<nav class="breadcrumbs" aria-label="Breadcrumb">
  {foreach $breadcrumbs as $crumb}
    {if !$crumb@first}
      <span class="breadcrumbs__sep" aria-hidden="true">/</span>
    {/if}
    {if $crumb.current}
      <span class="breadcrumbs__current" aria-current="page">{$crumb.title}</span>
    {else}
      <a href="{$crumb.url}">{$crumb.title}</a>
    {/if}
  {/foreach}
</nav>

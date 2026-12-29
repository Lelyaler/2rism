<div class="detail-card">
  <h2 class="detail-card__title">{$t.comments_title}</h2>
  <div class="review-list" id="reviews-list">
    {if $comments | count > 0}
      {foreach $comments as $c}
        <div class="review-card">
          <div class="review-card__head">
            <span class="review-card__author">{$c.author_name | escape}</span>
            <span class="review-card__stars">{$c.stars}</span>
          </div>
          <p class="review-card__body">{$c.body | escape}</p>
          <span class="review-card__date">{$c.created_at}</span>
        </div>
      {/foreach}
    {else}
      <p class="empty-comments" style="color:var(--text-muted);font-size:14px;">{$t.comment_empty}</p>
    {/if}
  </div>

  <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:14px;">{$t.comment_add}</h3>
  <form id="comment-form">
    <input type="hidden" name="resource_id" value="{$detail.id}">
    <div class="form-row-2">
      <div class="form-field">
        <label for="comment-author">{$t.comment_name}</label>
        <input class="form-control" id="comment-author" name="author_name" type="text" required>
      </div>
      <div class="form-field">
        <label for="comment-email">{$t.comment_email}</label>
        <input class="form-control" id="comment-email" name="author_email" type="email">
      </div>
    </div>
    <div class="form-field">
      <label for="comment-rating">{$t.comment_rating}</label>
      <select class="form-control" id="comment-rating" name="rating">
        <option value="5">★★★★★ (5/5)</option>
        <option value="4">★★★★☆ (4/5)</option>
        <option value="3">★★★☆☆ (3/5)</option>
      </select>
    </div>
    <div class="form-field">
      <label for="comment-body">{$t.comment_text}</label>
      <textarea class="form-control" id="comment-body" name="body" rows="3" required></textarea>
    </div>
    <button class="btn-primary-full" type="submit">{$t.comment_submit}</button>
    <div class="form-feedback" id="comment-feedback" aria-live="polite"></div>
  </form>
</div>

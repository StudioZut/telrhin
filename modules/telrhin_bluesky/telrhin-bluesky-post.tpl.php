<?php

/**
 * @file
 * Default template for one post in the "Bluesky: recent posts" block.
 *
 * To override it, copy this file to the theme and clear the cache. The numbers
 * beside the posts are added in telrhin_bluesky.css.
 *
 * Available variables (all ready to print):
 * - $tag: The post's first hashtag, linked. May be empty.
 * - $headline: The post's text, linked to the post on Bluesky.
 * - $link: A link to the web page the post shares. May be empty.
 * - $date: The post's date.
 * - $replies: The number of replies; 0 if there are none.
 * - $image: A thumbnail; the site's placeholder image if the post has none.
 *   Empty if images are turned off.
 *
 * @see template_preprocess_telrhin_bluesky_post()
 */
?>
<li class="telrhin-bluesky-post">
  <?php if ($tag): ?>
    <div class="telrhin-bluesky-tag"><?php print $tag; ?></div>
  <?php endif; ?>
  <div class="telrhin-bluesky-main">
    <div class="telrhin-bluesky-body">
      <div class="telrhin-bluesky-headline"><?php print $headline; ?></div>
      <?php if ($link): ?>
        <div class="telrhin-bluesky-link"><?php print $link; ?></div>
      <?php endif; ?>
      <div class="telrhin-bluesky-meta">
        <?php print $date; ?>
        <?php if ($replies): ?>
          <span aria-hidden="true">&middot;</span>
          <svg class="telrhin-bluesky-icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 2a6 6 0 0 0-5.2 9L2 14l3-.8A6 6 0 1 0 8 2z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
          <span aria-hidden="true"><?php print $replies; ?></span>
          <span class="element-invisible"><?php print format_plural($replies, '1 reply', '@count replies'); ?></span>
        <?php endif; ?>
      </div>
    </div>
    <?php print $image; ?>
  </div>
</li>

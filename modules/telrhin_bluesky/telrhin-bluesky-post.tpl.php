<?php

/**
 * @file
 * Default template for one post in the "Bluesky: recent posts" block.
 *
 * To override it, copy this file to the theme and clear the cache.
 *
 * Available variables (all ready to print):
 * - $text: The post's text as HTML, with links. May be empty.
 * - $image: The post's first image, linked to the post. May be empty.
 * - $card: A link to the web page the post shares. May be empty.
 * - $date: The post's date, linked to the post.
 *
 * @see template_preprocess_telrhin_bluesky_post()
 */
?>
<div class="telrhin-bluesky-post">
  <?php if ($text): ?>
    <div class="telrhin-bluesky-text"><?php print $text; ?></div>
  <?php endif; ?>
  <?php print $image; ?>
  <?php if ($card): ?>
    <div class="telrhin-bluesky-card"><?php print $card; ?></div>
  <?php endif; ?>
  <div class="telrhin-bluesky-date"><?php print $date; ?></div>
</div>

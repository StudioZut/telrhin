<?php
/**
 * @file
 * The primary PHP file for this theme.
 */

/**
 * Implements hook_preprocess_field().
 *
 * Styles blog post tags (field_tags) as Bootstrap buttons, matching the
 * hand-made "Sort by" buttons on the blog page. Spacing is in css/style.css.
 */
function telrhin_preprocess_field(&$variables) {
  if ($variables['element']['#field_name'] == 'field_tags') {
    foreach ($variables['items'] as $delta => $item) {
      // taxonomy_term_reference_link items are '#type' => 'link' elements.
      $variables['items'][$delta]['#options']['attributes']['class'][] = 'btn';
      $variables['items'][$delta]['#options']['attributes']['class'][] = 'btn-primary';
    }
  }
}

/**
 * Implements hook_preprocess_node().
 *
 * Blog posts (current "siteblog" and older "blog" types) show only the date,
 * as "Posted November 11, 2026", with no author name or picture. If the
 * post's "add Updated date to Posted date" checkbox (field_show_updated,
 * ticked by default) is on and it was last saved more than 7 days (calendar
 * days, site time zone) after it was posted, "(updated December 7, 2026)"
 * follows in a smaller span.updated. Untick the box when saving a minor edit.
 * Styles are in css/style.css.
 */
function telrhin_preprocess_node(&$variables) {
  if (in_array($variables['type'], array('siteblog', 'blog'), TRUE)) {
    $node = $variables['node'];
    $variables['submitted'] = t('Posted @date', array(
      '@date' => format_date($variables['created'], 'custom', 'F j, Y'),
    ));
    $show = field_get_items('node', $node, 'field_show_updated');
    $changed = isset($node->changed) ? $node->changed : 0;
    if (!empty($show[0]['value']) && $changed > $variables['created']) {
      // Compare dates as shown on the site, not raw seconds.
      $posted_day = date_create(format_date($variables['created'], 'custom', 'Y-m-d'));
      $updated_day = date_create(format_date($changed, 'custom', 'Y-m-d'));
      if ($posted_day->diff($updated_day)->days > 7) {
        $variables['submitted'] .= ' <span class="updated">' . t('(updated @date)', array(
          '@date' => format_date($changed, 'custom', 'F j, Y'),
        )) . '</span>';
      }
    }
    // The template prints the author picture in the same line; drop it too.
    $variables['user_picture'] = '';
  }
}

/**
 * Implements hook_preprocess_html().
 *
 * Adds the site icons (files at the docroot: favicon.ico,
 * apple-touch-icon.png, favicons/). The classic favicon link comes from the
 * theme's "Shortcut icon" setting, which points at /favicon.ico.
 *
 * Also adds the dark mode stylesheets. Their media query makes them follow the
 * device's setting; the script in html.tpl.php changes it when the visitor
 * picks a mode, and finds them by this exact media value.
 */
function telrhin_preprocess_html(&$variables) {
  $icons = array(
    array('rel' => 'icon', 'type' => 'image/png', 'sizes' => '32x32', 'href' => '/favicons/favicon-32x32.png'),
    array('rel' => 'icon', 'type' => 'image/png', 'sizes' => '192x192', 'href' => '/favicons/icon-192.png'),
    array('rel' => 'apple-touch-icon', 'sizes' => '180x180', 'href' => '/apple-touch-icon.png'),
  );
  foreach ($icons as $icon) {
    drupal_add_html_head_link($icon);
  }

  $dark = array(
    'media' => '(prefers-color-scheme: dark)',
    'group' => CSS_THEME,
    'every_page' => TRUE,
  );
  // Bootswatch's dark Slate theme, for the Bootstrap version in use. Its weight
  // puts it after Bootstrap (-2.98) and before the site's own styles.
  $slate = 'https://cdn.jsdelivr.net/npm/bootswatch@3.4.1/slate/bootstrap.min.css';
  drupal_add_css($slate, $dark + array('type' => 'external', 'weight' => -2));
  drupal_add_css(drupal_get_path('theme', 'telrhin') . '/css/dark.css', $dark + array('weight' => 100));
}

<?php

/**
 * @file
 * Default theme implementation to display the HTML structure of a single page.
 *
 * Variables:
 * - $css: An array of CSS files for the current page.
 * - $language: (object) The language the site is being displayed in.
 *   $language->language contains its textual representation.
 *   $language->dir contains the language direction. It will either be 'ltr' or
 *   'rtl'.
 * - $html_attributes:  String of attributes for the html element. It can be
 *   manipulated through the variable $html_attributes_array from preprocess
 *   functions.
 * - $html_attributes_array: An array of attribute values for the HTML element.
 *   It is flattened into a string within the variable $html_attributes.
 * - $body_attributes:  String of attributes for the BODY element. It can be
 *   manipulated through the variable $body_attributes_array from preprocess
 *   functions.
 * - $body_attributes_array: An array of attribute values for the BODY element.
 *   It is flattened into a string within the variable $body_attributes.
 * - $rdf_namespaces: All the RDF namespace prefixes used in the HTML document.
 * - $grddl_profile: A GRDDL profile allowing agents to extract the RDF data.
 * - $head_title: A modified version of the page title, for use in the TITLE
 *   tag.
 * - $head_title_array: (array) An associative array containing the string parts
 *   that were used to generate the $head_title variable, already prepared to be
 *   output as TITLE tag. The key/value pairs may contain one or more of the
 *   following, depending on conditions:
 *   - title: The title of the current page, if any.
 *   - name: The name of the site.
 *   - slogan: The slogan of the site, if any, and if there is no title.
 * - $head: Markup for the HEAD section (including meta tags, keyword tags, and
 *   so on).
 * - $styles: Style tags necessary to import all CSS files for the page.
 * - $scripts: Script tags necessary to load the JavaScript files and settings
 *   for the page.
 * - $page_top: Initial markup from any modules that have altered the
 *   page. This variable should always be output first, before all other dynamic
 *   content.
 * - $page: The rendered page content.
 * - $page_bottom: Final closing markup from any modules that have altered the
 *   page. This variable should always be output last, after all other dynamic
 *   content.
 * - $classes String of classes that can be used to style contextually through
 *   CSS.
 *
 * @see bootstrap_preprocess_html()
 * @see template_preprocess()
 * @see template_preprocess_html()
 * @see template_process()
 *
 * @ingroup templates
 */
?><!DOCTYPE html>
<html<?php print $html_attributes;?><?php print $rdf_namespaces;?>>
<head>
  <link rel="profile" href="<?php print $grddl_profile; ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php print $head; ?>
  <link rel="alternate" type="application/rss+xml" title="Telrhin: a campaign setting for dice & paper roleplaying" href="https://telrhin.com/blogposts.xml" />
  <title><?php print $head_title; ?></title>
  <?php print $styles; ?>
  <script>
  /* Color mode: "auto" follows the device, through the media query on the dark
     stylesheets; "light" and "dark" (remembered in this browser) override it.
     This has to run here, before the page is drawn, to avoid a flash. */
  window.telrhinColorMode = (function () {
    var key = 'telrhin-color-mode', auto = '(prefers-color-scheme: dark)', chosen = 'auto';
    var sheets = document.querySelectorAll('link[media="' + auto + '"], style[media="' + auto + '"]');
    function apply() {
      try { chosen = localStorage.getItem(key) || 'auto'; } catch (e) {}
      var media = {light: 'not all', dark: 'all'}[chosen] || auto;
      for (var i = 0; i < sheets.length; i++) { sheets[i].media = media; }
    }
    apply();
    // On a light device the browser treats the dark stylesheets as optional and
    // draws the page without waiting for them. If the visitor chose dark, hide
    // the page until they have loaded (3 seconds at most).
    if (chosen === 'dark' && !(window.matchMedia && matchMedia(auto).matches)) {
      var cover = document.createElement('style'), start = Date.now();
      cover.textContent = 'html { background: #272b30; } body { visibility: hidden; }';
      document.head.appendChild(cover);
      (function wait() {
        for (var i = 0; i < sheets.length; i++) {
          if (!sheets[i].sheet && Date.now() - start < 3000) {
            setTimeout(wait, 10);
            return;
          }
        }
        document.head.removeChild(cover);
      })();
    }
    return {
      apply: apply,
      get: function () { return chosen; },
      set: function (mode) {
        try { localStorage.setItem(key, mode); } catch (e) {}
        chosen = mode;
        apply();
      }
    };
  })();
  </script>
  <!-- HTML5 element support for IE6-8 -->
  <!--[if lt IE 9]>
    <script src="https://cdn.jsdelivr.net/html5shiv/3.7.3/html5shiv-printshiv.min.js"></script>
  <![endif]-->
  <!-- Osano test -->
  <!-- <script src="https://cmp.osano.com/AzyfddTRtqi1560Dk/c7edc727-6987-4bd2-8e0b-5b244847fa1a/osano.js?variant=five"></script> -->
  <?php print $scripts; ?>
</head>
<body<?php print $body_attributes; ?>>
  <div id="skip-link">
    <a href="#main-content" class="element-invisible element-focusable"><?php print t('Skip to main content'); ?></a>
  </div>
  <?php print $page_top; ?>
  <?php print $page; ?>
  <?php print $page_bottom; ?>
</body>
</html>

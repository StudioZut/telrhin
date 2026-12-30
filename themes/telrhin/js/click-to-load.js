/**
 * @file
 * Click-to-load embeds: a link with class "click-to-load" whose href is a
 * SoundCloud player URL is replaced by the player only when it is clicked,
 * so SoundCloud (and its cookies) never loads unless the visitor asks for it.
 *
 * Markup, in page or block bodies:
 *   <div class="click-to-load"><a class="btn btn-primary click-to-load-button"
 *     href="https://w.soundcloud.com/player/?url=..." data-embed-height="166"
 *     target="_blank" rel="noopener">&#9654; Play (load the widget)</a> ...</div>
 *
 * Without JavaScript the link opens the player in a new tab.
 */
(function () {
  'use strict';

  var ALLOWED = /^https:\/\/w\.soundcloud\.com\/player\/\?/;

  document.addEventListener('click', function (event) {
    var link = event.target.closest ? event.target.closest('a.click-to-load-button') : null;
    if (!link || !ALLOWED.test(link.href)) {
      return;
    }
    event.preventDefault();
    var height = parseInt(link.getAttribute('data-embed-height'), 10) || 166;
    var frame = document.createElement('iframe');
    frame.src = link.href.replace('auto_play=false', 'auto_play=true');
    frame.width = '100%';
    frame.height = String(height);
    frame.title = 'SoundCloud player';
    frame.setAttribute('frameborder', 'no');
    frame.setAttribute('scrolling', 'no');
    frame.setAttribute('allow', 'autoplay');
    var wrapper = link.closest('.click-to-load') || link;
    wrapper.parentNode.replaceChild(frame, wrapper);
  });
})();

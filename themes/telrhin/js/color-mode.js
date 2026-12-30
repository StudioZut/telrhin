/**
 * @file
 * The Auto / Light / Dark buttons in the header (hamburger menu on phones).
 *
 * The mode itself is applied by the script in html.tpl.php, which has to run
 * before the page is drawn. Without JavaScript the buttons stay hidden and the
 * page follows the device's setting.
 */
(function () {
  'use strict';

  function init() {
    var group = document.querySelector('.color-mode');
    if (!group || !window.telrhinColorMode) {
      return;
    }
    var buttons = group.querySelectorAll('[data-color-mode]');

    function update() {
      for (var i = 0; i < buttons.length; i++) {
        var active = buttons[i].getAttribute('data-color-mode') === window.telrhinColorMode.get();
        buttons[i].setAttribute('aria-pressed', active ? 'true' : 'false');
        buttons[i].className = buttons[i].className.replace(/ ?\bactive\b/, '') + (active ? ' active' : '');
      }
    }

    group.addEventListener('click', function (event) {
      var button = event.target.closest('[data-color-mode]');
      if (button) {
        window.telrhinColorMode.set(button.getAttribute('data-color-mode'));
        update();
      }
    });
    // Follow a change made in another tab.
    window.addEventListener('storage', function () {
      window.telrhinColorMode.apply();
      update();
    });

    update();
    group.hidden = false;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  }
  else {
    init();
  }
})();

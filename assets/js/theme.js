/*
  theme.js: the dark mode button.
  owner: Vickson + Izzat (feature/public-ui)

  the first choice is already made by the small script in header.php (so theres no white flash).
  this file only handles clicking the moon/sun button and remembering the choice in localStorage.
  all the actual colours are in style.css under [data-theme="dark"].
*/

(function () {
  'use strict';

  var T = window.MINDSYNC_T || {};
  var root = document.documentElement;
  var button = document.querySelector('[data-theme-toggle]');
  if (!button) return;

  // button label says what will happen when you press it
  function updateLabel() {
    var isDark = root.getAttribute('data-theme') === 'dark';
    button.setAttribute('aria-label', isDark ? T.theme_to_light : T.theme_to_dark);
    button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
  }

  button.addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);

    // localStorage can be blocked in private mode, so try/catch. the theme still changes, it just isnt remembered
    try {
      localStorage.setItem('mindsync-theme', next);
    } catch (err) {}

    updateLabel();

    // small spin on the icon so it feels like a switch (skipped if the user wants less motion)
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (typeof window.anime === 'function' && !reduceMotion) {
      anime({ targets: button.querySelectorAll('svg'), rotate: [-90, 0], scale: [0.6, 1], duration: 350, easing: 'easeOutBack' });
    }
  });

  updateLabel();
})();

(function () {
  'use strict';
  var button = document.getElementById('theme-toggle');
  if (!button) return;

  function systemTheme() {
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  function apply(mode) {
    var theme = mode === 'system' ? systemTheme() : mode;
    document.documentElement.dataset.theme = theme;
    button.setAttribute('aria-label', 'Color theme: ' + mode + '. Click to switch.');
    button.setAttribute('title', 'Color theme: ' + mode + ' (click to switch)');
    button.dataset.mode = mode;
  }
  var mode = 'system';
  try {
    var stored = localStorage.getItem('litevo-theme');
    if (stored === 'light' || stored === 'dark' || stored === 'system') mode = stored;
  } catch (e) {}
  apply(mode);

  button.addEventListener('click', function () {
    mode = mode === 'system' ? 'light' : mode === 'light' ? 'dark' : 'system';
    try { localStorage.setItem('litevo-theme', mode); } catch (e) {}
    apply(mode);
  });

  if (window.matchMedia) {
    var media = window.matchMedia('(prefers-color-scheme: dark)');
    var changed = function () { if (mode === 'system') apply('system'); };
    if (media.addEventListener) media.addEventListener('change', changed);
    else if (media.addListener) media.addListener(changed);
  }
}());

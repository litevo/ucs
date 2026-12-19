<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $page_title; ?></title>
<meta name="description" content="Saha — Union Catalog">
<?php echo $metadata; ?>
<link rel="icon" href="assets/saha-logo.png" type="image/png">
<link rel="stylesheet" href="<?php echo THEMES_WEB_ROOT_DIR; ?>litevo/style.css">
</head>
<body>
<a class="skip-link" href="#main-content"><?php echo __('Skip to content'); ?></a>
<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="index.php" aria-label="Saha home">
      <img src="assets/saha-logo.png" alt="" width="38" height="38">
      <span class="brand-copy"><strong><?php echo htmlspecialchars($sysconf['server']['name'], ENT_QUOTES, 'UTF-8'); ?></strong><small><?php echo htmlspecialchars($sysconf['server']['subname'], ENT_QUOTES, 'UTF-8'); ?></small></span>
    </a>
    <form class="header-search" name="simpleSearch" action="index.php" method="get">
      <label class="sr-only" for="quick-search"><?php echo __('Search'); ?></label>
      <input id="quick-search" type="search" name="keywords" placeholder="<?php echo __('Search the catalog'); ?>" value="<?php echo isset($_GET['keywords']) ? htmlspecialchars($_GET['keywords'], ENT_QUOTES, 'UTF-8') : ''; ?>">
      <button class="advanced-trigger" type="button" id="advanced-trigger" aria-label="<?php echo __('Advanced search'); ?>" title="<?php echo __('Advanced search'); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10m-7 6h4"></path><circle cx="8" cy="6" r="1.5"></circle><circle cx="15" cy="12" r="1.5"></circle><circle cx="12" cy="18" r="1.5"></circle></svg></button>
      <button class="header-search-submit" type="submit" name="search" value="Search" aria-label="<?php echo __('Search'); ?>" title="<?php echo __('Search'); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg></button>
    </form>
    <button class="theme-toggle" type="button" aria-label="Toggle color theme" title="Toggle color theme">◐</button>
    <button class="menu-toggle" type="button" id="menu-toggle" aria-label="<?php echo __('Open menu'); ?>" aria-controls="main-nav" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
    <nav class="main-nav" id="main-nav" aria-label="Main navigation" hidden>
      <a href="index.php"><?php echo __('Home'); ?></a>
      <a href="index.php?p=libinfo"><?php echo __('Library Information'); ?></a>
      <a href="index.php?p=connection-test">آزمایش اتصال کتابخانه</a>
      <a href="index.php?p=help"><?php echo __('Help on Search'); ?></a>
    </nav>
  </div>
</header>
<main id="main-content" class="page-shell">
  <?php $show_welcome = trim(strip_tags((string) $main_content)) === ''; ?>
  <?php if ($show_welcome) { ?>
  <section class="welcome-hero" aria-label="<?php echo htmlspecialchars($sysconf['server']['name'], ENT_QUOTES, 'UTF-8'); ?>">
    <img src="assets/saha-logo.png" alt="" width="112" height="112">
    <h1><?php echo $sysconf['server']['name']; ?></h1>
    <p><?php echo $sysconf['server']['subname']; ?></p>
  </section>
  <?php } ?>
  <div class="toast-region" id="toast-region" aria-live="polite" aria-atomic="false">
    <?php if (!empty($header_info)) { ?><section class="toast toast-alert" role="alert"><div class="toast-message"><?php echo $header_info; ?></div></section><?php } ?>
    <?php if (!empty($toast_message)) {
      $toast_severity = isset($toast_severity) && in_array($toast_severity, array('critical', 'error', 'warning', 'info'), true) ? $toast_severity : 'error';
      $toast_class = $toast_severity === 'info' ? 'toast-info' : 'toast-alert';
      $toast_role = $toast_severity === 'info' ? 'status' : 'alert';
    ?>
    <section class="toast <?php echo $toast_class; ?>" role="<?php echo $toast_role; ?>" data-severity="<?php echo $toast_severity; ?>">
      <div class="toast-message"><?php echo htmlspecialchars($toast_message, ENT_QUOTES, 'UTF-8'); ?></div>
    </section>
    <?php } ?>
  </div>
  <?php if (!empty($info)) { ?><div class="catalog-summary"><?php echo $info; ?></div><?php } ?>
  <aside class="notification-dock" id="notification-dock">
    <section class="notification-panel" id="notification-panel" aria-labelledby="notification-title" hidden>
      <header class="notification-panel-header">
        <strong id="notification-title"><?php echo __('Messages'); ?></strong>
        <button type="button" class="notification-clear" id="notification-clear"><?php echo __('Clear all'); ?></button>
      </header>
      <div class="notification-history" id="notification-history">
        <p class="notification-empty"><?php echo __('No messages'); ?></p>
      </div>
    </section>
    <button type="button" class="notification-toggle" id="notification-toggle"
      aria-label="<?php echo __('Show messages'); ?>" aria-controls="notification-panel" aria-expanded="false"
      title="<?php echo __('Messages'); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
      <span class="notification-count" id="notification-count" hidden>0</span>
    </button>
  </aside>
  <div class="advanced-modal" id="advanced-modal" hidden>
    <button class="advanced-backdrop" type="button" data-close-advanced aria-label="<?php echo __('Close'); ?>"></button>
    <section class="advanced-dialog" role="dialog" aria-modal="true" aria-labelledby="advanced-title">
      <header class="advanced-dialog-header"><h2 id="advanced-title"><?php echo __('Advanced search'); ?></h2><button type="button" class="advanced-close" data-close-advanced aria-label="<?php echo __('Close'); ?>">×</button></header>
      <form action="index.php" method="get" class="advanced-grid">
        <label><?php echo __('Title'); ?><input type="text" name="title"></label>
        <label><?php echo __('Author(s)'); ?><?php echo $advsearch_author; ?></label>
        <label><?php echo __('Subject(s)'); ?><?php echo $advsearch_topic; ?></label>
        <label><?php echo __('ISBN/ISSN'); ?><input type="text" name="isbn"></label>
        <label><?php echo __('GMD'); ?><select name="gmd"><?php echo $gmd_list; ?></select></label>
        <label><?php echo __('Location'); ?><select name="node"><?php echo $location_list; ?></select></label>
        <button type="submit" name="search" value="Search"><?php echo __('Search'); ?></button>
      </form>
    </section>
  </div>
  <section class="results" aria-label="<?php echo __('Catalog results'); ?>">
    <?php echo $main_content; ?>
  </section>
</main>
<footer class="site-footer">
  <div class="footer-inner"><span><?php echo $sysconf['page_footer']; ?></span>
    <form name="langSelect" action="index.php" method="get"><label for="select-lang"><?php echo __('Language'); ?></label><select id="select-lang" name="select_lang" onchange="this.form.submit()"><?php echo $language_select; ?></select></form>
  </div>
</footer>
<script src="<?php echo JS_WEB_ROOT_DIR; ?>jquery.js"></script>
<script src="<?php echo JS_WEB_ROOT_DIR; ?>form.js"></script>
<script>
(function () {
  var key = 'saha-theme';
  var saved = null;
  try { saved = localStorage.getItem(key); } catch (e) {}
  if (saved === 'light' || saved === 'dark') document.documentElement.setAttribute('data-theme', saved);
  var menuButton = document.getElementById('menu-toggle');
  var mainNav = document.getElementById('main-nav');
  if (menuButton && mainNav) {
    menuButton.addEventListener('click', function () {
      var opening = mainNav.hidden;
      mainNav.hidden = !opening;
      menuButton.setAttribute('aria-expanded', opening ? 'true' : 'false');
      menuButton.setAttribute('aria-label', opening ? <?php echo json_encode(__('Close menu')); ?> : <?php echo json_encode(__('Open menu')); ?>);
    });
    document.addEventListener('click', function (event) {
      if (!event.target.closest('.header-inner') && !mainNav.hidden) {
        mainNav.hidden = true;
        menuButton.setAttribute('aria-expanded', 'false');
      }
    });
  }
  var advancedModal = document.getElementById('advanced-modal');
  var advancedTrigger = document.getElementById('advanced-trigger');
  var advancedClose = advancedModal ? advancedModal.querySelectorAll('[data-close-advanced]') : [];
  function closeAdvanced() {
    if (!advancedModal || advancedModal.hidden) return;
    advancedModal.hidden = true;
    document.body.classList.remove('modal-open');
    if (advancedTrigger) advancedTrigger.focus();
  }
  if (advancedTrigger && advancedModal) {
    advancedTrigger.addEventListener('click', function () {
      advancedModal.hidden = false;
      document.body.classList.add('modal-open');
      var firstField = advancedModal.querySelector('input, select, button');
      if (firstField) firstField.focus();
    });
    advancedClose.forEach(function (item) { item.addEventListener('click', closeAdvanced); });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeAdvanced();
    });
  }
  var button = document.querySelector('.theme-toggle');
  if (button) button.addEventListener('click', function () {
    var current = document.documentElement.getAttribute('data-theme');
    var next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    try { localStorage.setItem(key, next); } catch (e) {}
  });

  // Keep a session-scoped message history behind the floating bell.
  var historyKey = 'saha-message-history';
  var historyList = document.getElementById('notification-history');
  var historyCount = document.getElementById('notification-count');
  var historyPanel = document.getElementById('notification-panel');
  var historyToggle = document.getElementById('notification-toggle');
  var history = [];
  try {
    var stored = sessionStorage.getItem(historyKey);
    if (stored) {
      var parsedHistory = JSON.parse(stored);
      if (Array.isArray(parsedHistory)) {
        history = parsedHistory.filter(function (item) {
          return item && typeof item.text === 'string' &&
            (item.severity === 'critical' || item.severity === 'error' ||
             item.severity === 'warning' || item.severity === 'info') &&
            typeof item.time === 'string';
        }).slice(0, 30);
      }
    }
  } catch (e) { history = []; }

  function saveHistory() {
    try { sessionStorage.setItem(historyKey, JSON.stringify(history.slice(0, 30))); } catch (e) {}
  }
  function renderHistory() {
    historyList.innerHTML = '';
    if (!history.length) {
      var empty = document.createElement('p');
      empty.className = 'notification-empty';
      empty.textContent = <?php echo json_encode(__('No messages')); ?>;
      historyList.appendChild(empty);
    } else {
      history.forEach(function (item) {
        var entry = document.createElement('article');
        entry.className = 'notification-entry ' + (item.severity !== 'info' ? 'notification-entry-alert' : '');
        var time = document.createElement('time');
        time.textContent = item.time;
        var body = document.createElement('div');
        body.className = 'notification-entry-body';
        body.textContent = item.text;
        entry.appendChild(time);
        entry.appendChild(body);
        historyList.appendChild(entry);
      });
    }
    historyCount.textContent = history.length > 99 ? '99+' : String(history.length);
    historyCount.hidden = history.length === 0;
  }
  historyToggle.addEventListener('click', function () {
    var opening = historyPanel.hidden;
    historyPanel.hidden = !opening;
    historyToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
  });
  document.getElementById('notification-clear').addEventListener('click', function () {
    history = [];
    saveHistory();
    renderHistory();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !historyPanel.hidden) {
      historyPanel.hidden = true;
      historyToggle.setAttribute('aria-expanded', 'false');
      historyToggle.focus();
    }
  });
  document.addEventListener('click', function (event) {
    if (!event.target.closest('.notification-dock') && !historyPanel.hidden) {
      historyPanel.hidden = true;
      historyToggle.setAttribute('aria-expanded', 'false');
    }
  });

  // Archive each message before showing its temporary floating toast.
  document.querySelectorAll('.toast').forEach(function (toast) {
    var message = toast.querySelector('.toast-message');
    history.unshift({
      severity: toast.getAttribute('data-severity') ||
        (toast.classList.contains('toast-alert') ? 'error' : 'info'),
      text: message ? message.textContent : toast.textContent,
      time: new Date().toLocaleString()
    });
    history = history.slice(0, 30);

    var close = document.createElement('button');
    close.type = 'button';
    close.className = 'toast-close';
    close.setAttribute('aria-label', 'Close notification');
    close.innerHTML = '&times;';
    toast.appendChild(close);

    var delay = toast.classList.contains('toast-alert') ? 10000 : 6000;
    var remaining = delay;
    var started = Date.now();
    var timer;

    function dismiss() {
      toast.classList.add('toast-hiding');
      toast.addEventListener('transitionend', function () { toast.remove(); }, { once: true });
      window.setTimeout(function () { if (toast.isConnected) toast.remove(); }, 350);
    }
    function startTimer() {
      started = Date.now();
      timer = window.setTimeout(dismiss, remaining);
    }
    function pauseTimer() {
      window.clearTimeout(timer);
      remaining = Math.max(0, remaining - (Date.now() - started));
    }
    close.addEventListener('click', dismiss);
    toast.addEventListener('mouseenter', pauseTimer);
    toast.addEventListener('mouseleave', function () {
      if (remaining <= 0) dismiss(); else startTimer();
    });
    toast.addEventListener('focusin', pauseTimer);
    toast.addEventListener('focusout', function (event) {
      if (!toast.contains(event.relatedTarget)) {
        if (remaining <= 0) dismiss(); else startTimer();
      }
    });
    startTimer();
  });
  saveHistory();
  renderHistory();
}());
</script>
</body>
</html>

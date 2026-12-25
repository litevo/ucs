<!doctype html>
<?php
$document_locale = isset($sysconf['default_lang']) ? $sysconf['default_lang'] : 'en_US';
$document_language = strtolower(substr($document_locale, 0, 2));
$document_direction = in_array($document_language, array('ar', 'fa', 'he', 'ur'), true) ? 'rtl' : 'ltr';
?>
<html lang="<?php echo htmlspecialchars(str_replace('_', '-', $document_locale), ENT_QUOTES, 'UTF-8'); ?>" dir="<?php echo $document_direction; ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
<meta name="description" content="Atria — Union Catalog">
<?php echo $metadata; ?>
<link rel="icon" href="assets/saha-logo.png" type="image/png">
<link rel="stylesheet" href="<?php echo THEMES_WEB_ROOT_DIR; ?>litevo-rtl/style.css">
</head>
<body class="atria-app">
<a class="skip-link" href="#main-content"><?php echo __('Skip to main content'); ?></a>
<div class="atria-layout" id="atria-layout">
  <div class="sidebar-scrim" id="sidebar-scrim"></div>
  <aside class="atria-sidebar" id="atria-sidebar" aria-label="<?php echo htmlspecialchars(__('Main navigation'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="sidebar-brand-row">
      <a class="atria-brand" href="index.php" title="<?php echo htmlspecialchars(__('Home'), ENT_QUOTES, 'UTF-8'); ?>">
        <img src="assets/saha-logo.png" alt="" width="38" height="38">
        <span class="atria-brand-copy"><strong><?php echo htmlspecialchars($sysconf['server']['name'], ENT_QUOTES, 'UTF-8'); ?></strong><small><?php echo __('Smart Library Workspace'); ?></small></span>
      </a>
      <button class="sidebar-collapse" id="sidebar-collapse" type="button" aria-label="<?php echo htmlspecialchars(__('Collapse sidebar'), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(__('Collapse sidebar'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5 8 12l7 7"></path></svg></button>
    </div>

    <a class="sidebar-new-search" href="index.php" title="<?php echo htmlspecialchars(__('New search'), ENT_QUOTES, 'UTF-8'); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg><span><?php echo __('New search'); ?></span>
    </a>

    <nav class="sidebar-nav" aria-label="<?php echo htmlspecialchars(__('Library menu'), ENT_QUOTES, 'UTF-8'); ?>">
      <div class="sidebar-section-label"><?php echo __('Library'); ?></div>
      <a class="sidebar-link <?php echo empty($_GET['p']) && empty($_GET['search']) ? 'is-active' : ''; ?>" href="index.php" title="<?php echo htmlspecialchars(__('Home'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"></path></svg><span><?php echo __('Home'); ?></span></a>
      <a class="sidebar-link" href="index.php?p=libinfo" title="<?php echo htmlspecialchars(__('About the library'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"></path></svg><span><?php echo __('About the library'); ?></span></a>
      <a class="sidebar-link" href="index.php?p=help" title="<?php echo htmlspecialchars(__('Search help'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M9.6 9a2.5 2.5 0 1 1 4.2 1.8c-1.1 1-1.8 1.3-1.8 3M12 17.5h.01"></path></svg><span><?php echo __('Search help'); ?></span></a>
      <button class="sidebar-link sidebar-action" id="sidebar-advanced" type="button" title="<?php echo htmlspecialchars(__('Advanced search'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="M4 6h16M7 12h10m-7 6h4"></path><circle cx="8" cy="6" r="1.5"></circle><circle cx="15" cy="12" r="1.5"></circle></svg><span><?php echo __('Advanced search'); ?></span></button>
      <button class="sidebar-link sidebar-action" type="button" data-preview-action="<?php echo htmlspecialchars(__('My list'), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(__('My list'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="M6 4h12a2 2 0 0 1 2 2v15l-8-4-8 4V6a2 2 0 0 1 2-2Z"></path></svg><span><?php echo __('My list'); ?></span></button>
      <button class="sidebar-link sidebar-action" type="button" data-preview-action="<?php echo htmlspecialchars(__('Reading recommendations'), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(__('Reading recommendations'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1"></path><circle cx="12" cy="12" r="4"></circle></svg><span><?php echo __('Reading recommendations'); ?></span></button>
    </nav>

    <div class="sidebar-history">
      <div class="sidebar-section-label history-heading"><span><?php echo __('Recent searches'); ?></span><button type="button" id="clear-history" title="<?php echo htmlspecialchars(__('Clear history'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(__('Clear history'), ENT_QUOTES, 'UTF-8'); ?>">×</button></div>
      <div id="recent-searches" class="recent-searches"><p class="history-empty"><?php echo __('Your searches will appear here.'); ?></p></div>
    </div>

    <div class="sidebar-bottom">
      <div class="sidebar-account-note"><?php echo __('Sign in to save books and create a personal list.'); ?></div>
      <a class="sidebar-login" href="javascript:void(0)" data-preview-action="<?php echo htmlspecialchars(__('User sign in'), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(__('Sign in'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"></path></svg><span><?php echo __('Sign in'); ?></span></a>
      <a class="sidebar-register" href="javascript:void(0)" data-preview-action="<?php echo htmlspecialchars(__('User registration'), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(__('Register'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo __('Create an account'); ?></a>
      <div class="sidebar-version"><span class="status-dot"></span> Atria UI <small><?php echo __('Preview version'); ?></small></div>
    </div>
  </aside>

  <div class="atria-main">
    <header class="atria-topbar">
      <div class="topbar-leading">
        <button class="mobile-menu-toggle" id="mobile-menu-toggle" type="button" aria-label="<?php echo htmlspecialchars(__('Open menu'), ENT_QUOTES, 'UTF-8'); ?>" aria-controls="atria-sidebar" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
        <span class="topbar-context"><?php echo !empty($_GET['p']) ? htmlspecialchars(ucfirst(str_replace('_', ' ', $_GET['p'])), ENT_QUOTES, 'UTF-8') : (!empty($_GET['search']) || !empty($_GET['keywords']) ? 'Search results' : ''); ?></span>
      </div>
      <div class="topbar-actions">
        <?php if (!defined('LIGHTWEIGHT_MODE') && isset($sysconf['enable_xml_result']) && $sysconf['enable_xml_result'] && (!empty($_GET['search']) || !empty($_GET['keywords']))) { ?>
        <a class="toolbar-button" href="index.php?resultXML=true&amp;<?php echo htmlspecialchars($_SERVER['QUERY_STRING'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" title="<?php echo htmlspecialchars(__('XML export'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"></path></svg><span>XML</span></a>
        <?php } ?>
        <?php if (isset($_GET['p']) && $_GET['p'] === 'show_detail' && isset($sysconf['enable_xml_detail']) && $sysconf['enable_xml_detail'] && !defined('LIGHTWEIGHT_MODE')) { ?>
        <a class="toolbar-button" href="index.php?p=show_detail&amp;inXML=true&amp;id=<?php echo (int)$_GET['id']; ?>" target="_blank" rel="noopener" title="<?php echo htmlspecialchars(__('XML details'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"></path></svg><span>XML</span></a>
        <?php } ?>
        <button class="toolbar-button" id="share-page" type="button" title="<?php echo htmlspecialchars(__('Share'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><path d="m8.7 10.7 6.6-4.4m-6.6 7 6.6 4.4"></path></svg><span><?php echo __('Share'); ?></span></button>
        <button class="toolbar-button" id="print-page" type="button" title="<?php echo htmlspecialchars(__('Print page'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M7 14h10v7H7z"></path></svg><span><?php echo __('Print'); ?></span></button>
        <button class="toolbar-icon-button theme-toggle" type="button" aria-label="<?php echo htmlspecialchars(__('Change color theme'), ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars(__('Toggle light/dark mode'), ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg></button>
      </div>
    </header>

    <main id="main-content" class="atria-content">
      <?php $show_welcome = trim(strip_tags((string) $main_content)) === ''; ?>
      <?php if ($show_welcome) { ?>
      <section class="atria-welcome">
        <div class="welcome-mark"><img src="assets/saha-logo.png" alt="" width="58" height="58"></div>
        <p class="welcome-kicker"><?php echo __('Welcome to the library'); ?></p>
        <h1><?php echo __('What are you looking for today?'); ?></h1>
        <p class="welcome-description"><?php echo __('Search library resources and find the book you are looking for.'); ?></p>
        <form class="atria-search-form" action="index.php" method="get" data-recent-search>
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg>
          <input type="search" name="keywords" placeholder="<?php echo htmlspecialchars(__('Book title, author, subject, or keyword...'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(__('Search query'), ENT_QUOTES, 'UTF-8'); ?>">
          <button type="submit" name="search" value="Search"><?php echo __('Search'); ?> <span>↵</span></button>
        </form>
        <button class="welcome-advanced" type="button" id="welcome-advanced"><?php echo __('Advanced search'); ?></button>
        <div class="welcome-suggestions"><span><?php echo __('Suggestions:'); ?></span><button type="button" data-fill-search="<?php echo htmlspecialchars(__('Persian literature'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo __('Persian literature'); ?></button><button type="button" data-fill-search="<?php echo htmlspecialchars(__('Artificial intelligence'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo __('Artificial intelligence'); ?></button><button type="button" data-fill-search="<?php echo htmlspecialchars(__('Iranian history'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo __('Iranian history'); ?></button></div>
      </section>
      <?php } ?>

      <div class="toast-region" id="toast-region" aria-live="polite" aria-atomic="false">
        <?php if (!empty($header_info)) { ?><section class="toast toast-alert" role="alert"><div class="toast-message"><?php echo $header_info; ?></div></section><?php } ?>
        <?php if (!empty($toast_message)) {
          $toast_severity = isset($toast_severity) && in_array($toast_severity, array('critical', 'error', 'warning', 'info'), true) ? $toast_severity : 'error';
        ?>
        <section class="toast toast-alert" role="alert" data-severity="<?php echo $toast_severity; ?>"><div class="toast-message"><?php echo htmlspecialchars($toast_message, ENT_QUOTES, 'UTF-8'); ?></div></section>
        <?php } ?>
      </div>

      <?php
        $display_info = isset($info) ? $info : '';
        $display_info = preg_replace('~<div><a href="index\.php\?resultXML=.*?</a></div>~s', '', $display_info);
      ?>
      <?php if (!empty($display_info)) { ?><div class="catalog-summary"><?php echo $display_info; ?></div><?php } ?>

      <section class="atria-results" aria-label="<?php echo htmlspecialchars(__('Library content'), ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo $main_content; ?>
      </section>
      <footer class="atria-footer">
        <span><?php echo htmlspecialchars($sysconf['page_footer'], ENT_QUOTES, 'UTF-8'); ?></span>
        <form name="langSelect" action="index.php" method="get"><label for="select-lang"><?php echo __('Language'); ?></label><select id="select-lang" name="select_lang" onchange="this.form.submit()"><?php echo $language_select; ?></select></form>
      </footer>
    </main>
  </div>
</div>

<div class="advanced-modal" id="advanced-modal" hidden>
  <button class="advanced-backdrop" type="button" data-close-advanced aria-label="<?php echo htmlspecialchars(__('Close'), ENT_QUOTES, 'UTF-8'); ?>"></button>
  <section class="advanced-dialog" role="dialog" aria-modal="true" aria-labelledby="advanced-title">
    <header class="advanced-dialog-header"><div><span class="welcome-kicker"><?php echo __('Refine your search'); ?></span><h2 id="advanced-title"><?php echo __('Advanced search'); ?></h2></div><button type="button" class="advanced-close" data-close-advanced aria-label="<?php echo htmlspecialchars(__('Close'), ENT_QUOTES, 'UTF-8'); ?>">×</button></header>
    <form action="index.php" method="get" class="advanced-grid" data-recent-search>
      <label><?php echo __('Title'); ?><input type="text" name="title" placeholder="<?php echo htmlspecialchars(__('Book title'), ENT_QUOTES, 'UTF-8'); ?>"></label>
      <label><?php echo __('Author'); ?><?php echo $advsearch_author; ?></label>
      <label><?php echo __('Subject'); ?><?php echo $advsearch_topic; ?></label>
      <label><?php echo __('ISBN / ISSN'); ?><input type="text" name="isbn" placeholder="ISBN / ISSN"></label>
      <label><?php echo __('Document type'); ?><select name="gmd"><?php echo $gmd_list; ?></select></label>
      <label><?php echo __('Holding location'); ?><select name="node"><?php echo $location_list; ?></select></label>
      <div class="advanced-dialog-actions"><button type="submit" name="search" value="Search"><?php echo __('Search resources'); ?></button></div>
    </form>
  </section>
</div>
<div class="atria-live-message" id="atria-live-message" role="status" aria-live="polite"></div>

<script src="<?php echo JS_WEB_ROOT_DIR; ?>jquery.js"></script>
<script src="<?php echo JS_WEB_ROOT_DIR; ?>form.js"></script>
<script>
(function () {
  var root = document.documentElement;
  var themeKey = 'atria-theme';
  try { var savedTheme = localStorage.getItem(themeKey); if (savedTheme === 'light' || savedTheme === 'dark') root.setAttribute('data-theme', savedTheme); } catch (e) {}
  document.querySelectorAll('.theme-toggle').forEach(function (button) {
    button.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem(themeKey, next); } catch (e) {}
    });
  });

  var layout = document.getElementById('atria-layout');
  var sidebar = document.getElementById('atria-sidebar');
  var collapseButton = document.getElementById('sidebar-collapse');
  var mobileButton = document.getElementById('mobile-menu-toggle');
  var scrim = document.getElementById('sidebar-scrim');
  try { if (localStorage.getItem('atria-sidebar-collapsed') === '1') layout.classList.add('sidebar-collapsed'); } catch (e) {}
  if (collapseButton) collapseButton.addEventListener('click', function () {
    layout.classList.toggle('sidebar-collapsed');
    try { localStorage.setItem('atria-sidebar-collapsed', layout.classList.contains('sidebar-collapsed') ? '1' : '0'); } catch (e) {}
  });
  function closeMobileSidebar() {
    layout.classList.remove('mobile-sidebar-open');
    if (mobileButton) mobileButton.setAttribute('aria-expanded', 'false');
  }
  if (mobileButton) mobileButton.addEventListener('click', function () {
    var open = !layout.classList.contains('mobile-sidebar-open');
    layout.classList.toggle('mobile-sidebar-open', open);
    mobileButton.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  if (scrim) scrim.addEventListener('click', closeMobileSidebar);
  if (sidebar) sidebar.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', closeMobileSidebar); });

  var modal = document.getElementById('advanced-modal');
  var triggers = [document.getElementById('sidebar-advanced'), document.getElementById('welcome-advanced')];
  function openAdvanced() {
    if (!modal) return;
    modal.hidden = false; document.body.classList.add('modal-open');
    var first = modal.querySelector('input, select, button'); if (first) first.focus();
  }
  function closeAdvanced() {
    if (!modal) return;
    modal.hidden = true; document.body.classList.remove('modal-open');
  }
  triggers.forEach(function (button) { if (button) button.addEventListener('click', openAdvanced); });
  if (modal) modal.querySelectorAll('[data-close-advanced]').forEach(function (button) { button.addEventListener('click', closeAdvanced); });

  var live = document.getElementById('atria-live-message');
  var liveTimer;
  function announce(message) {
    if (!live) return;
    live.textContent = message; live.classList.add('is-visible');
    window.clearTimeout(liveTimer); liveTimer = window.setTimeout(function () { live.classList.remove('is-visible'); }, 3200);
  }
  document.querySelectorAll('[data-preview-action]').forEach(function (button) {
    button.addEventListener('click', function (event) { event.preventDefault(); announce(<?php echo json_encode(__('The “'), JSON_UNESCAPED_UNICODE); ?> + button.getAttribute('data-preview-action') + <?php echo json_encode(__('” feature will be available in a future version.'), JSON_UNESCAPED_UNICODE); ?>); });
  });
  var shareButton = document.getElementById('share-page');
  if (shareButton) shareButton.addEventListener('click', function () {
    var shareData = { title: document.title, text: <?php echo json_encode(__('View this page in the library catalog'), JSON_UNESCAPED_UNICODE); ?>, url: window.location.href };
    if (navigator.share) navigator.share(shareData).catch(function () {});
    else if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(window.location.href).then(function () { announce(<?php echo json_encode(__('Page link copied.'), JSON_UNESCAPED_UNICODE); ?>); }).catch(function () { announce(<?php echo json_encode(__('Automatic copying is unavailable.'), JSON_UNESCAPED_UNICODE); ?>); });
    else announce(<?php echo json_encode(__('Page link: '), JSON_UNESCAPED_UNICODE); ?> + window.location.href);
  });
  var printButton = document.getElementById('print-page');
  if (printButton) printButton.addEventListener('click', function () { window.print(); });

  var historyKey = 'atria-recent-searches';
  var historyContainer = document.getElementById('recent-searches');
  var recent = [];
  try { var savedHistory = JSON.parse(localStorage.getItem(historyKey) || '[]'); if (Array.isArray(savedHistory)) recent = savedHistory.filter(function (item) { return item && typeof item.label === 'string' && typeof item.url === 'string'; }).slice(0, 8); } catch (e) { recent = []; }
  function renderHistory() {
    historyContainer.innerHTML = '';
    if (!recent.length) {
      var empty = document.createElement('p'); empty.className = 'history-empty'; empty.textContent = <?php echo json_encode(__('Your searches will appear here.'), JSON_UNESCAPED_UNICODE); ?>; historyContainer.appendChild(empty); return;
    }
    recent.forEach(function (item) {
      var link = document.createElement('a'); link.className = 'recent-search'; link.href = item.url; link.title = item.label;
      link.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 4 4"></path></svg>';
      var label = document.createElement('span'); label.textContent = item.label; link.appendChild(label); historyContainer.appendChild(link);
    });
  }
  document.querySelectorAll('form[data-recent-search]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var data = new FormData(form); var label = data.get('keywords') || data.get('title') || data.get('isbn') || '';
      if (!label) label = 'Advanced search';
      var params = new URLSearchParams(data); var url = 'index.php?' + params.toString();
      recent = recent.filter(function (item) { return item.url !== url; });
      recent.unshift({ label: String(label).slice(0, 70), url: url });
      recent = recent.slice(0, 8);
      try { localStorage.setItem(historyKey, JSON.stringify(recent)); } catch (e) {}
    });
  });
  var clearHistory = document.getElementById('clear-history');
  if (clearHistory) clearHistory.addEventListener('click', function () { recent = []; try { localStorage.removeItem(historyKey); } catch (e) {} renderHistory(); announce(<?php echo json_encode(__('Search history cleared.'), JSON_UNESCAPED_UNICODE); ?>); });
  renderHistory();

  document.querySelectorAll('[data-fill-search]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.querySelector('.atria-search-form input[name="keywords"]');
      if (input) { input.value = button.getAttribute('data-fill-search'); input.focus(); }
    });
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') { closeAdvanced(); closeMobileSidebar(); }
  });

  document.querySelectorAll('.toast').forEach(function (toast) {
    var close = document.createElement('button'); close.type = 'button'; close.className = 'toast-close'; close.setAttribute('aria-label', <?php echo json_encode(__('Close message'), JSON_UNESCAPED_UNICODE); ?>); close.textContent = '×';
    toast.appendChild(close); close.addEventListener('click', function () { toast.remove(); });
    window.setTimeout(function () { if (toast.isConnected) toast.classList.add('toast-hiding'); window.setTimeout(function () { if (toast.isConnected) toast.remove(); }, 300); }, 8000);
  });
}());
</script>
</body>
</html>

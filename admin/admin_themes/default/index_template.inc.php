<!doctype html>
<?php
$document_locale = isset($sysconf['default_lang']) ? $sysconf['default_lang'] : 'en_US';
$document_language = strtolower(substr($document_locale, 0, 2));
$document_direction = in_array($document_language, array('ar', 'fa', 'he', 'ur'), true) ? 'rtl' : 'ltr';
$initial_module_url = isset($current_module) && $current_module && !empty($can_read)
    ? MODULES_WEB_ROOT_DIR.$current_module.'/index.php' : '';
?>
<html lang="<?php echo htmlspecialchars(str_replace('_', '-', $document_locale), ENT_QUOTES, 'UTF-8'); ?>" dir="<?php echo $document_direction; ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
<link rel="icon" href="../assets/saha-logo.png" type="image/png">
<link rel="stylesheet" href="<?php echo ADMIN_WEB_ROOT_DIR; ?>admin_themes/default/style.css">
<script src="../js/jquery.js"></script>
<script>
window.UCS_ADMIN = {
  jsRoot: '../js/',
  loadingText: <?php echo json_encode(__('Loading module…'), JSON_UNESCAPED_UNICODE); ?>,
  errorText: <?php echo json_encode(__('Unable to load this page. Please try again.'), JSON_UNESCAPED_UNICODE); ?>
};
</script>
<script src="<?php echo ADMIN_WEB_ROOT_DIR; ?>admin_themes/default/admin.js" defer></script>
</head>
<body class="atria-app">
<a class="skip-link" href="#mainContent"><?php echo __('Skip to main content'); ?></a>
<div class="atria-layout" id="atria-layout">
  <div class="sidebar-scrim" id="sidebar-scrim"></div>
  <aside class="atria-sidebar" id="atria-sidebar" aria-label="<?php echo htmlspecialchars(__('Administration navigation'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="admin-brand-mark">
      <img src="../assets/saha-logo.png" alt="">
      <span><strong><?php echo htmlspecialchars($sysconf['server']['name'], ENT_QUOTES, 'UTF-8'); ?></strong><small><?php echo __('Administration console'); ?></small></span>
    </div>
    <div class="admin-nav" id="mainMenu"><?php echo $main_menu; ?></div>
    <div class="admin-nav" id="sidepan"><?php echo $sub_menu; ?></div>
    <div class="admin-sidebar-footer">
      <?php echo __('Signed in as'); ?> <strong><?php echo htmlspecialchars($_SESSION['realname'], ENT_QUOTES, 'UTF-8'); ?></strong>
    </div>
  </aside>

  <div class="atria-main">
    <header class="atria-topbar">
      <div class="topbar-leading">
        <button class="mobile-menu-toggle" id="mobile-menu-toggle" type="button" aria-label="<?php echo htmlspecialchars(__('Open menu'), ENT_QUOTES, 'UTF-8'); ?>" aria-controls="atria-sidebar" aria-expanded="false">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <div class="admin-topbar-title">
          <?php echo htmlspecialchars($sysconf['server']['name'], ENT_QUOTES, 'UTF-8'); ?>
          <small><?php echo __('Union Catalog Server administration'); ?></small>
        </div>
      </div>
      <div class="topbar-actions">
        <a class="toolbar-button" href="../index.php" target="_blank" rel="noopener"><?php echo __('View catalog'); ?></a>
        <a class="toolbar-button" href="logout.php"><?php echo __('Logout'); ?></a>
        <button class="toolbar-icon-button theme-toggle" type="button" aria-label="<?php echo htmlspecialchars(__('Toggle light/dark mode'), ENT_QUOTES, 'UTF-8'); ?>">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg>
        </button>
      </div>
    </header>

    <main class="atria-content admin-content-wrap" id="admin-content">
      <div class="loader" role="status" aria-live="polite"><?php echo $info; ?></div>
      <section id="mainContent" data-initial-url="<?php echo htmlspecialchars($initial_module_url, ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo $main_content; ?>
      </section>
      <footer id="footer" class="atria-footer"><?php echo $sysconf['page_footer']; ?></footer>
    </main>
  </div>
</div>

<iframe name="blindSubmit" id="blindSubmit" title="Form submission target"></iframe>
<script>
(function () {
  var layout = document.getElementById('atria-layout');
  var mobileButton = document.getElementById('mobile-menu-toggle');
  var scrim = document.getElementById('sidebar-scrim');
  var themeToggle = document.querySelector('.theme-toggle');
  var root = document.documentElement;
  try {
    var savedTheme = localStorage.getItem('atria-theme');
    if (savedTheme === 'light' || savedTheme === 'dark') root.setAttribute('data-theme', savedTheme);
  } catch (ignore) {}
  if (themeToggle) themeToggle.addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('atria-theme', next); } catch (ignore) {}
  });
  function closeMenu() {
    layout.classList.remove('mobile-sidebar-open');
    if (mobileButton) mobileButton.setAttribute('aria-expanded', 'false');
  }
  if (mobileButton) mobileButton.addEventListener('click', function () {
    var open = !layout.classList.contains('mobile-sidebar-open');
    layout.classList.toggle('mobile-sidebar-open', open);
    mobileButton.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  if (scrim) scrim.addEventListener('click', closeMenu);
}());
</script>
</body>
</html>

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
      <img src="assets/saha-logo.png" alt="" width="42" height="42">
      <span><strong><?php echo $sysconf['server']['name']; ?></strong><small><?php echo $sysconf['server']['subname']; ?></small></span>
    </a>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="index.php"><?php echo __('Home'); ?></a>
      <a href="index.php?p=libinfo"><?php echo __('Library Information'); ?></a>
      <a href="index.php?p=help"><?php echo __('Help on Search'); ?></a>
    </nav>
    <button class="theme-toggle" type="button" aria-label="Toggle color theme" title="Toggle color theme">◐</button>
  </div>
</header>
<main id="main-content" class="page-shell">
  <section class="intro">
    <div><span class="eyebrow">SAHA · UNION CATALOG</span><h1><?php echo $sysconf['server']['subname']; ?></h1><p><?php echo __('Discover resources across connected libraries.'); ?></p></div>
    <form class="search-form" name="simpleSearch" action="index.php" method="get">
      <label class="sr-only" for="quick-search"><?php echo __('Search'); ?></label>
      <input id="quick-search" type="search" name="keywords" placeholder="<?php echo __('Search the catalog'); ?>" value="<?php echo isset($_GET['keywords']) ? htmlspecialchars($_GET['keywords'], ENT_QUOTES, 'UTF-8') : ''; ?>">
      <select name="node" aria-label="<?php echo __('Library location'); ?>"><option value=""><?php echo __('All libraries'); ?></option><?php echo $location_list; ?></select>
      <button type="submit" name="search" value="Search"><?php echo __('Search'); ?></button>
    </form>
  </section>
  <div class="toast-region" id="toast-region" aria-live="polite" aria-atomic="false">
    <?php if (!empty($header_info)) { ?><section class="toast toast-alert" role="alert"><div class="toast-message"><?php echo $header_info; ?></div></section><?php } ?>
    <?php if (!empty($info)) { ?><section class="toast toast-info" role="status"><div class="toast-message"><?php echo $info; ?></div></section><?php } ?>
  </div>
  <details class="advanced-search">
    <summary><?php echo __('Advanced search'); ?></summary>
    <form action="index.php" method="get" class="advanced-grid">
      <label><?php echo __('Title'); ?><input type="text" name="title"></label>
      <label><?php echo __('Author(s)'); ?><?php echo $advsearch_author; ?></label>
      <label><?php echo __('Subject(s)'); ?><?php echo $advsearch_topic; ?></label>
      <label><?php echo __('ISBN/ISSN'); ?><input type="text" name="isbn"></label>
      <label><?php echo __('GMD'); ?><select name="gmd"><?php echo $gmd_list; ?></select></label>
      <label><?php echo __('Location'); ?><select name="node"><?php echo $location_list; ?></select></label>
      <button type="submit" name="search" value="Search"><?php echo __('Search'); ?></button>
    </form>
  </details>
  <section class="results" aria-label="<?php echo __('Catalog results'); ?>">
    <?php echo $main_content; ?>
  </section>
</main>
<footer class="site-footer">
  <div class="footer-inner"><span><?php echo $sysconf['page_footer']; ?></span>
    <form name="langSelect" action="index.php" method="get"><label for="select-lang"><?php echo __('Language'); ?></label><select id="select-lang" name="select_lang" onchange="this.form.submit()"><?php echo $language_select; ?></select></form>
  </div>
</footer>
<script>
(function () {
  var key = 'saha-theme';
  var saved = null;
  try { saved = localStorage.getItem(key); } catch (e) {}
  if (saved === 'light' || saved === 'dark') document.documentElement.setAttribute('data-theme', saved);
  var button = document.querySelector('.theme-toggle');
  if (button) button.addEventListener('click', function () {
    var current = document.documentElement.getAttribute('data-theme');
    var next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    try { localStorage.setItem(key, next); } catch (e) {}
  });

  // Compact, dismissible notifications that do not consume page layout space.
  document.querySelectorAll('.toast').forEach(function (toast) {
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
      toast.addEventListener('transitionend', function () {
        toast.remove();
      }, { once: true });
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
      if (remaining <= 0) dismiss();
      else startTimer();
    });
    toast.addEventListener('focusin', pauseTimer);
    toast.addEventListener('focusout', function (event) {
      if (!toast.contains(event.relatedTarget)) {
        if (remaining <= 0) dismiss();
        else startTimer();
      }
    });
    startTimer();
  });
}());
</script>
</body>
</html>

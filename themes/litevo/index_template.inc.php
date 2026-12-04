<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $page_title; ?></title>
  <meta name="description" content="Union Catalog">
  <link rel="icon" href="webicon.ico" type="image/x-icon">
  <?php echo $metadata; ?>
  <link rel="stylesheet" href="<?php echo $sysconf['template']['theme_folder']; ?>/style.css">
  <script>
    (function () {
      var saved = null;
      try { saved = localStorage.getItem('litevo-theme'); } catch (e) {}
      var mode = saved === 'light' || saved === 'dark' ? saved : 'system';
      var dark = mode === 'dark' || (mode === 'system' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
      document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    }());
  </script>
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="index.php">
        <span class="brand-mark" aria-hidden="true">L</span>
        <span><strong><?php echo $sysconf['server']['name']; ?></strong><small><?php echo $sysconf['server']['subname']; ?></small></span>
      </a>
      <nav class="main-nav" aria-label="Main navigation">
        <a href="index.php"><?php echo __('Home'); ?></a>
        <a href="index.php?p=libinfo"><?php echo __('Union Catalog Information'); ?></a>
        <a href="index.php?p=help"><?php echo __('Help'); ?></a>
        <a href="http://senayan.diknas.go.id">SLiMS</a>
      </nav>
      <button class="theme-toggle" type="button" id="theme-toggle" aria-label="Change color theme" title="Change color theme">
        <svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.1A8.5 8.5 0 0 1 8.9 3.8 8.5 8.5 0 1 0 20.2 15.1Z"/></svg>
      </button>
    </div>
  </header>

  <main class="container page-layout">
    <aside class="sidebar">
      <section class="panel language-panel">
        <h2><?php echo __('Select Language'); ?></h2>
        <form name="langSelect" action="index.php" method="get">
          <select name="select_lang" aria-label="<?php echo __('Select Language'); ?>" onchange="this.form.submit()">
            <?php echo $language_select; ?>
          </select>
        </form>
      </section>
      <section class="panel advanced-panel">
        <div class="section-heading"><span class="eyebrow">DISCOVER</span><h2><?php echo __('Advanced Search'); ?></h2></div>
        <form name="advSearchForm" id="advSearchForm" action="index.php" method="get" class="form-stack">
          <label><?php echo __('Title'); ?><input type="text" name="title"></label>
          <label><?php echo __('Author(s)'); ?><?php echo $advsearch_author; ?></label>
          <label><?php echo __('Subject(s)'); ?><?php echo $advsearch_topic; ?></label>
          <label><?php echo __('ISBN/ISSN'); ?><input type="text" name="isbn"></label>
          <label><?php echo __('GMD'); ?><select name="gmd"><?php echo $gmd_list; ?></select></label>
          <label><?php echo __('Location'); ?><select name="node"><?php echo $location_list; ?></select></label>
          <button class="button button-primary" type="submit" name="search" value="Search"><?php echo __('Search'); ?></button>
        </form>
      </section>
      <section class="panel license-panel">
        <h2>About</h2>
        <p>Union Catalog Server</p>
        <a href="https://www.gnu.org/licenses/gpl-3.0.html" target="_blank" rel="noopener">GNU GPL License</a>
      </section>
    </aside>

    <section class="content-column">
      <?php echo $header_info; ?>
      <?php if (!empty($info)) { ?><div class="notice" id="info-box"><?php echo $info; ?></div><?php } ?>
      <section class="search-hero">
        <div class="eyebrow">ONE PLACE. MANY LIBRARIES.</div>
        <h1><?php echo __('Quick Search'); ?></h1>
        <p>Search books and resources across the connected catalog.</p>
        <form name="simpleSearch" action="index.php" method="get" class="quick-search">
          <input type="hidden" name="search" value="Search">
          <label class="visually-hidden" for="litevo-keywords"><?php echo __('Search'); ?></label>
          <input id="litevo-keywords" type="search" name="keywords" placeholder="Title, author, subject or keyword…">
          <button class="button button-primary" type="submit"><?php echo __('Search'); ?></button>
        </form>
      </section>
      <div class="main-content" id="main-content"><?php echo $main_content; ?></div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner"><span><?php echo $sysconf['page_footer']; ?></span><span><?php echo $sysconf['server']['subname']; ?></span></div>
  </footer>
  <script src="<?php echo $sysconf['template']['theme_folder']; ?>/theme.js" defer></script>
</body>
</html>

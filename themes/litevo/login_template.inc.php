<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $page_title; ?></title><?php echo $metadata; ?>
  <link rel="stylesheet" href="<?php echo $sysconf['template']['theme_folder']; ?>/style.css">
  <script>(function(){var m=null;try{m=localStorage.getItem('litevo-theme')}catch(e){}var d=m==='dark'||(m!=='light'&&matchMedia('(prefers-color-scheme: dark)').matches);document.documentElement.dataset.theme=d?'dark':'light'}());</script>
</head>
<body class="login-page">
  <header class="site-header"><div class="container header-inner">
    <a class="brand" href="index.php"><span class="brand-mark">L</span><span><strong><?php echo $sysconf['server']['name']; ?></strong><small><?php echo $sysconf['server']['subname']; ?></small></span></a>
    <button class="theme-toggle" type="button" id="theme-toggle" aria-label="Change color theme"><svg class="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg><svg class="icon-moon" viewBox="0 0 24 24"><path d="M20.2 15.1A8.5 8.5 0 0 1 8.9 3.8 8.5 8.5 0 1 0 20.2 15.1Z"/></svg></button>
  </div></header>
  <main class="container login-container"><div class="main-content login-card"><?php echo $main_content; ?></div></main>
  <script src="<?php echo $sysconf['template']['theme_folder']; ?>/theme.js" defer></script>
</body></html>

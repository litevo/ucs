<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $page_title; ?></title><?php echo $metadata; ?>
<link rel="icon" href="assets/saha-logo.png" type="image/png">
<link rel="stylesheet" href="<?php echo THEMES_WEB_ROOT_DIR; ?>litevo-rtl/style.css">
</head>
<body class="login-page">
<header class="site-header"><div class="header-inner"><a class="brand" href="index.php"><img src="assets/saha-logo.png" alt="" width="42" height="42"><span><strong><?php echo $sysconf['server']['name']; ?></strong><small><?php echo $sysconf['server']['subname']; ?></small></span></a><button class="theme-toggle" type="button" aria-label="<?php echo htmlspecialchars(__('Toggle color theme'), ENT_QUOTES, 'UTF-8'); ?>">◐</button></div></header>
<main class="login-shell"><div class="login-card"><span class="eyebrow">SAHA</span><h1><?php echo __('Administrator Login'); ?></h1><?php echo $main_content; ?></div></main>
<script>
(function(){var k='saha-theme',v=null;try{v=localStorage.getItem(k)}catch(e){}if(v==='light'||v==='dark')document.documentElement.setAttribute('data-theme',v);var b=document.querySelector('.theme-toggle');if(b)b.addEventListener('click',function(){var n=document.documentElement.getAttribute('data-theme')==='dark'?'light':'dark';document.documentElement.setAttribute('data-theme',n);try{localStorage.setItem(k,n)}catch(e){}})}());
</script>
</body></html>

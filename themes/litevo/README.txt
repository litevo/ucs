Litevo theme for UCS 2.0
========================

Contents
- index_template.inc.php  Main public catalog template
- login_template.inc.php Public login template
- detail_template.php    Record detail layout
- custom_frontpage_record.inc.php  UCS front-page record field settings
- tinfo.inc.php          Declares the PHP template type
- style.css              Responsive theme styles and light/dark palettes
- theme.js               Dependency-free theme preference switcher

Install
1. Copy the complete "litevo" directory into the UCS installation's "themes" directory.
2. In ucsysconfig.inc.php, set:

   $sysconf['themes'] = 'litevo';

   The existing configuration later assigns this value to
   $sysconf['template']['theme']; keep that mechanism intact.
3. Clear the browser cache and reload the public catalog.

Theme modes
- First visit: follows the operating system preference.
- Theme button: cycles System -> Light -> Dark -> System.
- Explicit choice is stored in localStorage for this browser.
- When System is active, changes to the OS color preference are followed.

No Bootstrap, jQuery, icon font, web font, or other third-party dependency is used
by this theme. Existing UCS-generated content and forms are retained.

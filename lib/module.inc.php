<?php
/**
 * module class
 * Application modules related class
 *
 * Copyright (C) 2010 Arie Nugraha (dicarve@yahoo.com)
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 */

// be sure that this file not accessed directly
if (!defined('INDEX_AUTH')) {
    die("can not access this file directly");
} elseif (INDEX_AUTH != 1) {
    die("can not access this file directly");
}

class module extends simbio
{
    private $modules_dir = 'modules';
    private $module_table = 'mst_module';
    public $module_list = array();
    public $appended_first = '<li><a class="menu home" href="index.php"><span>Home</span></a></li><li><a class="menu opac" href="../index.php" title="View OPAC in New Window" target="_blank"><span>OPAC</span></a></li>';
    public $appended_last = '<li><a class="menu logout" href="logout.php"><span>LOGOUT</span></a></li>';


    /**
     * Method to set modules directory
     *
     * @param   string  $str_modules_dir
     * @return  void
     */
    public function setModulesDir($str_modules_dir)
    {
        $this->modules_dir = $str_modules_dir;
    }


    /**
     * Method to generate a list of module menu
     *
     * @param   object  $obj_db
     * @return  string
     */
    public function generateModuleMenu($obj_db)
    {
        // get module data from database
        $_mods_q = $obj_db->query('SELECT * FROM '.$this->module_table);
        while ($_mods_d = $_mods_q->fetch_assoc()) {
            $this->module_list[] = array('name' => $_mods_d['module_name'], 'path' => $_mods_d['module_path'], 'desc' => $_mods_d['module_desc']);
        }

        // create the HTML Hyperlinks. Keep Home anchored to the admin
        // entry point because AJAX navigation may put a module URL in
        // the address bar; a relative index.php would then resolve inside
        // /admin/modules/<module>/ and bypass the main admin template.
        $_home_menu = str_replace(
            'href="index.php"',
            'href="'.htmlspecialchars(ADMIN_WEB_ROOT_DIR.'index.php', ENT_QUOTES, 'UTF-8').'"',
            $this->appended_first
        );
        $_menu = '<ul id="menuList">';
        $_menu .= $_home_menu;
        // sort modules
        if ($this->module_list) {
            foreach ($this->module_list as $_module) {
                $_formated_module_name = ucwords(str_replace('_', ' ', $_module['name']));
                $_mod_dir = $_module['path'];
                $_module_key = trim(str_replace(chr(92), '/', $_mod_dir), '/');
                // Module names stored in the database do not always match
                // the gettext keys used by the submenu labels.
                global $sysconf;
                $_module_label = __($_formated_module_name);
                if ($_module_key === 'bibliography') {
                    $_module_label = __('Bibliographic');
                } elseif ($_module_key === 'master_file') {
                    if (isset($sysconf['default_lang']) && $sysconf['default_lang'] === 'fa_IR') {
                        $_module_label = 'اطلاعات پایه';
                    } elseif (isset($sysconf['default_lang']) && $sysconf['default_lang'] === 'ar_AR') {
                        $_module_label = 'الملفات الرئيسية';
                    } else {
                        $_module_label = __('Master File');
                    }
                }
                if (isset($_SESSION['priv'][$_module['path']]['r']) && $_SESSION['priv'][$_module['path']]['r'] && file_exists($this->modules_dir.$_mod_dir)) {
                    $_is_current = isset($_GET['mod']) && $_GET['mod'] == $_module['path'];
                    $_menu .= '<li class="module-menu-item">'
                        .'<a class="menu '.$_module['name'].($_is_current ? ' menuCurrent' : '').'" title="'.htmlspecialchars($_module['desc'], ENT_QUOTES, 'UTF-8').'" href="index.php?mod='.rawurlencode($_mod_dir).'"><span>'.htmlspecialchars($_module_label, ENT_QUOTES, 'UTF-8').'</span></a>';
                    $_submenu = $this->generateSubMenu($_mod_dir);
                    if ($_submenu !== '') {
                        $_menu .= '<ul class="module-submenu"'.($_is_current ? '' : ' hidden').'>'.$_submenu.'</ul>';
                    }
                    $_menu .= '</li>';
                }
            }
        }
        $_menu .= $this->appended_last;
        $_menu .= '</ul>';

        return $_menu;
    }


    /**
     * Method to generate a list of module submenu
     *
     * @param   string  $str_module
     * @return  string
     */
    public function generateSubMenu($str_module = '')
    {
        global $dbs;
        $_submenu = '';
        $_submenu_file = $this->modules_dir.$str_module.DIRECTORY_SEPARATOR.'submenu.php';
        if (file_exists($_submenu_file)) {
            include $_submenu_file;
        } else {
            include 'default/submenu.php';
        }
        // iterate menu array
        foreach ($menu as $_list) {
            if ($_list[0] == 'Header') {
                $_submenu .= '<li class="subMenuHeader" role="presentation">'.htmlspecialchars($_list[1], ENT_QUOTES, 'UTF-8').'</li>';
            } else {
                $_submenu .= '<li><a class="subMenuItem"'
                    .' href="'.htmlspecialchars($_list[1], ENT_QUOTES, 'UTF-8').'"'
                    .' title="'.htmlspecialchars(isset($_list[2]) ? $_list[2] : $_list[0], ENT_QUOTES, 'UTF-8').'"><span>'.htmlspecialchars($_list[0], ENT_QUOTES, 'UTF-8').'</span></a></li>';
            }
        }
        return $_submenu;
    }
}

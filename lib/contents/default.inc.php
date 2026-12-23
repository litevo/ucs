<?php
/**
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com)
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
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

/* Showing list of catalogues and also for searching handling */

// include required class class
require SIMBIO_BASE_DIR.'simbio_UTILS/simbio_tokenizecql.inc.php';
require SIMBIO_BASE_DIR.'simbio_GUI/paging/simbio_paging.inc.php';
require LIB_DIR.'biblio_list_model.inc.php';
// index choice
if ($sysconf['index']['type'] == 'index') {
    require LIB_DIR.'biblio_list_index.inc.php';
} else if ($sysconf['index']['type'] == 'sphinx' && file_exists(LIB_DIR.'sphinx/sphinxapi.php')) {
    require LIB_DIR.'sphinx/sphinxapi.php';
    require LIB_DIR.'biblio_list_sphinx.inc.php';
    $sysconf['opac_result_num'] = (int)$sysconf['opac_result_num'];
} else {
    require LIB_DIR.'biblio_list.inc.php';
}

// create biblio list object
$toast_message = '';
$toast_severity = '';
try {
    $biblio_list = new biblio_list($dbs, $sysconf['opac_result_num']);
} catch (Exception $err) {
    $biblio_list = null;
    $toast_message = __('The catalog search service is temporarily unavailable.');
    $toast_severity = 'critical';
}

if ($biblio_list) {
$biblio_list->disable_item_data = true;

if (isset($sysconf['enable_xml_detail']) && !$sysconf['enable_xml_detail']) {
    $biblio_list->xml_detail = false;
}

// Only execute a catalogue query when the user has supplied search criteria.
$keywords = isset($_GET['keywords']) ? trim(strip_tags(urldecode($_GET['keywords']))) : '';
$title = isset($_GET['title']) ? trim(strip_tags(urldecode($_GET['title']))) : '';
$author = isset($_GET['author']) ? trim(strip_tags(urldecode($_GET['author']))) : '';
$subject = isset($_GET['subject']) ? trim(strip_tags(urldecode($_GET['subject']))) : '';
$isbn = isset($_GET['isbn']) ? trim(strip_tags(urldecode($_GET['isbn']))) : '';
$gmd = isset($_GET['gmd']) ? trim(strip_tags(urldecode($_GET['gmd']))) : '';
$node = isset($_GET['node']) ? trim(strip_tags(urldecode($_GET['node']))) : '';

$is_adv = (bool)($title || $author || $subject || $isbn || $gmd || $node);
// An explicit search submission with an empty phrase means browse all books.
// A plain visit to index.php has no search parameter and keeps the home content.
$has_search = isset($_GET['search']) || (bool)($keywords || $is_adv);
$info = '';

if ($has_search) {
    if ($is_adv) {
        $criteria = '';
        if ($title) { $criteria .= ' title='.$title; }
        if ($author) { $criteria .= ' author='.$author; }
        if ($subject) { $criteria .= ' subject='.$subject; }
        if ($isbn) { $criteria .= ' isbn='.$isbn; }
        if ($gmd) { $criteria .= ' gmd="'.$gmd.'"'; }
        if ($node) { $criteria .= ' location="'.$node.'"'; }
        $biblio_list->setSQLcriteria(trim($criteria));
    } elseif (!preg_match('@[a-z0-9_.]+=[^=]+\\s+@i', $keywords.' ')) {
        $criteria = 'title='.$keywords.' OR author='.$keywords.' OR subject='.$keywords.' OR notes='.$keywords;
        $biblio_list->setSQLcriteria($criteria);
    } else {
        $biblio_list->setSQLcriteria($keywords);
    }

    // Search result context is rendered inline, not as a floating notification.
    $escape_search_value = function ($value) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    };
    $info .= '<div style="clear: both;">'.__('Found  <strong>{biblio_list->num_rows}</strong> from your keywords').': <strong><cite>'.$escape_search_value($keywords).'</cite></strong></div>';
    if ($is_adv) {
        if ($title) { $info .= 'Title : <strong><cite>'.$escape_search_value($title).'</cite></strong>, '; }
        if ($author) { $info .= 'Author : <strong><cite>'.$escape_search_value($author).'</cite></strong>, '; }
        if ($subject) { $info .= 'Subject : <strong><cite>'.$escape_search_value($subject).'</cite></strong>, '; }
        if ($isbn) { $info .= 'ISBN/ISSN : <strong><cite>'.$escape_search_value($isbn).'</cite></strong>, '; }
        if ($gmd) { $info .= 'GMD : <strong><cite>'.$escape_search_value($gmd).'</cite></strong>, '; }
        if ($node) { $info .= 'Location : <strong><cite>'.$escape_search_value($node).'</cite></strong>, '; }
        if (substr($info, -2) === ', ') {
            $info = substr($info, 0, -2);
        }
    }
}
// Do not run a catalogue query on the untouched home page.
if ($has_search) {
    // Check if we are on XML resultset mode.
    if (isset($_GET['resultXML']) && $sysconf['enable_xml_result']) {
        $biblio_list->getDocumentList(false);
        if ($biblio_list->num_rows > 0) {
            header('Content-Type: text/xml');
            echo '<?xml version="1.0" encoding="UTF-8" ?>'."\n";
            echo $biblio_list->XMLresult();
        }
        exit();
    } else {
        $result_output = $biblio_list->getDocumentList();
        if (!empty($biblio_list->query_error)) {
            $toast_message = __('The catalog search could not be completed. Please try again later.');
            $toast_severity = 'error';
            echo '<div class="alert alert-danger" role="alert">'.__('The catalog search could not be completed.').'</div>';
        } elseif ($biblio_list->num_rows > 0) {
            echo $result_output;
        } else {
            echo '<div class="alert alert-info" role="status">'.__('No results found. Please try a different search.').'</div>';
        }
        $info = str_replace('{biblio_list->num_rows}', $biblio_list->num_rows, $info);
    }

// count total pages
$total_pages = ceil($biblio_list->num_rows/$sysconf['opac_result_num']);

// page number info
if (isset($_GET['page']) AND $_GET['page'] > 1) {
    $page = intval($_GET['page']);
    $msg = str_replace('{page}', $page, __('You currently on page <strong>{page}</strong> of <strong>{total_pages}</strong> page(s)')); //mfc
    $msg = str_replace('{total_pages}', $total_pages, $msg);
    $info .= '<div style="clear: both;">'.$msg.'</div>';
} else {
    $page = 1;
}
// query time
$info .= '<div>'.__('Query took').' <b>'.$biblio_list->query_time.'</b> '.__('second(s) to complete').'</div>'; //mfc
if (isset($biblio_list) && isset($sysconf['enable_xml_result']) && $sysconf['enable_xml_result']) {
    $info .= '<div><a href="index.php?resultXML=true&'.$_SERVER['QUERY_STRING'].'" class="xmlResultLink btn btn-success" target="_blank" title="'.htmlspecialchars(__('View Result in XML Format'), ENT_QUOTES, 'UTF-8').'" style="clear: both;">'.htmlspecialchars(__('XML Result'), ENT_QUOTES, 'UTF-8').'</a></div>';
}
}
}

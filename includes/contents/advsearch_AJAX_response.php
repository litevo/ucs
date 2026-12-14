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

require_once __DIR__ . '/../../ucsysconfig.inc.php';

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_POST['inputSearchVal'], $_POST['type'])) {
    echo json_encode(array());
    exit();
}

$searchVal = trim((string)$_POST['inputSearchVal']);
$type = (string)$_POST['type'];

if (strlen($searchVal) < 2 || !in_array($type, array('author', 'topic'), true)) {
    echo json_encode(array());
    exit();
}

$searchVal = $dbs->escape_string($searchVal);
if ($type === 'author') {
    $data_q = $dbs->query("SELECT author_name FROM mst_author WHERE author_name LIKE '%$searchVal%' LIMIT 5");
} else {
    $data_q = $dbs->query("SELECT topic FROM mst_topic WHERE topic LIKE '%$searchVal%' LIMIT 5");
}

$json_array = array();
if ($data_q) {
    while ($data_d = $data_q->fetch_row()) {
        $json_array[] = $data_d[0];
    }
}

echo json_encode($json_array);
exit();
?>

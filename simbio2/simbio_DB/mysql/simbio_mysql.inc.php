<?php
/**
 * MySQL connection adapter retained for legacy callers.
 * Uses mysqli; the removed ext/mysql API is not available on PHP 7+.
 */

if (!defined('INDEX_AUTH') || INDEX_AUTH != 1) {
    die('can not access this file directly');
}

require_once __DIR__ . '/simbio_mysql_result.inc.php';

class simbio_mysql extends simbio
{
    private $res_conn;
    public $affected_rows = 0;
    public $insert_id = 0;
    public $errno = 0;

    public function __construct($str_host, $str_username, $str_passwd, $str_dbname, $int_port = 3306, $str_socket = '')
    {
        if (!extension_loaded('mysqli')) {
            $this->error = 'The mysqli PHP extension is required.';
            parent::showError(true);
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        $host = $str_socket !== '' ? $str_host : $str_host;
        $port = $str_socket !== '' ? (int) $int_port : (int) $int_port;
        $socket = $str_socket !== '' ? $str_socket : null;
        $this->res_conn = mysqli_init();

        if (!$this->res_conn || !$this->res_conn->real_connect(
            $host,
            $str_username,
            $str_passwd,
            $str_dbname,
            $port,
            $socket
        )) {
            $this->error = 'Error Connecting to Database: ' .
                ($this->res_conn ? $this->res_conn->connect_error : 'Unable to initialize mysqli');
            parent::showError(true);
        }

        if (!$this->res_conn->set_charset('utf8mb4')) {
            $this->error = 'Unable to set database character set: ' . $this->res_conn->error;
            parent::showError(true);
        }
    }

    public function query($str_query = '')
    {
        if (trim($str_query) === '') {
            $this->error = 'Error on simbio_mysql::query() method: query empty';
            parent::showError(true);
        }

        $result = new simbio_mysql_result($str_query, $this->res_conn);
        $this->affected_rows = $result->affected_rows;
        $this->errno = $result->errno;
        $this->error = $result->error;
        $this->insert_id = $result->insert_id;

        return $this->error ? false : $result;
    }

    public function escape_string($str_data)
    {
        return $this->res_conn->real_escape_string((string) $str_data);
    }

    public function close()
    {
        if ($this->res_conn instanceof mysqli) {
            $this->res_conn->close();
        }
    }
}

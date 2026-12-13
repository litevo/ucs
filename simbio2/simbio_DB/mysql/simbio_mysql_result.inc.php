<?php
/**
 * MySQL result adapter using the supported mysqli extension.
 */

if (!defined('INDEX_AUTH') || INDEX_AUTH != 1) {
    die('can not access this file directly');
}

class simbio_mysql_result extends simbio
{
    private $res_result = false;
    private $sql_string = '';

    public $num_rows = 0;
    public $field_count = 0;
    public $affected_rows = 0;
    public $insert_id = 0;
    public $errno = 0;

    public function __construct($str_query, $res_conn)
    {
        $this->sql_string = trim($str_query);
        $this->sendQuery($res_conn);
    }

    private function sendQuery($res_conn)
    {
        if (!$res_conn instanceof mysqli) {
            $this->error = 'Invalid MySQLi connection.';
            return;
        }

        $this->res_result = $res_conn->query($this->sql_string);
        if ($this->res_result === false) {
            $this->error = 'Query (' . $this->sql_string .
                ") failed to execute. Please check your query again.\n" . $res_conn->error;
            $this->errno = $res_conn->errno;
            return;
        }

        $this->insert_id = $res_conn->insert_id;
        $this->affected_rows = $res_conn->affected_rows;

        if ($this->res_result instanceof mysqli_result) {
            $this->num_rows = $this->res_result->num_rows;
            $this->field_count = $this->res_result->field_count;
        }
    }

    public function fetch_assoc()
    {
        return $this->res_result instanceof mysqli_result
            ? $this->res_result->fetch_assoc()
            : null;
    }

    public function fetch_row()
    {
        return $this->res_result instanceof mysqli_result
            ? $this->res_result->fetch_row()
            : null;
    }

    public function fetch_fields()
    {
        return $this->res_result instanceof mysqli_result
            ? $this->res_result->fetch_fields()
            : array();
    }

    public function free_result()
    {
        if ($this->res_result instanceof mysqli_result) {
            $this->res_result->free();
            $this->res_result = false;
        }
    }
}

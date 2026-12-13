<?php
/**
 * Byte-oriented readers for GNU gettext MO catalogs.
 * Updated for modern PHP; retains the original public API.
 */
class StreamReader
{
    public function read($bytes) { return false; }
    public function seekto($position) { return false; }
    public function currentpos() { return false; }
    public function length() { return false; }
}

class StringReader extends StreamReader
{
    protected $_pos = 0;
    protected $_str = '';
    public $error = 0;

    public function __construct($str = '')
    {
        $this->_str = (string) $str;
        $this->_pos = 0;
    }

    public function StringReader($str = '') { $this->__construct($str); }

    public function read($bytes)
    {
        $bytes = max(0, (int) $bytes);
        $data = substr($this->_str, $this->_pos, $bytes);
        $this->_pos += strlen($data);
        return $data;
    }

    public function seekto($pos)
    {
        $this->_pos = max(0, min((int) $pos, strlen($this->_str)));
        return $this->_pos;
    }

    public function currentpos() { return $this->_pos; }
    public function length() { return strlen($this->_str); }
}

class FileReader extends StreamReader
{
    protected $_pos = 0;
    protected $_fd = false;
    protected $_length = 0;
    public $error = 0;

    public function __construct($filename)
    {
        if (!is_file($filename) || !is_readable($filename)) {
            $this->error = is_file($filename) ? 3 : 2;
            return;
        }
        $length = filesize($filename);
        $handle = fopen($filename, 'rb');
        if ($handle === false || $length === false) {
            $this->error = 3;
            return;
        }
        $this->_fd = $handle;
        $this->_length = (int) $length;
    }

    public function FileReader($filename) { $this->__construct($filename); }

    public function read($bytes)
    {
        if (!is_resource($this->_fd) || $bytes <= 0) return '';
        $bytes = min((int) $bytes, max(0, $this->_length - $this->_pos));
        if ($bytes === 0 || fseek($this->_fd, $this->_pos) !== 0) return '';

        $data = '';
        while (strlen($data) < $bytes && !feof($this->_fd)) {
            $chunk = fread($this->_fd, $bytes - strlen($data));
            if ($chunk === false || $chunk === '') break;
            $data .= $chunk;
        }
        $this->_pos += strlen($data);
        return $data;
    }

    public function seekto($pos)
    {
        if (!is_resource($this->_fd)) return false;
        $pos = max(0, min((int) $pos, $this->_length));
        if (fseek($this->_fd, $pos) !== 0) return false;
        $this->_pos = $pos;
        return $this->_pos;
    }

    public function currentpos() { return $this->_pos; }
    public function length() { return $this->_length; }

    public function close()
    {
        if (is_resource($this->_fd)) fclose($this->_fd);
        $this->_fd = false;
    }

    public function __destruct() { $this->close(); }
}

class CachedFileReader extends StringReader
{
    public function __construct($filename)
    {
        if (!is_file($filename) || !is_readable($filename)) {
            $this->error = is_file($filename) ? 3 : 2;
            parent::__construct('');
            return;
        }
        $contents = file_get_contents($filename);
        if ($contents === false) {
            $this->error = 3;
            $contents = '';
        }
        parent::__construct($contents);
    }

    public function CachedFileReader($filename) { $this->__construct($filename); }
}

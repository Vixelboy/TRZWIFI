<?php
/**
 * RouterOS API PHP Class
 * Standar penghubung PHP ke router MikroTik RouterOS API
 */
class RouterosAPI {
    public $debug = false;
    public $connected = false;
    public $port = 8728;
    public $timeout = 3;
    public $attempts = 3;
    public $delay = 2;
    private $socket;

    public function connect($ip, $login, $password) {
        for ($ATTEMPT = 1; $ATTEMPT <= $this->attempts; $ATTEMPT++) {
            $this->connected = false;
            $this->socket = @fsockopen($ip, $this->port, $this->error_no, $this->error_str, $this->timeout);
            if ($this->socket) {
                socket_set_timeout($this->socket, $this->timeout);
                $this->write('/login');
                $RESPONSE = $this->read(false);
                if (isset($RESPONSE[0])) {
                    if ($RESPONSE[0] == '!done') {
                        if (!isset($RESPONSE[1])) {
                            // RouterOS v6.43+
                            $this->write('/login', false);
                            $this->write('=name=' . $login, false);
                            $this->write('=response=' . $password);
                            $RESPONSE = $this->read(false);
                            if (isset($RESPONSE[0]) && $RESPONSE[0] == '!done') {
                                $this->connected = true;
                                break;
                            }
                        } else {
                            // Legacy CHAP login
                            $matches = [];
                            if (preg_match_all('/[^=]+/i', $RESPONSE[1], $matches)) {
                                if ($matches[0][0] == 'ret') {
                                    $this->write('/login', false);
                                    $this->write('=name=' . $login, false);
                                    $this->write('=response=00' . md5(chr(0) . $password . pack('H*', $matches[0][1])));
                                    $RESPONSE = $this->read(false);
                                    if (isset($RESPONSE[0]) && $RESPONSE[0] == '!done') {
                                        $this->connected = true;
                                        break;
                                    }
                                }
                            }
                        }
                    }
                }
                fclose($this->socket);
            }
            sleep($this->delay);
        }
        return $this->connected;
    }

    public function disconnect() {
        if ($this->connected) {
            @fclose($this->socket);
            $this->connected = false;
        }
    }

    public function comm($com, $arr = []) {
        $count = count($arr);
        $this->write($com, !$count);
        $i = 0;
        foreach ($arr as $elem) {
            $i++;
            $this->write($elem, ($i == $count));
        }
        return $this->read();
    }

    private function write($param, $last = true) {
        $length = strlen($param);
        if ($length < 0x80) {
            $this->writeWord(chr($length));
        } elseif ($length < 0x4000) {
            $length |= 0x8000;
            $this->writeWord(chr(($length >> 8) & 0xFF) . chr($length & 0xFF));
        } elseif ($length < 0x200000) {
            $length |= 0xC00000;
            $this->writeWord(chr(($length >> 16) & 0xFF) . chr(($length >> 8) & 0xFF) . chr($length & 0xFF));
        }
        $this->writeWord($param);
        if ($last) {
            $this->writeWord(chr(0));
        }
    }

    private function writeWord($str) {
        return @fwrite($this->socket, $str);
    }

    private function read($parse = true) {
        $RESPONSE = [];
        while (true) {
            $length = ord(fread($this->socket, 1));
            if ($length == 0) break;
            $word = fread($this->socket, $length);
            $RESPONSE[] = $word;
        }
        return $parse ? $this->parseResponse($RESPONSE) : $RESPONSE;
    }

    private function parseResponse($response) {
        $parsed = [];
        $current = [];
        foreach ($response as $x) {
            if ($x == '!re') {
                if (!empty($current)) $parsed[] = $current;
                $current = [];
            } elseif (preg_match('/^=([^=]+)=(.*)$/s', $x, $matches)) {
                $current[$matches[1]] = $matches[2];
            }
        }
        if (!empty($current)) $parsed[] = $current;
        return $parsed;
    }
}

<?php
// Simple lightweight SMTP client in pure PHP without external dependencies

class SimpleSMTP {
    private $host;
    private $port;
    private $username;
    private $password;
    private $encryption;
    private $timeout = 15;
    private $socket = null;
    private $logs = [];

    public function __construct($host, $port, $username, $password, $encryption = 'tls') {
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
        $this->encryption = strtolower($encryption);
    }

    private function log($msg) {
        $this->logs[] = $msg;
    }

    public function getLogs() {
        return $this->logs;
    }

    private function getResponse() {
        $response = "";
        while ($str = fgets($this->socket, 515)) {
            $response .= $str;
            if (substr($str, 3, 1) == " ") {
                break;
            }
        }
        $this->log("SERVER: " . trim($response));
        return $response;
    }

    private function sendCommand($cmd, $expectedCode = 250) {
        $this->log("CLIENT: " . (strpos($cmd, 'AUTH') !== false ? 'AUTH ...' : trim($cmd)));
        fputs($this->socket, $cmd . "\r\n");
        $resp = $this->getResponse();
        $code = (int)substr($resp, 0, 3);
        if ($code !== $expectedCode) {
            throw new Exception("SMTP Error: Expected $expectedCode but got $code ($resp)");
        }
        return $resp;
    }

    public function send($fromEmail, $fromName, $toEmail, $subject, $bodyHtml) {
        $hostPrefix = ($this->encryption === 'ssl') ? 'ssl://' : '';
        $this->socket = @fsockopen($hostPrefix . $this->host, $this->port, $errno, $errstr, $this->timeout);

        if (!$this->socket) {
            throw new Exception("Cannot connect to SMTP server: $errstr ($errno)");
        }

        stream_set_timeout($this->socket, $this->timeout);
        $this->getResponse(); // Welcome greeting

        $this->sendCommand("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'), 250);

        if ($this->encryption === 'tls') {
            $this->sendCommand("STARTTLS", 220);
            $crypto = stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            if (!$crypto) {
                throw new Exception("TLS negotiation failed.");
            }
            $this->sendCommand("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'), 250);
        }

        if (!empty($this->username) && !empty($this->password)) {
            $this->sendCommand("AUTH LOGIN", 334);
            $this->sendCommand(base64_encode($this->username), 334);
            $this->sendCommand(base64_encode($this->password), 235);
        }

        $this->sendCommand("MAIL FROM: <" . $fromEmail . ">", 250);
        $this->sendCommand("RCPT TO: <" . $toEmail . ">", 250);
        $this->sendCommand("DATA", 354);

        $boundary = "----=_NextPart_" . md5(time());
        $headers = [];
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <" . $fromEmail . ">";
        $headers[] = "To: <" . $toEmail . ">";
        $headers[] = "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=";
        $headers[] = "Date: " . date("r");
        $headers[] = "Content-Type: text/html; charset=UTF-8";
        $headers[] = "Content-Transfer-Encoding: 8bit";

        $message = implode("\r\n", $headers) . "\r\n\r\n" . $bodyHtml . "\r\n.";
        $this->sendCommand($message, 250);
        $this->sendCommand("QUIT", 221);

        fclose($this->socket);
        return true;
    }
}

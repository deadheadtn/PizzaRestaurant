<?php
require_once dirname(__DIR__) . '/includes/env.php';

class Db
{
    private static $instance = null;

    private function __construct() {}

    private function __clone() {}

    public static function getInstance()
    {
        if (!isset(self::$instance)) {
            self::$instance = app_pdo();
        }
        return self::$instance;
    }
}

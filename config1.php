<?php
require_once __DIR__ . '/includes/env.php';

class config
{
    public $cnx;

    public function __construct()
    {
        $this->cnx = app_pdo();
    }
}

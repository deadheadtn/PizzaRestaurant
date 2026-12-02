<?php
require_once dirname(__DIR__) . '/includes/env.php';

function connect()
{
    $hostname = app_env('DB_HOST', 'localhost');
    $username = app_env('DB_USER', 'root');
    $password = app_env('DB_PASS', '');
    $dbname = app_env('DB_NAME', 'projet');
    return mysqli_connect($hostname, $username, $password, $dbname);
}

function getRatingByProductId($con, $productId)
{
    $pid = (int) $productId;
    $stmt = mysqli_prepare($con, 'SELECT SUM(vote) AS vote, COUNT(vote) AS count FROM rating WHERE product_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $pid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $resultSet = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($resultSet && (int) $resultSet['count'] > 0) {
        return $resultSet['vote'] / $resultSet['count'];
    }
    return 0;
}

if (isset($_REQUEST['type']) && $_REQUEST['type'] === 'save') {
    $vote = isset($_REQUEST['vote']) ? (float) $_REQUEST['vote'] : 0.0;
    $productId = isset($_REQUEST['productId']) ? (int) $_REQUEST['productId'] : 0;

    $con = connect();
    $stmt = mysqli_prepare($con, 'INSERT INTO rating (product_id, vote) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'id', $productId, $vote);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo 1;
    exit;
}

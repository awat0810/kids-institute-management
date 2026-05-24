<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: admin_list.php");
    exit;
}

$id = (int)$_GET['id'];

$conn->query("DELETE FROM admin WHERE admin_id = $id");

header("Location: admin_list.php");
exit;

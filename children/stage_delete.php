<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM `stage` WHERE stage_id = '$id'");
}

echo "<script>window.location.href='stage_list.php';</script>";
exit();
?>

<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM general WHERE general_id = '$id'";
    $conn->query($sql);
}

  echo "<script>window.location.href='general_list.php';</script>";
exit();
?>

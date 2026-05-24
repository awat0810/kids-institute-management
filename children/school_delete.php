<?php
require '../connection/conn.php';

session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $delete = "DELETE FROM `school` WHERE school_id = '$id'";
    $conn->query($delete);
}

echo "<script type='text/javascript'>window.location.href = 'school_list.php';</script>";
exit();
?>

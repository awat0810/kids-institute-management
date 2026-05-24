<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $delete = "DELETE FROM programed WHERE program_id = '$id'";
    $conn->query($delete);

    header("Location: program_list.php");
    exit;
}
?>

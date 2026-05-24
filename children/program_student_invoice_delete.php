<?php
require '../connection/conn.php';
session_start();

if(!isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='program_list.php';</script>";
    exit;
}

$invoice_id = $_GET['id'];

$get_invoice = "SELECT program_st_id FROM program_invoice WHERE program_invoice_id = '$invoice_id'";
$result = $conn->query($get_invoice);
$row = mysqli_fetch_array($result);

if ($row) {
    $student_id = $row['program_st_id'];

    $delete = "DELETE FROM program_invoice WHERE program_invoice_id = '$invoice_id'";
    if ($conn->query($delete)) {
        echo "<script>window.location.href='program_student_invoice.php?id=$student_id';</script>";
    } else {
        echo "<div class='container mt-3 alert alert-danger'>❌ هەڵە: " . $conn->error . "</div>";
    }
} else {
    echo "<div class='container mt-3 alert alert-warning'>وەسڵ نەدۆزرایەوە!</div>";
}
?>

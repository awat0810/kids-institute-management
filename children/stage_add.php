<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}
if (isset($_POST['add'])) {
    
    $stage_name = $_POST['stage_name'];
    $add = "INSERT INTO `stage` (`stage_name`) VALUES ('$stage_name')";
    $conn->query($add);
    echo "<script>window.location.href='stage_list.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>زیادکردنی قۆناغ</title>
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header"><h3 class="text-end">زیادکردنی قۆناغ</h3></div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">ناوی قۆناغ</label>
                    <input type="text" name="stage_name" class="form-control" required>
                </div>
                <input type="submit" name="add" value="زیادکردن" class="btn btn-primary">
                <a href="stage_list.php" class="btn btn-secondary">گەڕانەوە</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = $conn->query("SELECT * FROM `stage` WHERE stage_id = '$id'");
    $row = mysqli_fetch_array($query);
}

if (isset($_POST['update'])) {
    $id = $_POST['stage_id'];
    $stage_name = $_POST['stage_name'];
    $update = "UPDATE `stage` SET stage_name = '$stage_name' WHERE stage_id = '$id'";
    $conn->query($update);
    echo "<script>window.location.href='stage_list.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دەستکاری قۆناغ</title>
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header"><h3 class="text-end">دەستکاری قۆناغ</h3></div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="stage_id" value="<?php echo $row['stage_id']; ?>">
                <div class="mb-3">
                    <label class="form-label">ناوی قۆناغ</label>
                    <input type="text" name="stage_name" class="form-control" value="<?php echo $row['stage_name']; ?>" required>
                </div>
                <input type="submit" name="update" value="نوێکردنەوە" class="btn btn-primary">
                <a href="stage_list.php" class="btn btn-secondary">گەڕانەوە</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

$message = "";
if (isset($_POST['add'])) {
    $name = $_POST['admin_name'];
    $username = $_POST['admin_username'];
    $password = $_POST['admin_password'];
    $position = $_POST['admin_position']; 

    $sql = "INSERT INTO admin (admin_name, admin_username, admin_password, admin_position)
            VALUES ('$name', '$username', '$password', '$position')";

    if ($conn->query($sql)) {
        echo "<script>window.location.href='admin_list.php';</script>";
        exit;
    } else {
        $message = "هەڵەیەک روویدا: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>زیادکردنی بەڕێوبەر</title>
</head>
<body class="p-4">
<div class="container">
    <h3 class="mb-3">زیادکردنی بەڕێوبەر</h3>

    <?php if ($message != '') { ?>
        <div class="alert alert-danger"><?php echo $message; ?></div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">ناو</label>
            <input type="text" name="admin_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">ناوی بەکارهێنەر</label>
            <input type="text" name="admin_username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">وشەی نهێنی</label>
            <input type="password" name="admin_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">پلە</label><br>

            <div class="form-check form-check-inline">
                <input type="radio" name="admin_position" value="2" class="form-check-input" id="manager" required>
                <label for="manager" class="form-check-label">بەڕێوبەر</label>
            </div>

            <div class="form-check form-check-inline">
                <input type="radio" name="admin_position" value="1" class="form-check-input" id="assistant">
                <label for="assistant" class="form-check-label">یاریدەدەر</label>
            </div>

            <div class="form-check form-check-inline">
                <input type="radio" name="admin_position" value="0" class="form-check-input" id="editor">
                <label for="editor" class="form-check-label">سکرتێر</label>
            </div>
        </div>

        <input type="submit" name="add" value="زیادکردن" class="btn btn-success">
        <a href="admin_list.php" class="btn btn-secondary">گەڕانەوە</a>
    </form>
</div>
</body>
</html>

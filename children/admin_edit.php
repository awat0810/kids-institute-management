<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
        echo "<script>window.location.href='admin_list.php';</script>";
    exit;
}

$id = (int)$_GET['id'];
$message = '';

$result = $conn->query("SELECT * FROM admin WHERE admin_id = $id");
if ($result->num_rows !== 1) {
    header("Location: admin_list.php");
    exit;
}
$admin = mysqli_fetch_array($result);

if (isset($_POST['update'])) {
    $name = $_POST['admin_name'];
    $username = $_POST['admin_username'];
    $position = $_POST['admin_position'];

    $sql = "UPDATE admin SET admin_name='$name', admin_username='$username', admin_position='$position'";

    if (!empty($_POST['admin_password'])) {
        $password = $_POST['admin_password'];
        $sql .= ", admin_password='$password'";
    }

    $sql .= " WHERE admin_id=$id";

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
    <title>دەستکاریکردنی بەڕێوبەر</title>
</head>
<body class="p-4" dir="rtl">
<div class="container">
    <h3>دەستکاریکردنی بەڕێوبەر</h3>

    <?php if ($message != '') { ?>
        <div class="alert alert-danger"><?php echo $message; ?></div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label>ناو</label>
            <input type="text" name="admin_name" class="form-control" required value="<?php echo $admin['admin_name']; ?>">
        </div>

        <div class="mb-3">
            <label>ناوی بەکارهێنەر</label>
            <input type="text" name="admin_username" class="form-control" required value="<?php echo $admin['admin_username']; ?>">
        </div>

        <div class="mb-3">
            <label>وشەی نهێنی (بێت ئەگەر دەتەوێت بگۆڕیت)</label>
            <input type="password" name="admin_password" class="form-control">
        </div>

        <div class="mb-3">
            <label>پلە</label><br>

            <div class="form-check form-check-inline">
                <input type="radio" name="admin_position" value="2" class="form-check-input" id="manager" <?php if ($admin['admin_position'] == 2) echo 'checked'; ?> required>
                <label for="manager" class="form-check-label">بەڕێوبەر</label>
            </div>

            <div class="form-check form-check-inline">
                <input type="radio" name="admin_position" value="1" class="form-check-input" id="assistant" <?php if ($admin['admin_position'] == 1) echo 'checked'; ?>>
                <label for="assistant" class="form-check-label">یاریدەدەر</label>
            </div>

            <div class="form-check form-check-inline">
                <input type="radio" name="admin_position" value="0" class="form-check-input" id="editor" <?php if ($admin['admin_position'] == 0) echo 'checked'; ?>>
                <label for="editor" class="form-check-label">سکرتێر</label>
            </div>
        </div>

        <input type="submit" name="update" value="نوێکردنەوە" class="btn btn-success">
        <a href="admin_list.php" class="btn btn-secondary">گەڕانەوە</a>
    </form>
</div>
</body>
</html>

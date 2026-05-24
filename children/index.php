<?php
require '../connection/conn.php';


$message = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE admin_username = '$username' AND admin_password = '$password'";
    $result = $conn->query($sql);
	$admin = mysqli_fetch_array($result);

    if ($admin) {
        session_start();
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['admin_name'];
        $_SESSION['admin_position'] = $admin['admin_position'];

        echo "<script>window.location.href='menu.php';</script>";
        exit;
    } else {
        $message = "ناوی بەکارهێنەر یان وشەی نهێنی هەڵەیە.";
    }
}
?>

<!DOCTYPE html>
<html lang="ku">
<head>
    <meta charset="UTF-8" />
    <title>چوونە ژوورەوە</title>
</head>
<body class="p-4">

<div class="container" style="max-width: 400px;">
    <h3 class="mb-4" dir="rtl">چوونە ژوورەوە</h3>

    <?php if ($message != '') { ?>
        <div class="alert alert-danger" dir="rtl"><?php echo $message; ?></div>
    <?php } ?>

    <form method="post" dir="rtl">
        <div class="mb-3">
            <label class="form-label">ناوی بەکارهێنەر</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">وشەی نهێنی</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">چوونە ژوورەوە</button>
    </form>
</div>

</body>
</html>

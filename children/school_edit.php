<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM `school` WHERE school_id = '$id'";
    $query_r = $conn->query($query);
	$row = mysqli_fetch_array($query_r);

   
}

if (isset($_POST['update'])) {
    $id = $_POST['school_id'];
    $school_name = $_POST['school_name'];

    $update = "UPDATE `school` SET school_name = '$school_name' WHERE school_id = '$id'";
    $conn->query($update);

    echo "<script type='text/javascript'>window.location.href = 'school_list.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دەستکاری کردنی قووتابخانە</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>دەستکاری کردنی قووتابخانە</h3>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="school_id" value="<?php echo $row['school_id']; ?>">
                <div class="mb-3">
                    <label for="school_name" class="form-label">ناوی قووتابخانە</label>
                    <input type="text" class="form-control" id="school_name" name="school_name" value="<?php echo $row['school_name']; ?>" required>
                </div>
                <div class="mb-3">
                    <input type="submit" class="btn btn-primary" name="update" value="نوێکردنەوە">
                    <a href="school_list.php" class="btn btn-secondary">گەڕانەوە</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>

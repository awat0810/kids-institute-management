<?php
if (isset($_POST['add'])) {
    require '../connection/conn.php';
	
	session_start();

    if (!isset($_SESSION['admin_id'])) {
        echo "<script>window.location.href='index.php';</script>";
        exit;
    }

    $school_name = $_POST['school_name'];

    $add_query = "INSERT INTO `school` (`school_name`) VALUES ('$school_name')";
    $conn->query($add_query);

    echo "<script type='text/javascript'>window.location.href = 'school_list.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>زیادکردنی قووتابخانە</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>زیادکردنی قووتابخانە</h3>
        </div>
        <div class="card-body">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="school_name" class="form-label">ناوی قووتابخانە</label>
                    <input type="text" class="form-control" id="school_name" name="school_name" required>
                </div>
                <div class="mb-3">
                    <input type="submit" class="btn btn-primary" name="add" value="زیادکردن">
                    <a href="school_list.php" class="btn btn-secondary">گەڕانەوە</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>

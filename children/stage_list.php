<?php
require '../connection/conn.php';
require 'menu.php';

if (!isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$query = "SELECT * FROM `stage`";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لیستی قۆناغەکان</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h3>لیستی قۆناغەکان</h3>
        <a href="stage_add.php" class="btn btn-success">+ زیادکردنی قۆناغ</a>
    </div>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ژمارە</th>
                <th>ناوی قۆناغ</th>
                <th>کردارەکان</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_array($result)) { ?>
            <tr>
                <td><?php echo $row['stage_id']; ?></td>
                <td><?php echo $row['stage_name']; ?></td>
                <td>
                    <a href="stage_edit.php?id=<?php echo $row['stage_id']; ?>" class="btn btn-primary btn-sm">دەستکاری</a>
                    <a href="stage_delete.php?id=<?php echo $row['stage_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('دڵنیایت لە سڕینەوەی ئەم قۆناغە؟');">سڕینەوە</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>

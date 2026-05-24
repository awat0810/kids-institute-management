<?php
require '../connection/conn.php';
require 'menu.php';

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

function positionLabel($pos) {
    switch ($pos) {
        case '2': return "بەڕێوبەر";
        case '1': return "یاریدەدەر";
        case '0': return "سکرتێر";
        default: return "نەناسراو";
    }
}

$result = $conn->query("SELECT * FROM admin");
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لیستی بەڕێوبەر</title>
</head>
<body class="p-4">

<div class="container">
    <h3 class="mb-4" dir="rtl">لیستی بەڕێوبەر</h3>
    <a href="admin_add.php" class="btn btn-primary mb-3">زیادکردنی بەڕێوبەر</a>

    <table class="table table-bordered table-striped text-center" dir="rtl">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>ناو</th>
                <th>ناوی بەکارهێنەر</th>
				<th>وشەی نهێنی</th>
                <th>پلە</th>
                <th>کردارەکان</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $count = 1;
            while ($row = mysqli_fetch_array($result)) {
            ?>
                <tr>
                    <td><?php echo $count++; ?></td>
                    <td><?php echo $row['admin_name']; ?></td>
                    <td><?php echo $row['admin_username']; ?></td>
					 <td><?php echo $row['admin_password']; ?></td>
                    <td><?php echo positionLabel($row['admin_position']); ?></td>
                    <td>
                        <a href="admin_edit.php?id=<?php echo $row['admin_id']; ?>" class="btn btn-warning btn-sm">دەستکاری</a>
                        <a href="admin_delete.php?id=<?php echo $row['admin_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('دڵنیایت لە سڕینەوە؟');">سڕینەوە</a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>

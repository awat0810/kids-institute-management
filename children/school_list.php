<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
<?php 
require '../connection/conn.php';
require 'menu.php';


if (!isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$query = "SELECT * FROM `school`";
$query_r = $conn->query($query);
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>قووتابخانەکان</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>قووتابخانەکان</h2>
    <a href="school_add.php" class="btn btn-success">+ زیادکرد قووتابخانە</a>
  </div>

  <table class="table table-striped table-bordered">
    <thead class="table-dark text-center">
      <tr>
        <th>#</th>
        <th>ناوی قووتابخانە</th>
        <th>کردارەکان</th>
      </tr>
    </thead>
    <tbody class="text-center">
      <?php while($row = mysqli_fetch_array($query_r)) { ?>
      <tr>
        <td><?php echo $row['school_id']; ?></td>
        <td><?php echo $row['school_name']; ?></td>
        <td>
          <a href="school_edit.php?id=<?php echo $row['school_id']; ?>" class="btn btn-primary btn-sm">دەستکاری</a>
          <a href="school_delete.php?id=<?php echo $row['school_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('دڵنیایت دەستی بسڕیتەوە؟');">سڕینەوە</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>

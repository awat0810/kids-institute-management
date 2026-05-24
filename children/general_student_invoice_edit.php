<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='general_list.php';</script>";
    exit;
}

$invoice_id = $_GET['id'];

$gen_inv = "SELECT * FROM `general_invoice` WHERE `general_invoice_id` = '$invoice_id'";
$gen_inv_r = $conn->query($gen_inv);
$row = mysqli_fetch_array($gen_inv_r);

if (!$row) {
    echo "<div class='container mt-3 alert alert-danger'>وەسڵ نەدۆزرایەوە.</div>";
    exit;
}
$st_id = $row['general_st_id'];
$student_q = "SELECT * FROM general WHERE general_id = '$st_id'";
$student_r = $conn->query($student_q);
$student = mysqli_fetch_array($student_r);
$general_id =  $student['general_id'];

$remain = $student['general_amount']; 
$payed = 0; 
    
    $gen_inv = "SELECT * FROM `general_invoice` WHERE `general_st_id` = '$general_id'";
    $gen_inv_r = $conn->query($gen_inv);
    
    while ($row_gen_inv = mysqli_fetch_array($gen_inv_r)) {
        $remain -= $row_gen_inv['invoice_amount'];  
		$payed += $row_gen_inv['invoice_amount'];
    }

if (isset($_POST['update'])) {
    $amount = $_POST['invoice_amount'];
    $invoice_number = $_POST['general_invoice_number'];
    $date = $_POST['date'];

    $update = "UPDATE general_invoice 
               SET invoice_amount = '$amount', 
                   general_invoice_number = '$invoice_number', 
                   date = '$date' 
               WHERE general_invoice_id = '$invoice_id'";

    if ($conn->query($update)) {
        echo "<div class='container mt-3 alert alert-success'>✅ نوێکرایەوە!</div>";
		
        echo "<script>window.location.href='general_student_invoice.php?id=$st_id';</script>";

    } else {
        echo "<div class='container mt-3 alert alert-danger'>❌ هەڵە: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>گۆڕینی پارەدان</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width:600px;">
    <div class="card shadow p-4">
        <h4 class="mb-3 text-center text-primary">✏️ گۆڕینی پارەدان</h4>
        <form method="post">
		
            <div class="mb-3">
                <label class="form-label">👤 ناوی قوتابی</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($student['general_student']); ?>" disabled>
            </div>
			 <div class="mb-3">
			  <p><strong>ماوەی پارە:</strong> <?php echo number_format($remain); ?> دینار</p>
			  <p><strong>بڕی پارەی دراو:</strong> <?php echo number_format($payed); ?> دینار</p>
            </div>
            <div class="mb-3">
                <label class="form-label">💵 بڕ</label>
                <input type="number" name="invoice_amount" class="form-control" value="<?php echo $row['invoice_amount']; ?>"   min="1" 
                    max="<?php echo $remain; ?>"  required>
            </div>
            <div class="mb-3">
                <label class="form-label">🧾 ژمارەی وەسڵ</label>
                <input type="text" name="general_invoice_number" class="form-control" value="<?php echo htmlspecialchars($row['general_invoice_number']); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">📅 ڕێکەوت</label>
                <input type="date" name="date" class="form-control" value="<?php echo $row['date']; ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-primary w-100">💾 نوێکردنەوە</button>
            <a href="general_student_invoice.php?id=<?php echo $row['general_st_id']; ?>" class="btn btn-secondary w-100 mt-2">گەڕانەوە</a>
        </form>
    </div>
</div>

</body>
</html>

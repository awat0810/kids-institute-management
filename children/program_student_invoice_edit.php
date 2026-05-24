<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='program_list.php';</script>";
    exit;
}

$invoice_id = $_GET['id'];

$prg_inv = "SELECT * FROM `program_invoice` WHERE `program_invoice_id` = '$invoice_id'";
$prg_inv_r = $conn->query($prg_inv);
$row = mysqli_fetch_array($prg_inv_r);

if (!$row) {
    echo "<div class='container mt-3 alert alert-danger'>وەسڵ نەدۆزرایەوە.</div>";
    exit;
}
$st_id = $row['program_st_id'];
$student_q = "SELECT * FROM programed WHERE program_id = '$st_id'";
$student_r = $conn->query($student_q);
$student = mysqli_fetch_array($student_r);
$program_id =  $student['program_id'];

$remain = $student['program_amount']; 
$payed = 0; 
    
    $prg_inv = "SELECT * FROM `program_invoice` WHERE `program_st_id` = '$program_id'";
    $prg_inv_r = $conn->query($prg_inv);
    
    while ($row_prg_inv = mysqli_fetch_array($prg_inv_r)) {
        $remain -= $row_prg_inv['program_invoice_amount'];  
		$payed += $row_prg_inv['program_invoice_amount'];
    }

if (isset($_POST['update'])) {
    $amount = $_POST['program_invoice_amount'];
    $invoice_number = $_POST['program_invoice_number'];
    $date = $_POST['date'];

    $update = "UPDATE program_invoice 
               SET program_invoice_amount = '$amount', 
                   program_invoice_number = '$invoice_number', 
                   date = '$date' 
               WHERE program_invoice_id = '$invoice_id'";

    if ($conn->query($update)) {
		
        echo "<script>window.location.href='program_student_invoice.php?id=$st_id';</script>";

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
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($student['program_student']); ?>" disabled>
            </div>
			 <div class="mb-3">
			  <p><strong>ماوەی پارە:</strong> <?php echo number_format($remain); ?> دینار</p>
			  <p><strong>بڕی پارەی دراو:</strong> <?php echo number_format($payed); ?> دینار</p>
            </div>
            <div class="mb-3">
                <label class="form-label">💵 بڕ</label>
                <input type="number" name="program_invoice_amount" class="form-control" value="<?php echo $row['program_invoice_amount']; ?>"   min="1" 
                    max="<?php echo $remain; ?>"  required>
            </div>
            <div class="mb-3">
                <label class="form-label">🧾 ژمارەی وەسڵ</label>
                <input type="text" name="program_invoice_number" class="form-control" value="<?php echo htmlspecialchars($row['program_invoice_number']); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">📅 ڕێکەوت</label>
                <input type="date" name="date" class="form-control" value="<?php echo $row['date']; ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-primary w-100">💾 نوێکردنەوە</button>
            <a href="program_student_invoice.php?id=<?php echo $row['program_st_id']; ?>" class="btn btn-secondary w-100 mt-2">گەڕانەوە</a>
        </form>
    </div>
</div>

</body>
</html>

<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select = "SELECT * FROM programed WHERE program_id = '$id'";
    $result = $conn->query($select);
    $row = mysqli_fetch_array($result);
} 


  $remain = $row['program_amount'];  
    
    $prg_inv = "SELECT * FROM `program_invoice` WHERE `program_st_id` = '$id'";
    $prg_inv_r = $conn->query($prg_inv);
    
    while ($row_prg_inv = mysqli_fetch_array($prg_inv_r)) {
       $remain -= $row_prg_inv['program_invoice_amount']; 
	   
    }


if (isset($_POST['pay'])) {
    $program_id = $_POST['program_st_id'];
    $amount = $_POST['program_amount'];  
    $time = new DateTime("now", new DateTimeZone('Asia/Baghdad'));
	$date = $time->format('Y-m-d');
	$invoice_number = $_POST['program_invoice_number'];

	$admin = $_SESSION['admin_id'];

    $insert = "INSERT INTO program_invoice (program_st_id, program_invoice_amount, date, program_invoice_number,program_invoice_admin) 
               VALUES ('$program_id', '$amount', '$date', '$invoice_number', '$admin')";

	
	 if ($conn->query($insert)) {
           
    echo "<script>window.location.href='program_list.php';</script>";
         
    } else {
        echo "<div class='alert alert-danger container mt-3'>❌ هەڵەیەک ڕویدا: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>پەسەندکردنی پارە - بەرنامە</title>
</head>
<body class="bg-light">

<div class="container mt-4" style="max-width: 600px;">
    <h3 class="mb-4 text-center">پەسەندکردنی پارە</h3>

    <div class="card shadow-sm p-4 mb-4">
        <h5>📋 زانیاریی قوتابی </h5>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>👤 ناوی قوتابی:</strong> <?php echo htmlspecialchars($row['program_student']); ?></li>
            <li class="list-group-item"><strong>📍 ناونیشان:</strong> <?php echo htmlspecialchars($row['program_address']); ?></li>
            <li class="list-group-item"><strong>💰 ماوەی پارە:</strong> <?php echo number_format($remain); ?> دینار</li>
        </ul>

        <form method="post" action="">
            <input type="hidden" name="program_st_id" value="<?php echo htmlspecialchars($row['program_id']); ?>">
            <div class="mb-3">
                <label for="program_amount" class="form-label">💵 بڕی پارە</label>
                <input 
                    type="number" 
                    id="program_amount" 
                    name="program_amount" 
                    class="form-control" 
                    min="1" 
                    max="<?php echo $remain; ?>" 
                    required
                    placeholder="بڕی پارە بنووسە" 
                >
            </div>
			<div class="mb-3">
				<label for="program_invoice_number" class="form-label">🧾 ژمارەی وۆصل</label>
				<input 
					type="text" 
					id="program_invoice_number" 
					name="program_invoice_number" 
					class="form-control" 
					
					placeholder="ژمارەی وۆصل بنووسە"
				>
			</div>
            <button type="submit" name="pay" class="btn btn-success w-100">پەسەندکردنی پارە ✅</button>
            <a href="program_list.php" class="btn btn-secondary mt-2 w-100">گەڕانەوە</a>
        </form>
    </div>
</div>

</body>
</html>

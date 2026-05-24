<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select = "SELECT * FROM general WHERE general_id = '$id'";
    $result = $conn->query($select);
    $row = mysqli_fetch_array($result);
    

}
    $remain = $row['general_amount'];  
    
    $gen_inv = "SELECT * FROM `general_invoice` WHERE `general_st_id` = '$id'";
    $gen_inv_r = $conn->query($gen_inv);
    
    while ($row_gen_inv = mysqli_fetch_array($gen_inv_r)) {
        $remain -= $row_gen_inv['invoice_amount'];  
    }

if (isset($_POST['pay'])) {
    $general_id = $_POST['genaral_st_id'];
    $amount = $_POST['general_amount'];
	$time = new DateTime("now", new DateTimeZone('Asia/Baghdad'));
	$date = $time->format('Y-m-d');
    
	$invoice_number = $_POST['general_invoice_number'];
	$admin = $_SESSION['admin_id'];

    $insert = "INSERT INTO `general_invoice`(`general_st_id`, `invoice_amount`, `date`, `general_invoice_number`,`general_invoice_admin`) 
               VALUES ('$general_id', '$amount', '$date', '$invoice_number','$admin')";

    if ($conn->query($insert)) {
		 echo "<script>window.location.href='general_list.php';</script>";
		 
         
    } else {
        echo "<div class='alert alert-danger container mt-3'>❌ هەڵەیەک ڕویدا: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>پەسەندکردنی پارە</title>
</head>
<body>

<div class="container mt-4" style="max-width: 600px;">
    <h3 class="mb-4 text-center">پەسەندکردنی پارە</h3>

    <div class="card shadow-sm p-4 mb-4">
        <h5>📋 زانیاریی قوتابی</h5>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>👤 ناوی قوتابی:</strong> <?php echo htmlspecialchars($row['general_student']); ?></li>
            <li class="list-group-item"><strong>📍 ناونیشان:</strong> <?php echo htmlspecialchars($row['general_address']); ?></li>
            <li class="list-group-item"><strong>💰 ماوەی پارە:</strong> <?php echo number_format($remain); ?> دینار</li>
        </ul>

        <form method="post" action="">
            <input type="hidden" name="genaral_st_id" value="<?php echo htmlspecialchars($row['general_id']); ?>">
            <div class="mb-3">
                <label for="general_amount" class="form-label">💵 بڕی پارە</label>
                <input 
                    type="number" 
                    id="general_amount" 
                    name="general_amount" 
                    class="form-control" 
					
                    min="1" 
                    max="<?php echo $remain; ?>" 
                   
                    required
                    placeholder="بڕی پارە بنووسە" 
                >
            </div>
			<div class="mb-3">
				<label for="general_invoice_number" class="form-label">🧾 ژمارەی وۆصل</label>
				<input 
					type="text" 
					id="general_invoice_number" 
					name="general_invoice_number" 
					class="form-control" 
					
					placeholder="ژمارەی وۆصل بنووسە"
				>
			</div>
            <button type="submit" name="pay" class="btn btn-success w-100">پەسەندکردنی پارە ✅</button>
			<a href="general_list.php" class="btn btn-secondary mt-2 w-100">گەڕانەوە</a>
        </form>
    </div>
</div>

</body>
</html>

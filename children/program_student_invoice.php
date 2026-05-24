
<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}
if (isset($_GET['id'])) {
    $program_id = $_GET['id'];

    $query = "SELECT * FROM programed 
              WHERE program_id = '$program_id'";
    $result = $conn->query($query);

    $student = mysqli_fetch_array($result);
	
	 
	
	 $remain = $student['program_amount'];
	 $payed = 0;	
    
    $prg_inv = "SELECT * FROM `program_invoice` WHERE `program_st_id` = '$program_id'";
    $prg_inv_r = $conn->query($prg_inv);
    
    while ($row_prg_inv = mysqli_fetch_array($prg_inv_r)) {
        $remain -= $row_prg_inv['program_invoice_amount']; 
	    $payed  += $row_prg_inv['program_invoice_amount'];
    }

    
    $invoice_query = "SELECT * FROM program_invoice WHERE program_st_id = '$program_id'";
    $invoices = $conn->query($invoice_query);
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>پروفایلی پارەدان</title>

    <style>
    .profile-box {
        border-radius: 15px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        background-color: white;
    }

    .print-area {
        display: none;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        .print-area, .print-area * {
            visibility: visible;
        }

        .print-area {
            display: block !important;
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            margin: auto;
            width: 80%;
            font-family: 'Arial', sans-serif;
            padding: 30px;
            border: 1px solid #000;
            background: white;
            visibility: visible !important;
            box-shadow: none;
        }

        /* Hide main page buttons when printing */
        button, .btn {
            display: none !important;
        }
    }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 profile-box p-4">
            <h4 class="mb-3 text-success">👤 زانیاریی قوتابی</h4>
            <p><strong>ناوی قوتابی:</strong> <?php echo $student['program_student']; ?></p>
            <p><strong>ناونیشان:</strong> <?php echo $student['program_address']; ?></p>
			<p><strong>ژمارەی مۆبایل:</strong> <?php echo $student['program_st_mobile']; ?></p>
            <p><strong>ماوەی پارە:</strong> <?php echo  number_format($remain); ?> دینار</p>
			<p><strong>بڕی پارەی دراو:</strong> <?php echo number_format($payed); ?> دینار</p>

            <hr>
                
            <h5 class="text-primary">📚 بابەتەکانی خوێندن</h5>
            <ul>
                <?php if ($student['kurdi'] == 1) echo "<li>کوردی</li>"; ?>
                <?php if ($student['englizy'] == 1) echo "<li>ئینگلیزی</li>"; ?>
                <?php if ($student['arabi'] == 1) echo "<li>عەرەبی</li>"; ?>
                <?php if ($student['birkary'] == 1) echo "<li>بیرکاری</li>"; ?>
                <?php if ($student['zanst'] == 1) echo "<li>زانست</li>"; ?>
                <?php if ($student['komallayati'] == 1) echo "<li>کۆمەڵایەتی</li>"; ?>
                <?php if ($student['zindazany'] == 1) echo "<li>ژیندەزانی</li>"; ?>
                <?php if ($student['kimya'] == 1) echo "<li>کیمیا</li>"; ?>
                <?php if ($student['fizya'] == 1) echo "<li>فیزیا</li>"; ?>
            </ul>
            <hr>
            <h5 class="text-primary">💳 مێژووی پارەدان</h5>

            <?php
            $count = 1;
            while($row = mysqli_fetch_array($invoices)) { ?>
                <div class="border rounded p-3 mb-3">
                    <p><strong>ژ.مارە:</strong> <?php if($row['program_invoice_number'] != null){echo $row['program_invoice_number'];}else{ echo  $count++;} ?></p>
                    <p><strong>بڕی پارە:</strong> <?php echo $row['program_invoice_amount']; ?> دینار</p>
                    <p><strong>ڕێکەوت:</strong> <?php echo $row['date']; ?></p>
                    <button class="btn btn-outline-primary" onclick="printInvoice('invoice-<?php echo $count; ?>')">🖨️ چاپکردنی وەسڵ</button>
					<a href="program_student_invoice_edit.php?id=<?php echo $row['program_invoice_id']; ?>" class="btn btn-outline-warning btn-sm">✏️ گۆڕین</a>
					<a href="program_student_invoice_delete.php?id=<?php echo $row['program_invoice_id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('دڵنیایت دەتەوێت بسڕیتەوە؟')">🗑️ سڕینەوە</a>


                    <div class="print-area" id="invoice-<?php echo $count; ?>">
						<h3 class="text-center">وەسڵی پارەدان</h3>
						<hr>
						
						<p><strong>ناوی قوتابی:</strong> <?php echo $student['program_student']; ?></p>
						<p><strong>ناونیشان:</strong> <?php echo $student['program_address']; ?></p>
						<p><strong>ژمارەی مۆبایل:</strong> <?php echo $student['program_st_mobile']; ?></p>
						<p><strong>ڕێکەوت:</strong> <?php echo $row['date']; ?></p>

						<h5 class="text-primary">📚 بابەتەکانی خوێندن</h5>
						<ul>
							<?php if ($student['kurdi'] == 1) echo "<li>کوردی</li>"; ?>
							<?php if ($student['englizy'] == 1) echo "<li>ئینگلیزی</li>"; ?>
							<?php if ($student['arabi'] == 1) echo "<li>عەرەبی</li>"; ?>
							<?php if ($student['birkary'] == 1) echo "<li>بیرکاری</li>"; ?>
							<?php if ($student['zanst'] == 1) echo "<li>زانست</li>"; ?>
							<?php if ($student['komallayati'] == 1) echo "<li>کۆمەڵایەتی</li>"; ?>
							<?php if ($student['zindazany'] == 1) echo "<li>ژیندەزانی</li>"; ?>
							<?php if ($student['kimya'] == 1) echo "<li>کیمیا</li>"; ?>
							<?php if ($student['fizya'] == 1) echo "<li>فیزیا</li>"; ?>
						</ul>

						<p><strong>بڕ:</strong> <?php echo $row['program_invoice_amount']; ?> دینار</p>
						<p class="text-center mt-4">📅 زۆر سپاس بۆ پارەدانەکەتان</p>
					</div>
					 
                </div>
            <?php $count++; } ?>

            <?php if ($count === 1): ?>
                <p>هیچ پارەیەک تۆمار نەکراوە.</p>
            <?php endif; ?>

            <a href="program_list.php" class="btn btn-secondary mt-3">گەڕانەوە</a>
        </div>
    </div>
</div>

<script>
function printInvoice(id) {
    const printContent = document.getElementById(id).innerHTML;
    const originalContent = document.body.innerHTML;

    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = originalContent;
    location.reload(); 
}
</script>

</body>
</html>
<?php } ?>

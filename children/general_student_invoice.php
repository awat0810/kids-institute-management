<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}
if (isset($_GET['id'])) {
    $general_id = $_GET['id'];

    
    $query = "SELECT * FROM general WHERE general_id = '$general_id'";
    $result = $conn->query($query);
    $student = mysqli_fetch_array($result);
	
	 $remain = $student['general_amount'];
	 $payed = 0;	
    
    $gen_inv = "SELECT * FROM `general_invoice` WHERE `general_st_id` = '$general_id'";
    $gen_inv_r = $conn->query($gen_inv);
    
    while ($row_gen_inv = mysqli_fetch_array($gen_inv_r)) {
        $remain -= $row_gen_inv['invoice_amount']; 
	    $payed  += $row_gen_inv['invoice_amount'];
    }

    
    $invoice_query = "SELECT * FROM general_invoice WHERE general_st_id = '$general_id'";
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
                box-shadow: none;
            }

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
            <p><strong>ناوی قوتابی:</strong> <?php echo $student['general_student']; ?></p>
            <p><strong>ناونیشان:</strong> <?php echo $student['general_address']; ?></p>
			<p><strong>ژمارەی مۆبایل:</strong> <?php echo $student['general_st_mobile']; ?></p>
            <p><strong>ماوەی پارە:</strong> <?php echo number_format($remain); ?> دینار</p>
			<p><strong>بڕی پارەی دراو:</strong> <?php echo number_format($payed); ?> دینار</p>

            <hr>

            <h5 class="text-primary">📚 بابەتەکان</h5>
            <ul>
                <?php if ($student['kurdi']) echo "<li>کوردی</li>"; ?>
                <?php if ($student['englizy']) echo "<li>ئینگلیزی</li>"; ?>
                <?php if ($student['arabi']) echo "<li>عەرەبی</li>"; ?>
                <?php if ($student['quran']) echo "<li>قورئان</li>"; ?>
                <?php if ($student['computer']) echo "<li>کۆمپیوتەر</li>"; ?>
                <?php if ($student['turkey']) echo "<li>تورکی</li>"; ?>
                <?php if ($student['math']) echo "<li>ماتماتیک</li>"; ?>
            </ul>

            <hr>
            <h5 class="text-primary">💳 مێژووی پارەدان</h5>
            <?php
            $count = 1;
            while ($row = mysqli_fetch_array($invoices)) { ?>
                <div class="border rounded p-3 mb-3">
                    <p><strong>ژ.مارە:</strong> <?php $count++; if($row['general_invoice_number'] != null){echo $row['general_invoice_number'];}else{ echo  $count;} ?></p>
                    <p><strong>بڕ:</strong> <?php echo number_format($row['invoice_amount']); ?> دینار</p>
                    <p><strong>ڕێکەوت:</strong> <?php echo $row['date']; ?></p>
                    <button class="btn btn-outline-primary" onclick="printInvoice('invoice-<?php echo $row['general_invoice_id']; ?>')">🖨️ چاپکردن</button>
					<a href="general_student_invoice_edit.php?id=<?php echo $row['general_invoice_id']; ?>" class="btn btn-outline-warning btn-sm">✏️ گۆڕین</a>
					<a href="general_student_invoice_delete.php?id=<?php echo $row['general_invoice_id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('دڵنیایت دەتەوێت بسڕیتەوە؟')">🗑️ سڕینەوە</a>

                    <div class="print-area" id="invoice-<?php echo $row['general_invoice_id']; ?>">
                        <h3 class="text-center">وەسڵی پارەدان</h3>
                        <hr>
                        <p><strong>ناوی قوتابی:</strong> <?php echo $student['general_student']; ?></p>
                        <p><strong>ناونیشان:</strong> <?php echo $student['general_address']; ?></p>
						<p><strong>ژمارەی مۆبایل:</strong> <?php echo $student['general_st_mobile']; ?></p>
                        <p><strong>ڕێکەوت:</strong> <?php echo $row['date']; ?></p>

                        <h5>📚 بابەتەکان</h5>
                        <ul>
                            <?php if ($student['kurdi']) echo "<li>کوردی</li>"; ?>
                            <?php if ($student['englizy']) echo "<li>ئینگلیزی</li>"; ?>
                            <?php if ($student['arabi']) echo "<li>عەرەبی</li>"; ?>
                            <?php if ($student['quran']) echo "<li>قورئان</li>"; ?>
                            <?php if ($student['computer']) echo "<li>کۆمپیوتەر</li>"; ?>
                            <?php if ($student['turkey']) echo "<li>تورکی</li>"; ?>
                            <?php if ($student['math']) echo "<li>ماتماتیک</li>"; ?>
                        </ul>

                        <p><strong>بڕ:</strong> <?php echo number_format($row['invoice_amount']); ?> دینار</p>
                        <p class="text-center mt-4">📅 زۆر سپاس بۆ پارەدانەکەتان</p>
                    </div>
                </div>
            <?php } ?>

            <?php if ($count === 1): ?>
                <p>هیچ پارەیەک تۆمار نەکراوە.</p>
            <?php endif; ?>

            <a href="general_list.php" class="btn btn-secondary mt-3">گەڕانەوە</a>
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

<?php
require '../connection/conn.php';
require 'menu.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$date_filter = "";
if (isset($_GET['filter_date']) && !empty($_GET['filter_date'])) {
    $filter_date = $conn->real_escape_string($_GET['filter_date']);
    $date_filter = " AND DATE(`general_time`) = '$filter_date'";
}

$query = "SELECT * FROM general,school where  general_school = school_id $date_filter";
$result = $conn->query($query);



?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>General List</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body dir="rtl">

    <div class="d-flex justify-content-between mb-3">
        <h3>کۆرسی گشتی</h3>
        <a href="general_add.php" class="btn btn-success">+ زیاد کردن</a>
    </div>
		
		<form method="get" class="mb-3 d-flex gap-2">
			<input type="date" name="filter_date" class="form-control" value="<?php echo $_GET['filter_date'] ?? ''; ?>">
			<button type="submit" class="btn btn-primary">Filter</button>
			<a href="general_list.php" class="btn btn-secondary">Clear</a>
		</form>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>زنجیرە</th>
                <th>قووتابی</th>
                <th>ناونیشان</th>
                <th>ژمارە مۆبایل</th>
                <th>تەمەن</th>
                <th>قۆناغەکان</th>
				<th>بەروار</th>
                <th>قووتابخانە</th>
                <th>خ.ن.کوردی</th>
                <th>زمانی عەرەبی</th>
                <th>زمانی ئینگلیزی</th>
                <th>قورئان</th>
                <th>کۆمپیوتەر</th>
                <th>زمانی تورکی</th>
                <th>بنچینەکانی بیرکاری</th>
                <th>بڕی پارە</th>
                <th>بڕی ماوە</th>
                <th colspan=3>کردار</th>
            </tr>
        </thead>
        <tbody>
        <?php 
		$total_amount = 0;
		$total_remain_amount = 0;
        
        $i = 0; 
        while($row = mysqli_fetch_array($result)) { 
         $i++;
		 $st_id = $row['general_id'];
		 $amount = $row['general_amount'];
		 $remain = $amount;
	     $gen_inv = "SELECT * FROM `general_invoice` WHERE `general_st_id` = '$st_id'";
         $gen_inv_r = $conn->query($gen_inv);
		 
    
        while ($row_gen_inv = mysqli_fetch_array($gen_inv_r)) {
          
		$remain -= $row_gen_inv['invoice_amount'];
		}
        ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td class="<?php echo ($remain!= 0 ) ? 'bg-danger text-white' : ''; ?>">
                    <a href="general_student_invoice.php?id=<?php echo $row['general_id']; ?>" style="text-decoration: none; color: #000000;">
                        <?php echo $row['general_student']; ?>
                    </a>
                </td>
                <td><?php echo $row['general_address']; ?></td>
                <td><?php echo $row['general_st_mobile']; ?></td>
                <td><?php echo $row['general_student_age']; ?></td>
                <td><?php echo $row['stage']; ?></td>
				<td><?php echo $row['general_time']; ?></td>
                <td><?php echo $row['school_name']; ?></td>

                <td class="<?php echo ($row['kurdi'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold">
                    <?php echo ($row['kurdi'] == 1) ? '✓' : '✗'; ?>
                </td>
                <td class="<?php echo ($row['arabi'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold">
                    <?php echo ($row['arabi'] == 1) ? '✓' : '✗'; ?>
                </td>
                <td class="<?php echo ($row['englizy'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold">
                    <?php echo ($row['englizy'] == 1) ? '✓' : '✗'; ?>
                </td>
                <td class="<?php echo ($row['quran'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold">
                    <?php echo ($row['quran'] == 1) ? '✓' : '✗'; ?>
                </td>
                <td class="<?php echo ($row['computer'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold">
                    <?php echo ($row['computer'] == 1) ? '✓' : '✗'; ?>
                </td>
                <td class="<?php echo ($row['turkey'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold">
                    <?php echo ($row['turkey'] == 1) ? '✓' : '✗'; ?>
                </td>
                <td class="<?php echo ($row['math'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold">
                    <?php echo ($row['math'] == 1) ? '✓' : '✗'; ?>
                </td>

                <td><?php echo number_format($amount); $total_amount += $amount; ?></td>
                <td><?php $total_remain_amount += $remain;
							echo number_format($remain); 	?></td>
                <td>
                    <a href="general_edit.php?id=<?php echo $row['general_id']; ?>" class="btn btn-primary btn-sm">گۆڕین</a>
                </td>
                <td>
                    <a href="general_delete.php?id=<?php echo $row['general_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">سڕینەوە</a>
                </td>
                <td>
                    <?php if ($remain == 0) { ?>
                        <button class="btn btn-sm btn-success" disabled>پارەدان</button>
                    <?php } else { ?>
                        <a href="general_payment.php?id=<?php echo $row['general_id']; ?>" class="btn btn-sm btn-warning">پارەدان</a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        <tr class="fw-bold">
            <td colspan="15">کۆی گشتی</td>
            <td><?php echo number_format($total_amount); ?></td>
            <td><?php echo number_format($total_remain_amount); ?></td>
            <td colspan="3"></td>
        </tr>
        </tbody>
    </table>



</body>
</html>

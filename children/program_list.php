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
    $date_filter = " AND DATE(`program_time`) = '$filter_date'";
}

$query = "SELECT * FROM `programed`,`school`,`stage` WHERE `program_school` = `school_id` AND `program_stage` = `stage_id` $date_filter";
$result = $conn->query($query);


?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Program List</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body dir="rtl">


    <div class="d-flex justify-content-between mb-3">
        <h3>خولی وانەکانی قووتابخانە</h3> 
        <a href="program_add.php" class="btn btn-success">+ زیادکردن</a>
    </div>

		<form method="get" class="mb-3 d-flex gap-2">
			<input type="date" name="filter_date" class="form-control" value="<?php echo $_GET['filter_date'] ?? ''; ?>">
			<button type="submit" class="btn btn-primary">Filter</button>
			<a href="program_list.php" class="btn btn-secondary">Clear</a>
		</form>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>زنجیرە</th>
                <th>قووتابی</th>
                <th>ناونیشان</th>
                <th>ژمارە مۆبایل</th>
                <th>قووتابخانە</th>
				<th>قۆناغ</th>
				<th>بەروار</th>
                <th>کوردی</th>
                <th>ئینگلیزی</th>
                <th>عەرەبی</th>
                <th>بیرکاری</th>
                <th>زانستی</th>
                <th>کۆمەڵایەتی</th>
                <th>زیندەزانی</th>
                <th>کیمیا</th>
                <th>فیزیا</th>
                <th>بڕی پارە</th>
                <th>بڕی ماوە</th>
                <th colspan=3 class="text-center">کردار</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $i = 0;
		
		$total_amount = 0;
		$total_remain = 0;
        while ($row = mysqli_fetch_array($result)) {
			
            $i++;
			$st_id = $row['program_id'];
            $amount = $row['program_amount'];
            $remain = $amount;
			
		$prg_inv = "SELECT * FROM `program_invoice` WHERE `program_st_id` = '$st_id'";
        $prg_inv_r = $conn->query($prg_inv);
		 
    
        while ($row_prg_inv = mysqli_fetch_array($prg_inv_r)) {
          
		$remain -= $row_prg_inv['program_invoice_amount'];
		}
        ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td class="<?php echo ($remain != 0) ? 'bg-danger text-white' : ''; ?>">
                    <a href="program_student_invoice.php?id=<?php echo $row['program_id']; ?>" style="text-decoration: none; color: #000000;">
                        <?php echo $row['program_student']; ?>
                    </a>
                </td>
                <td><?php echo $row['program_address']; ?></td>
                <td><?php echo $row['program_st_mobile']; ?></td>
                <td><?php echo $row['school_name']; ?></td>
				<td><?php echo $row['stage_name']; ?></td>
				<td><?php echo $row['program_time']; ?></td>

                <td class="<?php echo ($row['kurdi'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['kurdi'] == 1) ? '✓' : '✗'; ?></td>
                <td class="<?php echo ($row['englizy'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['englizy'] == 1) ? '✓' : '✗'; ?></td>
                <td class="<?php echo ($row['arabi'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['arabi'] == 1) ? '✓' : '✗'; ?></td>
                <td class="<?php echo ($row['birkary'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['birkary'] == 1) ? '✓' : '✗'; ?></td>
                <td class="<?php echo ($row['zanst'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['zanst'] == 1) ? '✓' : '✗'; ?></td>
                <td class="<?php echo ($row['komallayati'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['komallayati'] == 1) ? '✓' : '✗'; ?></td>
                <td class="<?php echo ($row['zindazany'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['zindazany'] == 1) ? '✓' : '✗'; ?></td>
                <td class="<?php echo ($row['kimya'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['kimya'] == 1) ? '✓' : '✗'; ?></td>
                <td class="<?php echo ($row['fizya'] == 1) ? 'bg-success text-white' : 'bg-danger text-white'; ?> text-center fs-4 fw-bold"><?php echo ($row['fizya'] == 1) ? '✓' : '✗'; ?></td>

                <td><?php echo number_format($amount); $total_amount += $amount; ?></td>
                <td><?php echo number_format($remain); $total_remain += $remain; ?></td>

                <td><a href="program_edit.php?id=<?php echo $row['program_id']; ?>" class="btn btn-primary btn-sm">گۆڕین</a></td>
                <td><a href="program_delete.php?id=<?php echo $row['program_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('ئایا دڵنیایت لە سڕینەوە؟')">سڕینەوە</a></td>
                <td>
                    <?php if ($remain == 0) { ?>
                        <button class="btn btn-sm btn-success" disabled>پارەدان</button>
                    <?php } else { ?>
                        <a href="program_payment.php?id=<?php echo $row['program_id']; ?>" class="btn btn-sm btn-warning">پارەدان</a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>

        <tr class="fw-bold">
            <td colspan="16" class="text-end">کۆی گشتی</td>
            <td><?php echo number_format($total_amount); ?></td>
            <td><?php echo number_format($total_remain); ?></td>
            <td colspan="3"></td>
        </tr>
        </tbody>
    </table>


</body>
</html>

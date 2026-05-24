<?php
require '../connection/conn.php';
require 'menu.php';

if (!isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$type = isset($_GET['type']) ? $conn->real_escape_string($_GET['type']) : 'all';
$from = isset($_GET['from']) ? $conn->real_escape_string($_GET['from']) : '';
$to   = isset($_GET['to']) ? $conn->real_escape_string($_GET['to']) : '';

$date_filter = "";

if (!empty($from) && !empty($to)) {
    $date_filter = " AND date BETWEEN '$from' AND '$to'";
} elseif (!empty($from)) {
    $date_filter = " AND date >= '$from'";
} elseif (!empty($to)) {
    $date_filter = " AND date <= '$to'";
}

$where = "";

if ($type !== 'all') {
    $where = "WHERE source = '$type'";
}

$where .= (!empty($date_filter)) 
    ? (empty($where) ? 'WHERE 1=1' : '') . $date_filter 
    : '';

$sql = "
    SELECT * FROM (
        SELECT 
            ginv.general_invoice_id AS id,
            ginv.general_st_id AS student_id,
            g.general_student AS student_name,
            ginv.invoice_amount AS amount,
            ginv.general_invoice_number AS invoice_number,
            ginv.date AS date,
            'general' AS source
        FROM general_invoice ginv
        JOIN general g ON g.general_id = ginv.general_st_id

        UNION ALL

        SELECT 
            pinv.program_invoice_id AS id,
            pinv.program_st_id AS student_id,
            p.program_student AS student_name,
            pinv.program_invoice_amount AS amount,
            pinv.program_invoice_number AS invoice_number,
            pinv.date AS date,
            'program' AS source
        FROM program_invoice pinv
        JOIN programed p ON p.program_id = pinv.program_st_id
    ) AS all_payments
    $where
    ORDER BY date DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مێژووی پارەدان</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3 class="mb-4 text-center">💳 مێژووی پارەدان</h3>

    <form method="get" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="type" class="form-label">جۆری پارەدان</label>
            <select name="type" id="type" class="form-select">
                <option value="all" <?php if ($type == 'all') echo 'selected'; ?>>هەموو</option>
                <option value="program" <?php if ($type == 'program') echo 'selected'; ?>>پڕۆگرامی قووتابخانە</option>
                <option value="general" <?php if ($type == 'general') echo 'selected'; ?>>گشتی</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="from" class="form-label">لە ڕێکەوتی</label>
            <input type="date" name="from" id="from" value="<?php echo htmlspecialchars($from); ?>" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="to" class="form-label">تا ڕێکەوتی</label>
            <input type="date" name="to" id="to" value="<?php echo htmlspecialchars($to); ?>" class="form-control">
        </div>
        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-primary w-100">📊 پیشاندان</button>
        </div>
		<div class="col-md-3 align-self-end">
           <a href="payments.php" class="btn btn-secondary w-100"> لابردنی فلتەر</a>
        </div>
    </form>

    <div class="card shadow-sm p-4">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>🧾 ژمارەی وەسڵ</th>
                    <th>👤 ناوی قوتابی</th>
                    <th>💵 بڕ</th>
                    <th>📅 ڕێکەوت</th>
                    <th>🏷️ جۆر</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $count = 1;
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . $count++ . '</td>';
                    echo '<td>' . htmlspecialchars($row['invoice_number']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                    echo '<td>' . number_format($row['amount']) . ' دینار</td>';
                    echo '<td>' . htmlspecialchars($row['date']) . '</td>';
                    echo '<td>' . ($row['source'] === 'program' ? 'پڕۆگرامی قووتابخانە' : 'گشتی') . '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6">هیچ زانیاریەک نەدۆزرایەوە</td></tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

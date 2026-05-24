<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select = "SELECT * FROM `programed` WHERE `program_id` = '$id'";
    $result = $conn->query($select);
    $row = mysqli_fetch_array($result);
}

$schools = $conn->query("SELECT * FROM school");
$stages = $conn->query("SELECT * FROM stage");

if (isset($_POST['update'])) {
    $student = $_POST['program_student'];
    $address = $_POST['program_address'];
	$mobile = $_POST['program_st_mobile'];
   $stage = $_POST['program_stage'];

    if ($_POST['general_school'] === 'add_new' && !empty($_POST['new_school'])) {
        $newSchoolName = $_POST['new_school'];
        $conn->query("INSERT INTO school (school_name) VALUES ('$newSchoolName')");
        $school = $conn->insert_id;
    } else {
        $school = $_POST['general_school'];
    }

    $kurdi = isset($_POST['kurdi']) ? 1 : 0;
	$englizy = isset($_POST['englizy']) ? 1 : 0;
	$arabi = isset($_POST['arabi']) ? 1 : 0;
	$birkary = isset($_POST['birkary']) ? 1 : 0;
	$zanst = isset($_POST['zanst']) ? 1 : 0;
	$komallayati = isset($_POST['komallayati']) ? 1 : 0;
	$zindazany = isset($_POST['zindazany']) ? 1 : 0;
	$kimya = isset($_POST['kimya']) ? 1 : 0;
	$fizya = isset($_POST['fizya']) ? 1 : 0;



    $amount = $_POST['program_amount'];
    

    $update = "UPDATE `programed` SET
		`program_student`='$student',
		`program_address`='$address',
		`program_st_mobile`='$mobile',
		`program_school`='$school',
		`program_stage`='$stage',
		`kurdi`='$kurdi',
		`englizy`='$englizy',
		`arabi`='$arabi',
		`birkary`='$birkary',
		`zanst`='$zanst',
		`komallayati`='$komallayati',
		`zindazany`='$zindazany',
		`kimya`='$kimya',
		`fizya`='$fizya',
		`program_amount`='$amount'
		WHERE program_id='$id'";


    $conn->query($update);
  echo "<script>window.location.href='program_list.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دەستکاری خولی وانە</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3 dir="rtl">دەستکاری خولی وانە</h3>
    <form method="post">

        <div class="mb-2">
            <label>قووتابی</label>
            <input type="text" name="program_student" class="form-control" required value="<?php echo htmlspecialchars($row['program_student']); ?>">
        </div>

        <div class="mb-2">
            <label>ناونیشان</label>
            <input type="text" name="program_address" class="form-control" required value="<?php echo htmlspecialchars($row['program_address']); ?>">
        </div>
		 <div class="mb-2">
            <label>ژمارەی مۆبایل</label>
            <input type="text" name="program_st_mobile" class="form-control" required value="<?php echo htmlspecialchars($row['program_st_mobile']); ?>">
        </div>

        <div class="mb-2">
            <label>پلە</label>
            <select name="program_stage" class="form-control" required>
                <option value="">پلە هەڵبژێرە</option>
                <?php 
                mysqli_data_seek($stages, 0); // reset pointer
                while ($stage = mysqli_fetch_array($stages)) { ?>
                    <option value="<?php echo $stage['stage_id']; ?>" <?php if ($stage['stage_id'] == $row['program_stage']) echo 'selected'; ?>>
                        <?php echo $stage['stage_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-2">
            <label>قوتابخانەکان</label>
            <select name="general_school" id="general_school" class="form-control">
                <option value="">قوتابخانە هەڵبژێرە</option>
                <?php 
                mysqli_data_seek($schools, 0); 
                while ($school = mysqli_fetch_array($schools)) { ?>
                    <option value="<?php echo $school['school_id']; ?>" <?php if ($school['school_id'] == $row['program_school']) echo 'selected'; ?>>
                        <?php echo $school['school_name']; ?>
                    </option>
                <?php } ?>
                <option value="add_new">+ زیادکردنی قوتابخانەیەکی نوێ</option>
            </select>
        </div>

        <div class="mb-2" id="new_school_div" style="display: none;">
            <label>ناوی قوتابخانەی نوێ</label>
            <input type="text" name="new_school" class="form-control">
        </div>

        <script>
            document.getElementById('general_school').addEventListener('change', function () {
                var newSchoolDiv = document.getElementById('new_school_div');
                if (this.value === 'add_new') {
                    newSchoolDiv.style.display = 'block';
                } else {
                    newSchoolDiv.style.display = 'none';
                }
            });
           
            window.onload = function () {
                var sel = document.getElementById('general_school');
                if (sel.value === 'add_new') {
                    document.getElementById('new_school_div').style.display = 'block';
                }
            }
        </script>

        <hr>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="kurdi" id="kurdi" value="1" <?php if ($row['kurdi']) echo 'checked'; ?>>
			<label for="kurdi" class="form-check-label">کوردی</label>
		</div>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="englizy" id="englizy" value="1" <?php if ($row['englizy']) echo 'checked'; ?>>
			<label for="englizy" class="form-check-label">ئینگلیزی</label>
		</div>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="arabi" id="arabi" value="1" <?php if ($row['arabi']) echo 'checked'; ?>>
			<label for="arabi" class="form-check-label">عەرەبی</label>
		</div>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="birkary" id="birkary" value="1" <?php if ($row['birkary']) echo 'checked'; ?>>
			<label for="birkary" class="form-check-label">بیرکاری</label>
		</div>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="zanst" id="zanst" value="1" <?php if ($row['zanst']) echo 'checked'; ?>>
			<label for="zanst" class="form-check-label">زانستی</label>
		</div>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="komallayati" id="komallayati" value="1" <?php if ($row['komallayati']) echo 'checked'; ?>>
			<label for="komallayati" class="form-check-label">کۆمەڵایەتی</label>
		</div>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="zindazany" id="zindazany" value="1" <?php if ($row['zindazany']) echo 'checked'; ?>>
			<label for="zindazany" class="form-check-label">زیندەزانی</label>
		</div>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="kimya" id="kimya" value="1" <?php if ($row['kimya']) echo 'checked'; ?>>
			<label for="kimya" class="form-check-label">کیمیا</label>
		</div>

		<div class="form-check mb-2">
			<input type="checkbox" class="form-check-input" name="fizya" id="fizya" value="1" <?php if ($row['fizya']) echo 'checked'; ?>>
			<label for="fizya" class="form-check-label">فیزیا</label>
		</div>



        <div class="mb-2">
            <label>بڕی پارە</label>
            <input type="text" name="program_amount" class="form-control" required value="<?php echo htmlspecialchars($row['program_amount']); ?>">
        </div>

        <input type="submit" name="update" value="نوێکردنەوە" class="btn btn-primary">
        <a href="program_list.php" class="btn btn-secondary">ڕەتکردنەوە</a>
    </form>
</div>
</body>
</html>

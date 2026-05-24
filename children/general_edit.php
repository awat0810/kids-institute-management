<?php
require '../connection/conn.php';
session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select = "SELECT * FROM `general` WHERE `general_id` = '$id'";
    $result = $conn->query($select);
    $row = mysqli_fetch_array($result);
}


if (isset($_POST['update'])) {
    $student = $_POST['general_student'];
    $address = $_POST['general_address'];
	$mobile = $_POST['general_st_mobile'];
	$amount = $_POST['general_amount'];

	
    $age = $_POST['general_student_age'];
   
	  
	if ($_POST['general_school'] === 'add_new' && !empty($_POST['new_school'])) {
		$newSchoolName = $_POST['new_school'];
		$insertSchool = "INSERT INTO school (school_name) VALUES ('$newSchoolName')";
		$conn->query($insertSchool);

		
		$school_id = $conn->insert_id;
	} else {
		$school_id = $_POST['general_school'];
	}


    $kurdi = isset($_POST['kurdi']) ? 1 : 0;
    $arabi = isset($_POST['arabi']) ? 1 : 0;
    $englizy = isset($_POST['englizy']) ? 1 : 0;
    $quran = isset($_POST['quran']) ? 1 : 0;
    $computer = isset($_POST['computer']) ? 1 : 0;
    $turkey = isset($_POST['turkey']) ? 1 : 0;
    $math = isset($_POST['math']) ? 1 : 0;
	

   

    $update = "UPDATE general SET 
        general_student='$student',
        general_address='$address',
		general_st_mobile='$mobile',
        general_student_age='$age',
        general_school='$school_id',
        kurdi='$kurdi',
        arabi='$arabi',
        englizy='$englizy',
        quran='$quran',
        computer='$computer',
        turkey='$turkey',
        math='$math',
		general_amount ='$amount'
        
        WHERE general_id='$id'";

    $conn->query($update);
    echo "<script>window.location.href='general_list.php';</script>";
}


$school = "SELECT * FROM school";
$school_r = $conn->query($school);
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دەستکاری کۆرسی گشتی</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4" >
    <h3 dir="rtl">دەستکاری کۆرسی گشتی</h3>
    <form method="post">
        <div class="mb-2">
            <label>ناوی خوێندکار</label>
            <input type="text" name="general_student" class="form-control" required value="<?php echo $row['general_student']; ?>">
        </div>
        <div class="mb-2">
            <label>ناونیشان</label>
            <input type="text" name="general_address" class="form-control" required value="<?php echo $row['general_address']; ?>">
        </div>
		<div class="mb-2">
            <label>ژمارە مۆبایل</label>
            <input type="text" name="general_st_mobile" class="form-control" required value="<?php echo $row['general_st_mobile']; ?>">
        </div>
        <div class="mb-2">
            <label>تەمەنی خوێندکار</label>
            <input type="number" name="general_student_age" class="form-control" required value="<?php echo $row['general_student_age']; ?>">
        </div>
		
		 <div class="mb-2">
            <label>قۆناغەکان</label>
            <select name="stage" id="stage" class="form-control">
                <option value="<?php echo $row['stage'];?>"><?php echo $row['stage'];?></option>
                <?php $i = 1; while ($i < 10) { ?>
				
                    <option value="<?php echo $i;?>">
                        <?php echo $i;?>
                    </option>
                <?php $i++;} ?>
               
            </select>
        </div>
		
        <div class="mb-2">
            <label>قوتابخانەکان</label>
            <select name="general_school" class="form-control" id="school_select">
                <option value="">قوتابخانە هەڵبژێرە</option>
                <?php while ($school_row = mysqli_fetch_array($school_r)) { ?>
                    <option value="<?php echo $school_row['school_id']; ?>"
                        <?php if ($school_row['school_id'] == $row['general_school']) echo 'selected'; ?>>
                        <?php echo $school_row['school_name']; ?>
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
            document.getElementById('school_select').addEventListener('change', function () {
                var newSchoolDiv = document.getElementById('new_school_div');
                if (this.value === 'add_new') {
                    newSchoolDiv.style.display = 'block';
                } else {
                    newSchoolDiv.style.display = 'none';
                }
            });
        </script>
        <hr>

        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="kurdi" value="1" id="kurdi" <?php if($row['kurdi']) echo 'checked'; ?>>
            <label class="form-check-label" for="kurdi">خ.ن.کوردی</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="arabi" value="1" id="arabi" <?php if($row['arabi']) echo 'checked'; ?>>
            <label class="form-check-label" for="arabi">زمانی عەرەبی</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="englizy" value="1" id="englizy" <?php if($row['englizy']) echo 'checked'; ?>>
            <label class="form-check-label" for="englizy">زمانی ئینگلیزی</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="quran" value="1" id="quran" <?php if($row['quran']) echo 'checked'; ?>>
            <label class="form-check-label" for="quran">قورئان</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="computer" value="1" id="computer" <?php if($row['computer']) echo 'checked'; ?>>
            <label class="form-check-label" for="computer">کۆمپیوتەر</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="turkey" value="1" id="turkey" <?php if($row['turkey']) echo 'checked'; ?>>
            <label class="form-check-label" for="turkey">زمانی تورکی</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="math" value="1" id="math" <?php if($row['math']) echo 'checked'; ?>>
            <label class="form-check-label" for="math">بنچینەکانی بیرکاری</label>
        </div>
	   <div class="mb-2">
            <label>بڕی پارە</label>
            <input type="text" name="general_amount" class="form-control" required value="<?php echo htmlspecialchars($row['general_amount']); ?>">
        </div>

        <input type="submit" name="update" value="نوێکردنەوە" class="btn btn-primary">
        <a href="general_list.php" class="btn btn-secondary">ڕەتکردنەوە</a>
    </form>
</div>
</body>
</html>

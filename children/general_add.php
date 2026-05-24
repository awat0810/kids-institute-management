<?php
  require '../connection/conn.php';
  session_start();

if (!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}
  
  
  $schools = $conn->query("SELECT school_id, school_name FROM school");
  
  
if (isset($_POST['add'])) {
  

    $student = $_POST['general_student'];
    $address = $_POST['general_address'];
	$mobile = $_POST['general_st_mobile'];
    $age = $_POST['general_student_age'];
	$stage = $_POST['stage'];	
        if ($_POST['general_school'] === 'add_new' && !empty($_POST['new_school'])) {
        $newSchoolName = $_POST['new_school'];
        $insertSchool = "INSERT INTO school (school_name) VALUES ('$newSchoolName')";
        $conn->query($insertSchool);
        $school = $conn->insert_id; 
		} else {
			$school = $_POST['general_school'];
		}
	
    $kurdi = isset($_POST['kurdi']) ? 1 : 0;
	$arabi = isset($_POST['arabi']) ? 1 : 0;
	$englizy = isset($_POST['englizy']) ? 1 : 0;
	$quran = isset($_POST['quran']) ? 1 : 0;
	$computer = isset($_POST['computer']) ? 1 : 0;
	$turkey = isset($_POST['turkey']) ? 1 : 0;
	$math = isset($_POST['math']) ? 1 : 0;

    $amount = $_POST['general_amount'];
	$time = new DateTime("now", new DateTimeZone('Asia/Baghdad'));
	$currentDate = $time->format('Y-m-d');

   

  $insert = "INSERT INTO general (
        general_student, general_address, general_st_mobile, general_student_age, general_school,stage,general_time,
        kurdi, arabi, englizy, quran, computer, turkey, math,
        general_amount
    ) VALUES (
        '$student', '$address', '$mobile', '$age', '$school','$stage','$currentDate',
        '$kurdi', '$arabi', '$englizy', '$quran', '$computer', '$turkey', '$math',
        '$amount'
    )";
	echo $insert;
    $conn->query($insert);
    echo "<script>window.location.href='general_list.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>زیادکردنی کۆرسی گشتی</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3 dir="rtl">زیادکردنی کۆرسی گشتی</h3>
    <form method="post">
        <div class="mb-2" >
            <label>ناوی خوێندکار</label>
            <input type="text" name="general_student" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>ناونیشان</label>
            <input type="text" name="general_address" class="form-control" required>
        </div> 
		<div class="mb-2">
            <label>ژمارە مۆبایل</label>
            <input type="text" name="general_st_mobile" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>تەمەنی خوێندکار</label>
            <input type="number" name="general_student_age" class="form-control" required>
        </div>
		
		  <div class="mb-2">
            <label>قۆناغەکان</label>
            <select name="stage" id="stage" class="form-control">
                <option value="">قۆناغەکان هەڵبژێرە</option>
                <?php $i = 1; while ($i < 10) { ?>
                    <option value="<?php echo $i;?>">
                        <?php echo $i;?>
                    </option>
                <?php $i++;} ?>
               
            </select>
        </div>

	  
        <div class="mb-2">
            <label>قوتابخانەکان</label>
            <select name="general_school" id="general_school" class="form-control">
                <option value="">قوتابخانە هەڵبژێرە</option>
                <?php while ($school = mysqli_fetch_array($schools)) { ?>
                    <option value="<?php echo $school['school_id']; ?>">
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
        </script>

        <hr>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="kurdi" value="1" id="kurdi">
            <label class="form-check-label" for="kurdi">خ.ن.کوردی</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="arabi" value="1" id="arabi">
            <label class="form-check-label" for="arabi">زمانی عەرەبی</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="englizy" value="1" id="englizy">
            <label class="form-check-label" for="englizy">زمانی ئینگلیزی</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="quran" value="1" id="quran">
            <label class="form-check-label" for="quran">قورئان</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="computer" value="1" id="computer">
            <label class="form-check-label" for="computer">کۆمپیوتەر</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="turkey" value="1" id="turkey">
            <label class="form-check-label" for="turkey">زمانی تورکی</label>
        </div>
        <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" name="math" value="1" id="math">
            <label class="form-check-label" for="math">بنچینەکانی بیرکاری</label>
        </div>

        <div class="mb-2">
            <label>کۆی پارە</label>
            <input type="number" name="general_amount" class="form-control" required>
        </div>
      
        <input type="submit" name="add" value="زیادکردن" class="btn btn-primary">
        <a href="general_list.php" class="btn btn-secondary">ڕەتکردنەوە</a>
    </form>
</div>
</body>
</html>

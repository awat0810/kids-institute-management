<?php 

require '../connection/conn.php';
session_start();

if(!isset($_SESSION['admin_id'])) {

	 echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>


<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
  
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
   
	<div class="container">
		 <?php if($_SESSION['admin_position'] == 2) {?>
        <a class="navbar-brand" href="admin_list.php">بەڕێوبەرایەتی پەیمانگا</a>
		 <?php }?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="menu.php">🏠 سەرەکی</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="program_list.php">📘 پڕۆگرامی قووتابخانە</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="general_list.php">📗 گشتی</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="payments.php">💵 پارەدان</a>
                </li>
				  <li class="nav-item">
                    <a class="nav-link" href="school_list.php">🏫 قووتابخانەکان</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="stage_list.php">قۆناغەکان</a>
                </li>
				
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">🚪 چوونەدەرەوە</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4">بەخێربێن بۆ سیستەمی بەڕێوەبردن</h2>

    <p class="text-center text-muted">پەیمانگای فێرخواز </p>
</div>



</body>
</html>

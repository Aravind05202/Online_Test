<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Online Exam</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="#" rel="icon">
  <link href="#" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Vesperr - v4.9.1
  * Template URL: https://bootstrapmade.com/vesperr-free-bootstrap-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>


<style>
  #example1 {
  border: 1px solid;
  padding: 20px;
  border-radius: 10px;
  border: 2px solid #eceef1;
  background: white;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
  
}
body {
       /* background-color: #f7f7f7;
       background-image: url('images/blue_bg.jpg'); */
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }
    .navbar .getstarted, .navbar .getstarted:focus {
  background: #e64a4a;
    }
  table, th, td {
	border: 3px groove;
	border-radius: 5px;
        border-collapse: separate;
    }
  th {
	background-color: skyblue;
	text-align: justify;
   }
  td {
	text-align: justify;
   }
  .roles{
	text-align: justify;
   }
   .merged-cell {
        border: none;
        background: none;
        }

</style>

<?php 
session_start();
include('db_connect/online_test_json_angular_db_connect.php');

if(isset($_POST['submit'])) {
    // Get the values from the form
    $class_id = $_POST['class_id'];
    $subject_id = $_POST['subject_id'];
    $organization_id = $_POST['organization_id'];

    // Modified SQL query to directly use the given values
    $sql = "SELECT qi.pk_question_id, qi.question_name, qi.question_type,
            GROUP_CONCAT(CONCAT(ai.pk_answer_id, '::::: ', ai.answers) SEPARATOR ', ') AS options
            FROM question_info_v_two qi
            JOIN answer_info_v_two ai ON qi.pk_question_id = ai.fk_question_id AND qi.fk_org_id = ai.fk_org_id  
            WHERE qi.question_status = 'A' 
            AND ai.answer_status = 'A' 
            AND qi.fk_class_id='$class_id'
            AND qi.fk_subject_id='$subject_id'
            AND qi.fk_org_id IN (SELECT user_org_id FROM user_info WHERE user_org_id = '$organization_id')
            GROUP BY qi.pk_question_id";

    $result = mysqli_query($conn, $sql);
	$json_array = array();
	while($row = mysqli_fetch_assoc($result))
{
    $json_array[] = $row;
}

    echo "<script>location.href='start_test.php'</script>";
   }
?>
</html>
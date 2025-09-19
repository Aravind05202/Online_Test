<?php session_start();
if(isset($_SESSION['login_admin_user_email']))
{
include('db_connect/online_test_json_angular_db_connect.php');
if(isset($_POST['submit']))
{
$class_id=$_POST['class_id'];
$organization_id=$_POST['organization_id'];
$subject_id=$_POST['subject_id'];
$chapter_name=$_POST['chapter_name'];


$chapter_uid = uniqid();

$sql = "INSERT INTO chapter_info (pk_chapter_id, fk_org_id, fk_class_id, fk_subject_id, chapter_name) VALUES('$chapter_uid', '$organization_id', '$class_id', '$subject_id', '$chapter_name')";
//echo $sql;
if($conn->query($sql) === TRUE)
{
    echo "<script>alert('Chapter added Successfully!')</script>";
    echo "<h1>Re-directing...Please wait...!</h1>";
    echo "<script>location.href='add_chapter.php'</script>";
}
else {
    echo "<script>alert('Data failed to update')</script>";
    echo "<h1>Re-directing...Please wait...!</h1>";
    echo "<script>location.href='add_chapter.php'</script>";
    //echo $conn->error;
}

}
}
else {
    echo "<h1>Redirecting...Please Wait..!</h1>";
    echo "<script> alert('Please Login..!')</script>";
    echo "<script> location.href='index.html'</script>";
}
?>
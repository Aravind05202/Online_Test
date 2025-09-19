<?php
include('db_connect/online_test_json_angular_db_connect.php');
session_start();

if(isset($_POST['class_id'])) {
    $class_id = $_POST['class_id'];
    $email = $_SESSION['login_admin_user_email'];

    $sql = "SELECT * FROM subject_info 
            WHERE fk_class_id = '$class_id'
            AND (
                fk_org_id IN (
                    SELECT user_org_id FROM user_info WHERE user_email = '$email' AND user_status='A'
                )
                OR fk_org_id IN (
                    SELECT pk_org_id FROM org_info WHERE org_updated_by = '$email' AND org_status='A'
                )
            )";

    $result = $conn->query($sql);

    echo '<option value="">-- Select Subject --</option>';
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<option value='{$row['pk_subject_id']}'>{$row['subject_name']}</option>";
        }
    } else {
        echo "<option value=''>No subjects found</option>";
    }
}
?>

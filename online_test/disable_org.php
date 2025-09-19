<?php
session_start();
include('db_connect/online_test_json_angular_db_connect.php');

if (isset($_POST['subject_id']) && isset($_POST['org_id']) && isset($_POST['class_id'])) {
    $subject_id = $_POST['subject_id'];
    $org_id = $_POST['org_id'];
    $class_id = $_POST['class_id'];

    // Update subject status to 'D' based on subject_id, org_id, and class_id
    $sql = "UPDATE subject_info 
            SET subject_status = 'D' 
            WHERE pk_subject_id = ? AND fk_org_id = ? AND fk_class_id = ?";

    $stmt = $conn->prepare($sql);

    // Use 's' for string binding instead of 'i'
    $stmt->bind_param("sss", $subject_id, $org_id, $class_id);

    if ($stmt->execute()) {
        echo "<script>alert('Subject disabled successfully!');</script>";
    } else {
        echo "<script>alert('Failed to disable subject.');</script>";
    }

    $stmt->close();
    $conn->close();

    // Redirect back to the previous page
    echo "<script>location.href='inactive_question.php';</script>";
} else {
    echo "<script>alert('Invalid request.'); location.href='inactive_question.php';</script>";
}
?>

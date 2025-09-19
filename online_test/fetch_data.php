<?php
include 'db_connection.php'; // Include your DB connection

if (isset($_POST['org_id'])) {
    // Fetch classes based on organization ID
    $org_id = $_POST['org_id'];

    $sql = "SELECT * FROM class_info WHERE fk_org_id = '$org_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo '<option value="">Select Class</option>';
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['pk_class_id'].'">'.$row['class_name'].'</option>';
        }
    } else {
        echo '<option value="">No classes available</option>';
    }
}

if (isset($_POST['class_id'])) {
    // Fetch subjects based on class ID
    $class_id = $_POST['class_id'];

    $sql = "SELECT * FROM subject_info WHERE fk_class_id = '$class_id' AND subject_status='A'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo '<option value="">Select Subject</option>';
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['pk_subject_id'].'">'.$row['subject_name'].'</option>';
        }
    } else {
        echo '<option value="">No subjects available</option>';
    }
}
?>

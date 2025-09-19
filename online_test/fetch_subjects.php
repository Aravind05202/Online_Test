<?php
// fetch_subjects.php
  include('db_connect/online_test_json_angular_db_connect.php');

if (isset($_POST['class_id'])) {
    $class_id = $_POST['class_id'];

    // Query to fetch subjects based on class_id
    $sql = "SELECT * FROM subject_info WHERE subject_status = 'A' AND fk_class_id = '$class_id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        echo '<option value="">Select a subject</option>'; // Default option
        while ($row = $result->fetch_assoc()) {
            $subject_id = $row['pk_subject_id'];
            $subject_name = $row['subject_name'];
            echo "<option value='$subject_id'>$subject_name</option>";
        }
    } else {
        echo '<option value="">No subjects found</option>';
    }
}
?>

<?php
// fetch_classes.php
  include('db_connect/online_test_json_angular_db_connect.php');

if (isset($_POST['organization_id'])) {
    $org_id = $_POST['organization_id'];

    $sql = "SELECT * FROM class_info WHERE fk_org_id = '$org_id' AND class_status = 'A'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        echo '<option value="">Select a class</option>'; // Default option
        while ($row = $result->fetch_assoc()) {
            $class_id = $row['pk_class_id'];
            $class_name = $row['class_name'];
            echo "<option value='$class_id'>$class_name</option>";
        }
    } else {
        echo '<option value="">No classes found</option>';
    }
}
?>

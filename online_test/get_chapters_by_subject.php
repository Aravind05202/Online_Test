<?php
include('db_connect/online_test_json_angular_db_connect.php');

if (isset($_POST['subject_id'])) {
    $subject_id = $_POST['subject_id'];

    $query = "SELECT * FROM chapter_info WHERE fk_subject_id = '$subject_id' AND chapter_status = 'A'";
    $result = $conn->query($query);

    echo '<option value="">-- Select Chapter --</option>';
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            echo "<option value='{$row['pk_chapter_id']}'>{$row['chapter_name']}</option>";
        }
    } else {
        echo "<option value=''>No Chapters Found</option>";
    }
}
?>

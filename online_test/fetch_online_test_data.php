<?php 
session_start();
include('db_connect/online_test_json_angular_db_connect.php');

// Check if organization_id is set in the session
if (isset($_SESSION['organization_id_for_fetch_exam'])) {
    $organization_id = $_SESSION['organization_id_for_fetch_exam'];
    $class_id = $_SESSION['class_id_for_fetch_exam'];
    $subject_id = $_SESSION['subject_id_for_fetch_exam'];
    $chapter_name = isset($_SESSION['chapter_name_for_fetch_exam']) ? $_SESSION['chapter_name_for_fetch_exam'] : ''; // Fetch chapter name from session

    // Determine if organization_id is an email or not
    if (filter_var($organization_id, FILTER_VALIDATE_EMAIL)) {
        // If it's an email, use it in the query
        $sql = "SELECT qi.pk_question_id, qi.question_name, qi.question_type, 
                       GROUP_CONCAT(CONCAT(ai.pk_answer_id, '::::: ', ai.answers) SEPARATOR ', ') AS options  
                FROM question_info_v_two qi
                JOIN answer_info_v_two ai ON qi.pk_question_id = ai.fk_question_id AND qi.fk_org_id = ai.fk_org_id  
                WHERE qi.question_status = 'A' 
                AND ai.answer_status = 'A' 
                AND qi.fk_class_id = '$class_id' 
                AND qi.fk_subject_id = '$subject_id' 
                AND qi.fk_org_id IN (SELECT user_org_id FROM user_info WHERE user_email = '$organization_id')
                GROUP BY qi.pk_question_id";
    } else if (!empty($chapter_name)) {
        // If chapter name is provided, fetch questions for that chapter
        $sql = "SELECT qi.pk_question_id, qi.question_name, qi.question_type, 
                       GROUP_CONCAT(CONCAT(ai.pk_answer_id, '::::: ', ai.answers) SEPARATOR ', ') AS options  
                FROM question_info_v_two qi
                JOIN answer_info_v_two ai ON qi.pk_question_id = ai.fk_question_id AND qi.fk_org_id = ai.fk_org_id				
                WHERE qi.question_status = 'A' 
                AND ai.answer_status = 'A' 
                AND qi.fk_class_id = '$class_id' 
                AND qi.fk_subject_id = '$subject_id' 
                AND qi.fk_chapter_id = '$chapter_name'
                AND qi.fk_org_id = '$organization_id'
                GROUP BY qi.pk_question_id";
    } else {
        // If it's not an email and no chapter name is provided, use the organization ID directly
        $sql = "SELECT qi.pk_question_id, qi.question_name, qi.question_type, 
                       GROUP_CONCAT(CONCAT(ai.pk_answer_id, '::::: ', ai.answers) SEPARATOR ', ') AS options  
                FROM question_info_v_two qi
                JOIN answer_info_v_two ai ON qi.pk_question_id = ai.fk_question_id AND qi.fk_org_id = ai.fk_org_id  
                WHERE qi.question_status = 'A' 
                AND ai.answer_status = 'A' 
                AND qi.fk_class_id = '$class_id' 
                AND qi.fk_subject_id = '$subject_id' 
                AND qi.fk_org_id = '$organization_id'
                GROUP BY qi.pk_question_id";
    }
} else {
    // If organization_id is not set, use the session-stored email for the query
    $sql = "SELECT qi.pk_question_id, qi.question_name, qi.question_type, 
                   GROUP_CONCAT(CONCAT(ai.pk_answer_id, '::::: ', ai.answers) SEPARATOR ', ') AS options  
            FROM question_info_v_two qi
            JOIN answer_info_v_two ai ON qi.pk_question_id = ai.fk_question_id AND qi.fk_org_id = ai.fk_org_id  
            WHERE qi.question_status = 'A' 
            AND ai.answer_status = 'A' 
            AND qi.fk_class_id = '$_SESSION[class_id_for_fetch_exam]' 
            AND qi.fk_subject_id = '$_SESSION[subject_id_for_fetch_exam]' 
            AND qi.fk_org_id IN (SELECT user_org_id FROM user_info WHERE user_email = '$_SESSION[login_admin_user_email]')
            GROUP BY qi.pk_question_id";
}

// Execute the query
$result = mysqli_query($conn, $sql);
$json_array = array();

while($row = mysqli_fetch_assoc($result)) {
    $json_array[] = $row;
}

// Output the JSON-encoded array
echo json_encode($json_array);
?>
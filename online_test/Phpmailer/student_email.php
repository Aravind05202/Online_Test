<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
include('../db_connect/online_test_json_angular_db_connect.php');

$status = '';

if (
    isset($_SESSION['login_admin_user_email']) &&
    isset($_SESSION['total_marks_for_mark_calculation']) &&
    isset($_SESSION['total_questions_for_mark_calculation']) &&
    isset($_SESSION['exam_session_uid_for_calculating_mark'])
) {
    $studentEmail = $_SESSION['login_admin_user_email'];
    $studentName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Student';
    $examTitle = "Online Test";
    $score = $_SESSION['total_marks_for_mark_calculation'];
    $total = $_SESSION['total_questions_for_mark_calculation'];
    $examSessionId = $_SESSION['exam_session_uid_for_calculating_mark'];

    // Fetch question and answer details
    $questions = [];
    $sql =  "SELECT 
            qi.question_name, 
            ai.answers AS your_answer, 
            ai.correct_answer, 
            ca.answers AS answers
         FROM exam_info ei
         JOIN question_info_v_two qi ON ei.fk_question_id = qi.pk_question_id
         JOIN answer_info_v_two ai ON ei.fk_user_selected_answer_id = ai.pk_answer_id
         JOIN answer_info_v_two ca ON ca.fk_question_id = ei.fk_question_id AND ca.correct_answer = 'Yes'
         WHERE ei.exam_session_id = '$examSessionId'";

    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $questions[] = [
                'question' => $row['question_name'],
                'your_answer' => $row['your_answer'],
				'correct_answer' => $row['answers'],
                'correct' => $row['correct_answer'] === 'Yes' ? true : false
            ];
        }
    }

    // Build email body
	$body .= "<hr><h3>Question Details:</h3>";
	$body .= "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%; font-family: Arial, sans-serif;'>
				<thead>
					<tr style='background-color: #f2f2f2;'>
						<th>Question</th>
						<th>Your Answer</th>
						<th>Status</th>
						<th>correct answer</th>
					</tr>
				</thead>
				<tbody>";

	foreach ($questions as $q) {
		$statusText = $q['correct'] ? "<span style='color:green'><b>Correct</b></span>" : "<span style='color:red'><b>Incorrect</b></span>";
		$body .= "<tr>
					<td>{$q['question']}</td>
					<td>{$q['your_answer']}</td>
					<td>$statusText</td>
					<td>{$q['correct_answer']}</td>
				  </tr>";
	}

	$body .= "</tbody></table>";
	$body .= "<h3>Score Summary:</h3>";
	$body .= "<p style='font-size:16px;'>You scored <strong>$score</strong> out of <strong>$total</strong> questions.</p>";
	$body .= "<p>Thank you for participating!</p>";


    // Send email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'aravind11201004@gmail.com';
        $mail->Password   = 'sgiavgntpmiddkzo';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('aravind11201004@gmail.com', 'Data Design');
        $mail->addAddress($studentEmail, $studentName);
        $mail->isHTML(true);
        $mail->Subject = "Your Exam Results - $examTitle";
        $mail->Body    = $body;

        $mail->send();
        $status = 'success';
    } catch (Exception $e) {
        $status = 'fail';
    }
}

// Clear session
session_unset();
session_destroy();

// Redirect with mail status
header("Location: ../../index.html?mail_status=$status");
exit;
?>

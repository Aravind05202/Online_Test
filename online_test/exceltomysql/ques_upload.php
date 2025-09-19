<?php 
session_start(); 
if(isset($_SESSION['login_admin_user_email'])) {

    include('../db_connect/online_test_json_angular_db_connect.php');

    if (isset($_POST['submit'])) {

        require 'vendor/phpoffice/phpspreadsheet/src/PhpSpreadsheet/IOFactory.php';

        echo "check condition";

        if ($_FILES['file']['error'] == UPLOAD_ERR_OK) {
            echo "Coming in";
            $uploadFolder = 'uploads/';
            $destinationPath = $uploadFolder . basename($_FILES['file']['name']);

            if (move_uploaded_file($_FILES['file']['tmp_name'], $destinationPath)) {
                echo "File successfully uploaded.";
            } else {
                echo "File upload failed.";
            }

        } else {
            echo "No file uploaded.";
        }
        echo "checkpoint3";

        if (file_exists($destinationPath)) {
            try {

                require 'vendor/autoload.php';

                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($destinationPath);
                echo "checkpoint4";
                $sheet = $spreadsheet->getActiveSheet(); 
                echo "chechpoint5";

                // Debug: Display the header row of the spreadsheet
                $headerRow = $sheet->getRowIterator()->current();
                foreach ($headerRow->getCellIterator() as $cell) {
                    echo $cell->getValue() . ' | ';
                }
                echo "<br>";

                foreach ($sheet->getRowIterator() as $row) {
                    // Get question from the sheet
                    $question = $sheet->getCellByColumnAndRow(1, $row->getRowIndex())->getValue(); 

                    if (!empty($question)) {
                        // Insert question details once into question_info_v_two
                        $question_uid = uniqid(); 
                        $organization_id = $_POST['organization_id'];
                        $class_id = $_POST['class_id'];
                        $subject_id = $_POST['subject_id'];
                        $chapter_name = $_POST['chapter_name'];
                        $qtype = $_POST['qtype'];

                        // Insert the question only once in question_info_v_two table
                        $sql = "INSERT INTO question_info_v_two (pk_question_id, fk_org_id, fk_class_id, fk_subject_id, chapter_name, question_name, question_type, question_updated_by) 
                                VALUES ('$question_uid', '$organization_id', '$class_id', '$subject_id', '$chapter_name', '$question', '$qtype', '$_SESSION[login_admin_user_email]')";
                        $result = mysqli_query($conn, $sql);
                        if (!$result) {
                            die("Error inserting question: " . mysqli_error($conn));
                        }

                        // Process the next 4 rows for answers (assuming answers are in the next 4 rows for this question)
                        for ($i = 0; $i <= 4; $i++) {
                            $answer_uid = uniqid();
                            $answerRow = $row->getRowIndex() + $i;
                            $answer = $sheet->getCellByColumnAndRow(2, $answerRow)->getValue(); // Assuming answers are in the second column
                            $isChecked = $sheet->getCellByColumnAndRow(3, $answerRow)->getValue(); // Assuming correct answer is in the third column

                            if (!empty($answer)) {
                                // Insert answer into answer_info_v_two table
                                $sql2 = "INSERT INTO answer_info_v_two (pk_answer_id, fk_org_id, fk_class_id, fk_subject_id, fk_question_id, answers, correct_answer, answer_updated_by) 
                                         VALUES ('$answer_uid', '$organization_id', '$class_id', '$subject_id', '$question_uid', '$answer', '$isChecked', '$_SESSION[login_admin_user_email]')";
                                $result2 = mysqli_query($conn, $sql2);
                                if (!$result2) {
                                    die("Error inserting answer: " . mysqli_error($conn));
                                }
                            }
                        }

                        // Skip the next 4 rows (since we already processed them for answers)
                        $row = $sheet->getRowIterator($row->getRowIndex() + 4)->current();
                    }
                }

                mysqli_close($conn);
                unlink($destinationPath);
                echo "Loading...";
                echo "<script>alert('Data inserted successfully!')</script>";
                echo "<script>location.href='../add_question.php'</script>";

            } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
                echo 'Error loading spreadsheet: ', $e->getMessage();
            }

        } else {
            echo 'File not found: ', $destinationPath;
        }

    } else {
        echo "Loading...";
        echo "<script>alert('Error uploading file!')</script>";
    }
}
?>

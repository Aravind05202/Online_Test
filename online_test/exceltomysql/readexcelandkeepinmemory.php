<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_error = $file['error'];

    // Check if there are no errors
    if ($file_error === 0) {
        require 'php-excel-reader-2.21/Classes/PHPExcel.php'; // Include PHPExcel library

        $objReader = PHPExcel_IOFactory::createReaderForFile($file_tmp);
        $objReader->setReadDataOnly(true);
        $objPHPExcel = $objReader->load($file_tmp);

        $sheet = $objPHPExcel->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        echo '<table border="1">';
        for ($row = 1; $row <= $highestRow; $row++) {
            echo '<tr>';
            for ($col = 'A'; $col <= $highestColumn; $col++) {
                $cellValue = $sheet->getCell($col . $row)->getValue();
                echo '<td>' . $cellValue . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo 'File upload error.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Excel File</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="excel_file">
        <input type="submit" value="Upload">
    </form>
</body>
</html>

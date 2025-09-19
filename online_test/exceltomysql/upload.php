<?php session_start(); 
if(isset($_SESSION['login_admin_user_email']))
{
include('../db_connect/online_test_json_angular_db_connect.php');
if (isset($_POST['submit'])) {
    //require 'vendor/autoload.php';
    require 'vendor/phpoffice/phpspreadsheet/src/PhpSpreadsheet/IOFactory.php';
    //$conn = new mysqli('localhost', 'root', '', 'user_management');
    
   
    echo "check condition";
    //echo phpinfo();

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
        //$spreadsheet = \vendor\phpoffice\phpspreadsheet\src\PhpSpreadsheet\IOFactory::load($fileName);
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

            // Debug: Display the values in each row
        foreach ($row->getCellIterator() as $cell) {
            echo $cell->getValue() . ' | ';
        }
        echo "<br>";

            $org_uid = uniqid(); 
            $org_name = $sheet->getCellByColumnAndRow(1, $row->getRowIndex())->getValue(); 
            $org_email = $sheet->getCellByColumnAndRow(2, $row->getRowIndex())->getValue(); 
            $org_password = $sheet->getCellByColumnAndRow(3, $row->getRowIndex())->getValue(); 
            //$org_updated_by = $sheet->getCellByColumnAndRow(4, $row->getRowIndex())->getValue(); 
          
		  //$sql = "INSERT INTO contact (name, age) VALUES ('$name', '$age')";
            $sql = "INSERT INTO org_info (pk_org_id, org_name, org_email, org_password, org_updated_by) VALUES('$org_uid', '$org_name', '$org_email', '$org_password','$_SESSION[login_admin_user_email]')";
			//$sql = "INSERT INTO `usm_users`(`usm_user_org_id`, `usm_user_id`, `usm_user_name`, `usm_user_email`, `usm_user_password`, `usm_user_mobile`, `usm_user_state`, `usm_user_city`, `usm_user_address`, `usm_user_pincode`, `usm_user_geolocation`, `usm_user_profession`, `usm_user_speciallization`, `usm_user_role`, `usm_user_updated_by`) VALUES ('$usm_user_org_id','$usm_user_id','$usm_user_name','$usm_user_email','$usm_user_password','$usm_user_mobile','$usm_user_state','$usm_user_city','$usm_user_address','$usm_user_pincode','$usm_user_geolocation','$usm_user_profession','$usm_user_speciallization','$usm_user_role','$usm_user_updated_by')";
           //echo "printing sql";
            //echo $sql;
            $result = mysqli_query($conn, $sql);
            if (!$result) {
                die("Error: " . mysqli_error($conn));
            }
        }
        mysqli_close($conn);
        unlink($destinationPath);
        echo "Loading...";
        echo "<script>alert('Data inserted successfully!')</script>";
        echo "<script>location.href='../add_organization.php'</script>";
    } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
        echo 'Error loading spreadsheet: ', $e->getMessage();
    }

} else {
    echo 'File not found: ', $destinationPath;
}

    } else {
        echo "Loading...";
        echo "<script>alert('Error uploading file!')</script>";
        //echo "<script>location.href='index.html'</script>";
    }
}

?>
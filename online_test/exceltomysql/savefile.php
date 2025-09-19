<?php
if (isset($_FILES['file'])) {
    $uploadDir = __DIR__ . '/upload/';
    $uploadFile = $uploadDir . basename($_FILES['file']['name']);
    
    // Check for errors in the uploaded file
    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo "Error during file upload: " . $_FILES['file']['error'];
        exit;
    }

    if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) {
        echo "File successfully uploaded.";
    } else {
        echo "File upload failed. Please check the folder permissions.";
    }
} else {
    echo "No file uploaded.";
}
?>

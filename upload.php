<?php
require_once 'config.php';

if (isset($_POST['upload'])) {
    $image_name = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    $image_size = $_FILES['image']['size'];
    $image_error = $_FILES['image']['error'];
    
    // Get file extension
    $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    
    // Allowed extensions
    $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');
    
    // Validate file
    if ($image_error !== 0) {
        echo "<script>alert('Error uploading file!'); window.location='index.php';</script>";
        exit();
    }
    
    if (!in_array($ext, $allowed_ext)) {
        echo "<script>alert('Invalid image format! Only JPG, JPEG, PNG, GIF, and WEBP allowed.'); window.location='index.php';</script>";
        exit();
    }
    
    // Check file size (max 5MB)
    if ($image_size > 5242880) {
        echo "<script>alert('File too large! Maximum size is 5MB.'); window.location='index.php';</script>";
        exit();
    }
    
    // Create uploads directory if it doesn't exist
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }
    
    // Generate unique filename
    $new_name = uniqid('img_', true) . '.' . $ext;
    $image_path = 'uploads/' . $new_name;
    
    // Move uploaded file
    if (move_uploaded_file($image_temp, $image_path)) {
        // Insert into database
        $query = "INSERT INTO images (image_name, image_path) VALUES ('$new_name', '$image_path')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Image uploaded successfully!'); window.location='index.php';</script>";
        } else {
            // Delete uploaded file if database insert fails
            unlink($image_path);
            echo "<script>alert('Database error!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Failed to upload image!'); window.location='index.php';</script>";
    }
}
?>

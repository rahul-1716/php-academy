<?php
require_once 'config.php';

if (isset($_POST['delete'])) {
    $image_id = (int)$_POST['image_id'];
    $image_path = mysqli_real_escape_string($conn, $_POST['image_path']);
    
    // Delete from database
    $query = "DELETE FROM images WHERE id = $image_id";
    
    if (mysqli_query($conn, $query)) {
        // Delete physical file
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        echo "<script>alert('Image deleted successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Failed to delete image!'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
}
?>

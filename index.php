<?php
require_once 'config.php';

// Fetch all images from database
$query = "SELECT * FROM images ORDER BY uploaded_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Gallery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>📷 My Image Gallery</h1>
            <button class="upload-btn" onclick="document.getElementById('uploadForm').style.display='block'">
                + Upload Image
            </button>
        </header>

        <!-- Upload Form Modal -->
        <div id="uploadForm" class="upload-modal">
            <div class="upload-content">
                <span class="close-upload" onclick="document.getElementById('uploadForm').style.display='none'">&times;</span>
                <h2>Upload New Image</h2>
                <form action="upload.php" method="POST" enctype="multipart/form-data">
                    <input type="file" name="image" accept="image/*" required>
                    <button type="submit" name="upload" class="btn-submit">Upload</button>
                </form>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="gallery">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="gallery-item">
                        <img src="<?php echo $row['image_path']; ?>" 
                             alt="Gallery Image" 
                             onclick="openLightbox('<?php echo $row['image_path']; ?>', <?php echo $row['id']; ?>)">
                        <div class="overlay">
                            <form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this image?');">
                                <input type="hidden" name="image_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="image_path" value="<?php echo $row['image_path']; ?>">
                                <button type="submit" name="delete" class="delete-btn">🗑️ Delete</button>
                            </form>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="no-images">No images uploaded yet. Click "Upload Image" to get started!</p>';
            }
            ?>
        </div>

        <!-- Lightbox Modal -->
        <div id="lightbox" class="lightbox">
            <span class="close-lightbox" onclick="closeLightbox()">&times;</span>
            <img id="lightbox-img" src="" alt="Full Size Image">
            <form id="lightbox-delete-form" action="delete.php" method="POST" onsubmit="return confirm('Delete this image?');">
                <input type="hidden" name="image_id" id="lightbox-image-id">
                <input type="hidden" name="image_path" id="lightbox-image-path">
                <button type="submit" name="delete" class="lightbox-delete-btn">🗑️ Delete</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>

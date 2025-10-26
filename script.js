// Open lightbox with full-size image
function openLightbox(imagePath, imageId) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxImageId = document.getElementById('lightbox-image-id');
    const lightboxImagePath = document.getElementById('lightbox-image-path');
    
    lightbox.style.display = 'flex';
    lightboxImg.src = imagePath;
    lightboxImageId.value = imageId;
    lightboxImagePath.value = imagePath;
    
    // Prevent body scroll when lightbox is open
    document.body.style.overflow = 'hidden';
}

// Close lightbox
function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.style.display = 'none';
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

// Close lightbox when clicking outside the image
window.onclick = function(event) {
    const lightbox = document.getElementById('lightbox');
    if (event.target == lightbox) {
        closeLightbox();
    }
    
    const uploadModal = document.getElementById('uploadForm');
    if (event.target == uploadModal) {
        uploadModal.style.display = 'none';
    }
}

// Close lightbox with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLightbox();
        document.getElementById('uploadForm').style.display = 'none';
    }
});

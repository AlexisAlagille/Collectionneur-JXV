const imageInput = document.querySelector('.console-image-input');
const imageName = document.querySelector('.console-image-upload strong');
const imageStatus = document.querySelector('.console-image-upload__status');

if (imageInput && imageName && imageStatus) {
    imageInput.addEventListener('change', () => {
        const selectedImage = imageInput.files[0];

        if (selectedImage) {
            imageName.textContent = selectedImage.name;
            imageStatus.textContent = 'Image prête à être ajoutée';
        } else {
            imageName.textContent = 'Déposer une image ici';
            imageStatus.textContent = 'JPG, PNG ou WebP · 5 Mo max.';
        }
    });
}

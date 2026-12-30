const path = window.location.pathname;

if (path.includes('/post/new') || path.includes('/post/edit')) {
    const input = document.getElementById('image');
    const preview = document.getElementById('preview');
    const removeImageBtn = document.getElementById('remove_image_btn');
    const imageUrl = input?.dataset.imageUrl;
    const imageName = input?.dataset.imageName;
    let currentUrl = null;

    if (imageUrl) {
        fetch(imageUrl)
            .then((response) => {
                if (!response.ok) {
                    throw new Error(`Bild konnte nicht geladen werden: ${response.status}`);
                }
                return response.blob();
            })
            .then((blob) => {
                const file = new File([blob], imageName, { type: 'image/png' || blob.type });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;
            })
            .catch((error) => console.error(error));
    } else {
        preview.style.display = 'none';
    }

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) return;
        if (currentUrl) URL.revokeObjectURL(currentUrl);
        currentUrl = URL.createObjectURL(file);
        preview.src = currentUrl;
        preview.style.display = 'block';
    });

    removeImageBtn.addEventListener('click', () => {
        input.value = '';
        preview.style.display = 'none';
    });
}

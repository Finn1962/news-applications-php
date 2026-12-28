const input = document.getElementById('image');
const preview = document.getElementById('preview');
const removeImageBtn = document.getElementById('remove_image_btn');
const imageName = input?.dataset.imageName;
const imageUrl = input?.dataset.imageUrl;
let currentUrl = null;

if (input && preview) {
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
        });

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) return;

        if (currentUrl) URL.revokeObjectURL(currentUrl);
        currentUrl = URL.createObjectURL(file);
        preview.src = currentUrl;
        preview.style.display = 'block';
    });

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) return;

        if (currentUrl) URL.revokeObjectURL(currentUrl);
        currentUrl = URL.createObjectURL(file);
        preview.src = currentUrl;
        preview.style.display = 'block';
    });

    remove_image_btn.addEventListener('click', () => {
        input.value = '';
        preview.style.display = 'none';
    });
}

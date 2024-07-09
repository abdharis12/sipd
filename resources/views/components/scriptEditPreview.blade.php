<script>
    document.getElementById('lampiran').addEventListener('change', function() {
        const file = this.files[0];
        const previewContainer = document.getElementById('preview-container');

        // Kosongkan kontainer preview
        previewContainer.innerHTML = '';

        if (file) {
            const fileType = file.type;
            const reader = new FileReader();

            reader.onload = function(e) {
                if (fileType.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('img-fluid', 'img-thumbnail', 'mt-2');
                    previewContainer.appendChild(img);
                } else if (fileType === 'application/pdf') {
                    const iframe = document.createElement('iframe');
                    iframe.src = e.target.result;
                    iframe.width = '100%';
                    iframe.height = '500px';
                    previewContainer.appendChild(iframe);
                }
            };

            reader.readAsDataURL(file);
        }
    });
</script>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Downloading certificate</title>
</head>
<body>
    <p id="status">Preparing your JPG certificate…</p>
    <button id="download-again" type="button" hidden>Download JPG</button>
    <script>
        (() => {
            const image = new Image();
            image.onload = () => {
                const scale = 3;
                const canvas = document.createElement('canvas');
                canvas.width = image.naturalWidth * scale;
                canvas.height = image.naturalHeight * scale;
                const context = canvas.getContext('2d');
                context.fillStyle = '#fffdf8';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(image, 0, 0, canvas.width, canvas.height);
                canvas.toBlob((blob) => {
                    if (!blob) {
                        document.getElementById('status').textContent = 'The certificate could not be downloaded. Please try again.';
                        return;
                    }
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = @json($filename);
                    link.style.display = 'none';
                    document.body.appendChild(link);
                    link.click();
                    document.getElementById('status').textContent = 'Your certificate JPG has been downloaded.';
                    document.getElementById('download-again').hidden = false;
                    document.getElementById('download-again').onclick = () => link.click();
                }, 'image/jpeg', 0.95);
            };
            image.onerror = () => {
                document.getElementById('status').textContent = 'The certificate could not be rendered. Please try again.';
            };
            image.src = @json($svgDataUri);
        })();
    </script>
</body>
</html>

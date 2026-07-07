<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Certificate</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Verify Certificate</h1>
        <p class="subtitle">Upload a digital certificate to verify its authenticity.</p>
        
        <form id="verifyForm">
            <div class="drop-zone" id="dropZone">
                <svg viewBox="0 0 24 24">
                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                </svg>
                <span id="fileName">Drag and drop PDF here or click to browse</span>
                <input type="file" id="certificate" name="certificate" accept="application/pdf" required>
            </div>
            <button type="submit" id="submitBtn">Verify Document</button>
        </form>

        <div id="resultCard" class="result-card">
            <!-- Results injected via JS -->
        </div>

        <a href="dashboard.php" class="nav-link">Go to Issuance Dashboard &rarr;</a>
    </div>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('certificate');
        const fileNameSpan = document.getElementById('fileName');
        const form = document.getElementById('verifyForm');
        const resultCard = document.getElementById('resultCard');
        const submitBtn = document.getElementById('submitBtn');

        // Drag and drop effects
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.add('active'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.remove('active'), false);
        });

        dropZone.addEventListener('drop', (e) => {
            let dt = e.dataTransfer;
            let files = dt.files;
            fileInput.files = files;
            updateFileName();
        });

        fileInput.addEventListener('change', updateFileName);

        function updateFileName() {
            if (fileInput.files.length > 0) {
                fileNameSpan.textContent = fileInput.files[0].name;
            } else {
                fileNameSpan.textContent = 'Drag and drop PDF here or click to browse';
            }
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (fileInput.files.length === 0) return;

            submitBtn.textContent = 'Verifying...';
            submitBtn.disabled = true;
            resultCard.style.display = 'none';

            const formData = new FormData(form);

            try {
                const response = await fetch('verify_handler.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                resultCard.className = 'result-card ' + (data.status === 'success' ? 'success' : 'error');
                
                if (data.status === 'success') {
                    resultCard.innerHTML = `
                        <h3>✓ Authentic Document</h3>
                        <div class="result-item"><span>Student:</span> ${data.data.student_name}</div>
                        <div class="result-item"><span>Degree:</span> ${data.data.degree}</div>
                        <div class="result-item"><span>Issue Date:</span> ${data.data.issuance_date}</div>
                    `;
                } else {
                    resultCard.innerHTML = `
                        <h3>⚠️ Tamper Alert</h3>
                        <div class="result-item">${data.message || 'The document could not be verified or has been altered.'}</div>
                    `;
                }
                resultCard.style.display = 'block';
            } catch (error) {
                resultCard.className = 'result-card error';
                resultCard.innerHTML = `<h3>⚠️ Error</h3><div class="result-item">Failed to communicate with the server.</div>`;
                resultCard.style.display = 'block';
            } finally {
                submitBtn.textContent = 'Verify Document';
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>

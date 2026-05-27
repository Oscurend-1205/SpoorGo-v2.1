<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Verification - SpoorGo</title>
    <meta name="theme-color" content="#ff6b35">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --primary: #ff6b35; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background:#f5f5f5; }
        .app { max-width:480px; margin:0 auto; background:white; min-height:100vh; position:relative; box-shadow:0 0 40px rgba(0,0,0,0.1); }
        .header {
            height:200px;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.4)),
                        url('{{ asset('images/bukit.jpg') }}') center/cover;
            color:white; text-align:center; padding-top:60px; position:relative;
        }
        .content { padding:20px; margin-top:-50px; }
        .card {
            background:white; border-radius:20px; padding:30px 20px;
            box-shadow:0 8px 25px rgba(0,0,0,0.12); text-align:center;
            min-height: 400px;
        }
        .icon-box {
            width: 120px; height: 120px; background: #fff5f0; 
            border-radius: 50%; margin: 20px auto; 
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); font-size: 50px;
            border: 4px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn { 
            background:var(--primary); color:white; padding:16px; border-radius:50px;
            font-size:18px; font-weight:600; width:100%; border:none; margin-top:20px; 
            cursor:pointer; box-shadow: 0 4px 15px rgba(255,107,53,0.4);
        }
    </style>
</head>
<body>
<div class="app">

    <div class="header">
        <h2>Face Verification</h2>
        <p>Required before accessing the Dashboard</p>
    </div>

    <div class="content">
        <div class="card">
            
            <!-- Preview Container (Click to Upload) -->
            <div id="preview-container" onclick="triggerUpload()" style="display:none; position:relative; margin-bottom:20px; cursor:pointer; border-radius:12px; overflow:hidden;">
                <img id="preview-img" style="width:100%; height:auto; display:block;">
                <div id="upload-overlay" style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); color:white; display:flex; flex-direction:column; align-items:center; justify-content:center; backdrop-filter: blur(2px);">
                    <div style="background: rgba(40, 167, 69, 0.9); padding: 15px 25px; border-radius: 50px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
                        <span style="font-weight:bold;">Tap to Verify</span>
                    </div>
                </div>
            </div>

            <!-- Default Icon -->
            <div id="default-icon" class="icon-box">
                <i class="fas fa-user-lock"></i>
            </div>
            
            <p class="text-gray-600 mb-4" id="status-text" style="margin-top:20px; font-size:15px; color:#555; line-height:1.5;">
                For security purposes, please take a recent selfie photo.
            </p>

            <!-- Camera Trigger -->
            <label for="face-input-file" class="btn" id="cam-btn" style="display:inline-block;">
                <i class="fas fa-camera fa-lg me-2"></i> Take Selfie
            </label>
            <input type="file" id="face-input-file" accept="image/*" capture="user" style="display: none;">
        </div>
    </div>

</div>

<script>
    let currentFile = null;

    const fileInput = document.getElementById('face-input-file');
    if (fileInput) {
        fileInput.addEventListener('change', e => {
            if (e.target.files.length == 0) return;
            const imageFile = e.target.files[0];
            currentFile = imageFile;

            // Show Preview
            const previewContainer = document.getElementById('preview-container');
            const previewImg = document.getElementById('preview-img');
            previewImg.src = URL.createObjectURL(imageFile);
            previewContainer.style.display = 'block';
            
            // Hide Default Icon
            document.getElementById('default-icon').style.display = 'none';

            // Hide Button
            document.getElementById('cam-btn').style.display = 'none';
            document.getElementById('status-text').innerText = "Photo ready. Tap the photo to verify.";
        });
    }
    
    async function refreshCsrfToken() {
        try {
            const response = await fetch('{{ url("/") }}', { method: 'GET', credentials: 'same-origin' });
            const html = await response.text();
            const match = html.match(/name="csrf-token" content="([^"]+)"/);
            if (match && match[1]) {
                document.querySelector('meta[name="csrf-token"]').setAttribute('content', match[1]);
                return match[1];
            }
        } catch (e) {
            console.error('Failed to refresh CSRF token:', e);
        }
        return null;
    }

    async function triggerUpload(retryCount = 0) {
        if (!currentFile) return;
        
        // Visual feedback
        document.querySelector('#upload-overlay div').innerHTML = '<i class="fas fa-spinner fa-spin fa-2x"></i><br>Verifying...';
        
        let formData = new FormData();
        formData.append('image', currentFile);

        try {
            const response = await fetch('{{ route('face-verification.upload') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            // Handle 419 Page Expired - refresh token and retry once
            if (response.status === 419 && retryCount < 1) {
                console.log('CSRF token expired, refreshing and retrying...');
                const newToken = await refreshCsrfToken();
                if (newToken) {
                    return triggerUpload(retryCount + 1);
                } else {
                    alert('Session expired. Please refresh the page and try again.');
                    resetUI();
                    return;
                }
            }

            const data = await response.json();

            if (data.success) {
                // Success - Redirect
                window.location.href = data.redirect;
            } else {
                alert("Verification failed: " + data.message);
                resetUI();
            }
        } catch (err) {
            console.error(err);
            alert("An error occurred during verification. Please try again.");
            resetUI();
        }
    }

    function resetUI() {
        document.getElementById('preview-container').style.display = 'none';
        document.querySelector('#upload-overlay div').innerHTML = '<span style="font-weight:bold;">Tap to Verify</span>';
        document.getElementById('default-icon').style.display = 'flex';
        document.getElementById('cam-btn').style.display = 'inline-block';
        document.getElementById('status-text').innerText = "Please try taking another photo.";
        document.getElementById('face-input-file').value = "";
        currentFile = null;
    }
</script>
</body>
</html>

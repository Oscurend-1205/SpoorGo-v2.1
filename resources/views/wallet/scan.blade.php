<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR - SpoorGo</title>
    <meta name="theme-color" content="#154689">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        :root { --primary: #154689; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            background: white; 
            min-height: 100vh;
        }

        .app { 
            max-width:480px; 
            margin:0 auto; 
            background:white; 
            min-height:100vh; 
            position:relative; 
            box-shadow:0 0 40px rgba(0,0,0,0.1); 
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Header Design */
        .header {
            background-color: var(--primary);
            padding: 20px 20px 60px 20px;
            text-align: center;
            position: relative;
            border-bottom-left-radius: 50% 40px;
            border-bottom-right-radius: 50% 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header-top {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            position: relative;
        }

        .back-btn {
            color: white;
            font-size: 20px;
            text-decoration: none;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-title {
            color: white;
            font-size: 20px;
            font-weight: 700;
            flex-grow: 1;
            text-align: center;
            margin-right: 40px; /* Balance the back button */
        }

        .instruction-pill {
            background: white;
            color: var(--primary);
            padding: 12px 24px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            max-width: 90%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            line-height: 1.4;
        }

        .content {
            flex-grow: 1;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Camera Frame */
        .camera-frame-container {
            position: relative;
            width: 280px;
            height: 280px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-box {
            width: 100%;
            height: 100%;
            background: #000;
            border-radius: 24px;
            overflow: hidden;
            position: relative;
        }
        
        #reader { width:100% !important; height:100% !important; }
        #reader video { object-fit: cover; }

        /* Frame Corners */
        .frame-corner {
            position: absolute;
            width: 40px;
            height: 40px;
            border: 4px solid white;
            z-index: 10;
            pointer-events: none;
        }
        .tl { top: 15px; left: 15px; border-right: none; border-bottom: none; border-top-left-radius: 20px; }
        .tr { top: 15px; right: 15px; border-left: none; border-bottom: none; border-top-right-radius: 20px; }
        .bl { bottom: 15px; left: 15px; border-right: none; border-top: none; border-bottom-left-radius: 20px; }
        .br { bottom: 15px; right: 15px; border-left: none; border-top: none; border-bottom-right-radius: 20px; }

        /* Camera Icon Center (Placeholder style) */
        .center-camera-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: rgba(255,255,255,0.8);
            font-size: 40px;
            z-index: 5;
            pointer-events: none;
        }

        .helper-text {
            color: #1e293b;
            font-size: 14px;
            font-weight: 500;
            margin-top: 10px;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Buttons */
        .btn-take-picture {
            background: var(--primary);
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            width: 100%;
            max-width: 280px;
            margin-bottom: 30px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(21, 70, 137, 0.3);
            text-decoration: none;
        }

        .btn-flashlight {
            width: 64px;
            height: 64px;
            background: #e2e8f0;
            border-radius: 50%;
            border: none;
            display: flex; /* Initially flex to center icon, visibility toggled via JS */
            align-items: center;
            justify-content: center;
            color: #1e293b;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.2s;
        }
        .btn-flashlight.active {
            background: #fbbf24;
            color: #78350f;
            box-shadow: 0 0 15px rgba(251, 191, 36, 0.5);
        }

        /* Preview State */
        #preview-container {
            width: 280px; 
            height: 280px; 
            position: relative; 
            border-radius: 24px; 
            overflow: hidden; 
            display: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
            }
            .app {
                border-radius: 0px;
                overflow: hidden;
                margin: 0px auto;
                box-shadow: 0 20px 60px rgba(0,0,0,0.15);
                position: relative;
                z-index: 10;
                background: white;
            }
        }
    </style>
</head>
<body>
<div class="app">
    <div class="header">
        <div class="header-top">
            <a href="{{ route('home') }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>
            <div class="page-title">Scan QR Code</div>
            <div style="width: 40px;"></div> <!-- Spacer -->
        </div>
        <div class="instruction-pill">
            Point the camera at the ticket or merchant QR code
        </div>
    </div>

    <div class="content">
        <!-- Live Camera Container -->
        <div class="camera-frame-container" id="camera-container">

            
            <!-- Default Camera Icon (Visible when camera loading or as overlay) -->
            <i class="fas fa-camera center-camera-icon" id="camera-icon-placeholder" style="display: none;"></i>

            <div class="qr-box" id="reader"></div>
        </div>

        <!-- Preview Container -->
        <div id="preview-container" onclick="triggerUpload()">
            <img id="preview-img" style="width:100%; height:100%; object-fit: cover; display:block;">
            <div id="upload-overlay" style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); color:white; display:flex; flex-direction:column; align-items:center; justify-content:center; backdrop-filter: blur(2px);">
                <div style="background: rgba(40, 167, 69, 0.9); padding: 12px 24px; border-radius: 50px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.3); font-weight: 700; font-size: 14px;">
                    Tap to Verify
                </div>
            </div>
        </div>

        <p class="helper-text" id="status-text">Make sure the object is inside the frame</p>

        <!-- Main Action Button -->
        <label for="qr-input-file" class="btn-take-picture" id="btn-take-picture">
            Take a Picture
        </label>
        <input type="file" id="qr-input-file" accept="image/*" capture="environment" style="display: none;">

        <!-- Flashlight Button -->
        <button class="btn-flashlight" id="torchBtn" style="display: none;">
            <i class="fas fa-bolt"></i>
        </button>
    </div>
</div>

<!-- Library -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const scanner = new Html5Qrcode("reader");
    const torchBtn = document.getElementById('torchBtn');
    let torchOn = false;
   
    let currentFile = null;
    let currentQr = null;

    // --- 1. Live Camera Scan ---
    function startLiveCamera() {
        const config = { fps: 10, qrbox: { width: 220, height: 220 }, aspectRatio: 1.0 };
        scanner.start({ facingMode: "environment" }, config, (decodedText) => onScanSuccess(decodedText))
        .catch(err => {
            console.error("Camera start error:", err);
            // Show placeholder icon if camera fails
            document.getElementById('camera-icon-placeholder').style.display = 'block';
            document.getElementById('status-text').innerHTML = `<span style="color:red;">Live camera issue. Please take a picture.</span>`;
        });
    }

    // --- 2. File / Image Scan ---
    const fileInput = document.getElementById('qr-input-file');
    if (fileInput) {
        fileInput.addEventListener('change', e => {
            if (e.target.files.length == 0) return;
            const imageFile = e.target.files[0];
            currentFile = imageFile;
            currentQr = null;

            // Show Preview
            const previewContainer = document.getElementById('preview-container');
            const cameraContainer = document.getElementById('camera-container');
            const previewImg = document.getElementById('preview-img');
            
            previewImg.src = URL.createObjectURL(imageFile);
            previewContainer.style.display = 'block';
            cameraContainer.style.display = 'none'; // Hide camera frame
            
            // Hide Buttons
            document.getElementById('btn-take-picture').style.display = 'none';
            if(torchBtn) torchBtn.style.display = 'none';

            // Update Text
            document.getElementById('status-text').innerText = "Processing image...";

            // Stop live camera if running
            if (scanner.isScanning) {
                scanner.stop().catch(()=>{});
            }

            // Scan Code logic (Background)
            scanner.scanFile(imageFile, true)
                .then(decodedText => { 
                    currentQr = decodedText; 
                    document.getElementById('status-text').innerText = "Image selected. Tap image to verify.";
                })
                .catch(err => { 
                    currentQr = null; 
                    document.getElementById('status-text').innerText = "Image selected. Tap image to verify.";
                });
        });
    }
   
    function triggerUpload() {
        if (!currentFile) return;
        // Visual feedback
        document.querySelector('#upload-overlay div').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
        uploadImage(currentFile, currentQr);
    }

    // --- 3. Upload Logic ---
    function uploadImage(file, qrResult) {
        let formData = new FormData();
        formData.append('image', file);
        if(qrResult) formData.append('qr_result', qrResult);

        fetch('{{ route('scan.upload') }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                console.log("Upload successful");
                // Optional: Alert or Redirect based on backend response
                 if(data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    alert("Scan Verified!");
                    resetToCamera();
                }
            } else {
                alert("Verification failed: " + data.message);
                resetToCamera();
            }
        })
        .catch(err => {
            console.error("Upload error:", err);
            alert("An error occurred during verification.");
            resetToCamera();
        });
    }

    function resetToCamera() {
        // UI Reset
        document.getElementById('preview-container').style.display = 'none';
        document.getElementById('camera-container').style.display = 'flex';
        document.querySelector('#upload-overlay div').innerHTML = 'Tap to Verify';
        document.getElementById('status-text').innerText = "Make sure the object is inside the frame";
        document.getElementById('qr-input-file').value = "";
        currentFile = null;

        // Show Buttons
        document.getElementById('btn-take-picture').style.display = 'flex';
        
        // Show Torch if available check passes again or just maintain state
        // Torch button visibility logic is handled by camera init below

        // Restart camera
        startLiveCamera();
    }

    function onScanSuccess(decodedText) {
        if(scanner.isScanning) scanner.stop().catch(()=>{});
        // Handle Success
        alert("QR Code Detected:\n" + decodedText);
        // You might want to auto-upload here or redirect
    }

    // --- Init ---
    startLiveCamera();

    // --- Torch Check ---
    Html5Qrcode.getCameras().then(cameras => {
        if (cameras && cameras.length > 0) {
            // Check specifically for torch capability if possible, 
            // but usually we just show it if cameras exist and let user try.
            torchBtn.style.display = 'flex';
        }
    }).catch(() => {});

    if (torchBtn) {
        torchBtn.addEventListener('click', () => {
            let settings = scanner.getRunningTrackCapabilities();
            // Note: getRunningTrackCapabilities might allow checking torch support
            
            scanner.applyVideoConstraints({ advanced: [{ torch: !torchOn }] })
            .then(() => { 
                torchOn = !torchOn; 
                if(torchOn) {
                    torchBtn.classList.add('active');
                } else {
                    torchBtn.classList.remove('active');
                }
            })
            .catch(() => {
                alert("Flashlight not available on this device/browser.");
            });
        });
    }
</script>
</body>
</html>

            <!-- Preview Container (Click to Verifikasi) -->
            <div id="preview-container" onclick="triggerUpload()" style="display:none; position:relative; margin-bottom:20px; cursor:pointer; border-radius:12px; overflow:hidden;">
                <img id="preview-img" style="width:100%; height:auto; display:block;">
                <div id="upload-overlay" style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); color:white; display:flex; flex-direction:column; align-items:center; justify-content:center; backdrop-filter: blur(2px);">
                    <div style="background: rgba(40, 167, 69, 0.9); padding: 15px 25px; border-radius: 50px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
                        <div class="overlay" id="overlay_text">Tap to Verify</div>
                    </div>
                </div>
            </div>

            <!-- Default Icon -->
            <div id="default-icon" class="icon-box">
                <i class="fas fa-user-lock"></i>
            </div>
            
            <p class="text-gray-600 mb-4" id="status-text" style="margin-top:20px; font-size:15px; color:#555; line-height:1.5;">
                For security, please take your latest selfie.
            </p>

            <!-- Camera Trigger -->
            <label for="face-input-file" class="btn" id="cam-btn" style="display:inline-block;">
                <i class="fas fa-camera fa-lg me-2"></i> Take Selfie
            </label>
            <input type="file" id="face-input-file" accept="image/*" capture="user" style="display: none;">

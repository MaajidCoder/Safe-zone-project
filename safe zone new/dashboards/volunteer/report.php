<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'volunteer') {
    header("Location: ../../login.html");
    exit();
}
require_once 'layout.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Incident - SafeZone Volunteer</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderSidebar('report'); ?>
        
        <main class="main-content">
            <?php renderHeader('Report Incident'); ?>

            <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
                <h2 style="margin-bottom: 2rem;">File New Report</h2>
                
                <form id="reportForm">
                    <div class="form-group">
                        <label>Incident Type</label>
                        <select name="type" class="glass-select" required>
                            <option value="">Select Category...</option>
                            <option value="Theft">Theft / Robbery</option>
                            <option value="Vandalism">Vandalism</option>
                            <option value="Suspicious Activity">Suspicious Activity</option>
                            <option value="Harassment">Harassment</option>
                            <option value="Infrastructure">Infrastructure Issue</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Location</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="text" name="location" class="glass-input" placeholder="Enter address or landmark" required>
                            <button type="button" class="btn-premium" style="padding: 0 1.5rem;">
                                <i class="fas fa-map-marker-alt"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="glass-textarea" rows="5" placeholder="Describe what happened..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Evidence (Optional)</label>
                        <div id="dropZone" style="border: 2px dashed var(--border-light); border-radius: 12px; padding: 2rem; text-align: center; color: var(--text-muted); cursor: pointer; transition: all 0.3s ease;">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; margin-bottom: 1rem; pointer-events: none;"></i>
                            <p id="dropText" style="pointer-events: none;">Drag and drop photos/videos here or click to browse</p>
                            <input type="file" id="fileInput" name="evidence" style="display: none;" accept="image/*,video/*">
                        </div>
                    </div>

                    <button type="submit" class="btn-premium" style="width: 100%; justify-content: center;">
                        Submit Report
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

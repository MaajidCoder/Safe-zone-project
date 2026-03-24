<?php
session_start();
// Hardcoded session check 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    // header("Location: ../../login.html");
    // exit();
}

$activePage = 'report';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Incident - SafeZone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

        :root {
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --bg-glass: rgba(255, 255, 255, 0.85);
            --bg-sidebar: #ffffff;
            --primary: #3b82f6;
            --primary-glow: rgba(59, 130, 246, 0.3);
            --accent: #06b6d4;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-light: #e2e8f0;
            --gradient-primary: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
            --shadow-sm: 0 1px 3px 0 rgb(0 0 0 / 0.1);
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Styles for Bright Theme */
        .sidebar {
            width: 280px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-light);
            padding: 2rem;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }

        .logo {
            display: flex; align-items: center; gap: 0.75rem; 
            font-weight: 700; font-size: 1.75rem; color: var(--primary); 
            margin-bottom: 3rem;
        }
        
        .nav-item {
            padding: 1rem 1.2rem;
            border-radius: 12px;
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item:hover, .nav-item.active {
            background: #eff6ff;
            color: var(--primary);
            border: 1px solid transparent;
        }
        
        .glass-card {
            background: var(--bg-card);
            border: 1px solid var(--border-light);
            box-shadow: var(--shadow-sm);
        }

        .glass-input, .glass-select, .glass-textarea {
            background: #f8fafc;
            color: var(--text-main);
            border: 1px solid var(--border-light);
        }
        .glass-input:focus, .glass-select:focus, .glass-textarea:focus {
            background: #ffffff;
            border-color: var(--primary);
        }


        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border-right: 1px solid var(--border-light);
            padding: 2rem;
            height: 100vh;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            overflow-y: auto;
        }

        .logo {
            display: flex; align-items: center; gap: 0.75rem; 
            font-weight: 700; font-size: 1.75rem; color: white; margin-bottom: 3rem;
        }
        .logo i { color: var(--primary); }

        .nav-links { display: flex; flex-direction: column; gap: 0.5rem; }
        
        .nav-item {
            padding: 1rem 1.2rem;
            border-radius: 12px;
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 500;
            transition: all 0.3s;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(59, 130, 246, 0.15);
            color: white;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .nav-item.logout { margin-top: auto; color: #ef4444; }

        /* Main */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 2.5rem;
            width: calc(100% - 280px);
        }

        .page-header {
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 3rem; color: white;
        }
        
        .page-header h1 { margin: 0; font-size: 2rem; }

        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .glass-input, .glass-select, .glass-textarea {
            width: 100%;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 1rem;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        
        .glass-input:focus, .glass-select:focus, .glass-textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(0, 0, 0, 0.5);
        }

        .glass-select option { background: #1e293b; color: white; }
        
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 500; }

        .btn-premium {
            background: var(--gradient-primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px var(--primary-glow);
            transition: transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-premium:hover { transform: translateY(-2px); }
    </style>
</head>
<body>
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i> SafeZone
        </div>
        <nav class="nav-links">
            <a href="home.php" class="nav-item">
                <i class="fas fa-home"></i> Overview
            </a>
            <a href="my_report.php" class="nav-item active">
                <i class="fas fa-exclamation-triangle"></i> Report Incident
            </a>
            <a href="history.php" class="nav-item">
                <i class="fas fa-history"></i> My History
            </a>
            <a href="my_alerts.php" class="nav-item">
                <i class="fas fa-bullhorn"></i> Safety Alerts
            </a>
            <a href="my_contacts.php" class="nav-item">
                <i class="fas fa-address-book"></i> Contacts
            </a>
            <a href="../../index.html" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <div>
                <h1>Report Incident</h1>
                <p style="color: var(--text-muted);">File a new report</p>
            </div>
        </div>

        <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
            <h2 style="margin-top: 0; margin-bottom: 2rem; color: white;">File New Report</h2>
            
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
                    <div id="dropZone" style="border: 2px dashed rgba(255,255,255,0.2); border-radius: 12px; padding: 2rem; text-align: center; color: var(--text-muted); cursor: pointer; transition: all 0.3s ease;">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; margin-bottom: 1rem; pointer-events: none;"></i>
                        <p id="dropText" style="pointer-events: none; margin: 0;">Drag and drop photos/videos here or click to browse</p>
                        <input type="file" id="fileInput" name="evidence" style="display: none;" accept="image/*,video/*">
                    </div>
                </div>

                <button type="submit" class="btn-premium" style="width: 100%; justify-content: center; height: 50px;">
                    Submit Report
                </button>
            </form>
        </div>
    </main>
</body>
</html>

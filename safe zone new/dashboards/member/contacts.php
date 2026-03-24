<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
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
    <title>Emergency Contacts - SafeZone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

        :root {
            --bg-dark: #020617;
            --bg-card: rgba(30, 41, 59, 0.4);
            --bg-glass: rgba(15, 23, 42, 0.6);
            --primary: #3b82f6;
            --primary-glow: rgba(59, 130, 246, 0.5);
            --accent: #06b6d4;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-light: rgba(255, 255, 255, 0.1);
            --gradient-primary: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(59, 130, 246, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(139, 92, 246, 0.15) 0%, transparent 40%);
            margin: 0;
            min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border-right: 1px solid var(--border-light);
            padding: 2rem;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .logo {
            display: flex; align-items: center; gap: 0.75rem; 
            font-weight: 700; font-size: 1.75rem; color: white; margin-bottom: 2rem;
        }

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

        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 2.5rem;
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
        }

        .glass-input {
            width: 100%;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 1rem;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .glass-input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(0, 0, 0, 0.4);
        }
        
        .form-group label { display: block; margin-bottom: 0.5rem; color: var(--text-muted); }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px var(--primary-glow);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            border: 1px solid var(--border-light);
        }
        
        .pulse-animation { animation: pulse 2s infinite; }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(239, 68, 68, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php renderSidebar('contacts'); ?>
        
        <main class="main-content">
            <?php renderHeader('My Contacts'); ?>

            <div class="container" style="max-width: 900px; margin: 0;">
                <!-- Add Contact Form -->
                <div class="glass-card" style="margin-bottom: 2rem;">
                    <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: white;">Add New Contact</h3>
                    <form id="addContactForm" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 1rem; align-items: end;">
                        <div class="form-group" style="margin: 0;">
                            <label>Name</label>
                            <input type="text" name="name" class="glass-input" required placeholder="Ex: Dr. Smith">
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="glass-input" required placeholder="Ex: +1 234 567 8900">
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label>Relation</label>
                            <input type="text" name="relation" class="glass-input" placeholder="Ex: Doctor">
                        </div>
                        <button type="submit" class="btn-primary" style="height: 52px;">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </form>
                </div>

                <!-- Contacts List -->
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;" id="contactsList">
                    <!-- Loaded via JS -->
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            loadContacts();
            
            document.getElementById('addContactForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(e.target);
                formData.append('action', 'add_contact');
                
                try {
                    const res = await fetch('../../api/data.php', { method: 'POST', body: formData });
                    const result = await res.json();
                    if (result.success) {
                        e.target.reset();
                        loadContacts();
                        Swal.fire({ icon: 'success', title: 'Saved', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500, background: '#1e293b', color: '#fff' });
                    }
                } catch (err) { console.error(err); }
            });
        });

        async function loadContacts() {
            try {
                const res = await fetch('../../api/data.php?action=get_contacts');
                const result = await res.json();
                const container = document.getElementById('contactsList');
                container.innerHTML = '';

                if (result.success && result.data.length > 0) {
                    result.data.forEach(c => {
                        container.innerHTML += `
                            <div class="glass-card" style="position: relative;">
                                <button onclick="deleteContact(${c.id})" style="position: absolute; top: 1rem; right: 1rem; background: transparent; border: none; color: #ef4444; cursor: pointer;">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                                    <div style="width: 50px; height: 50px; background: var(--gradient-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: white;">
                                        ${c.name.charAt(0)}
                                    </div>
                                    <div>
                                        <h4 style="margin: 0; color: white; font-size: 1.1rem;">${c.name}</h4>
                                        <span style="font-size: 0.85rem; color: var(--text-muted);">${c.relation || 'Contact'}</span>
                                    </div>
                                </div>
                                <a href="tel:${c.phone}" class="btn-secondary" style="display: block; text-align: center; width: 100%;">
                                    <i class="fas fa-phone"></i> ${c.phone}
                                </a>
                            </div>
                        `;
                    });
                } else {
                    container.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">No contacts added yet.</p>';
                }
            } catch (e) { console.error(e); }
        }

        async function deleteContact(id) {
            Swal.fire({
                title: 'Delete Contact?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                background: '#1e293b',
                color: '#fff'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('action', 'delete_contact');
                    formData.append('id', id);
                    await fetch('../../api/data.php', { method: 'POST', body: formData });
                    loadContacts();
                }
            });
        }
    </script>
</body>
</html>

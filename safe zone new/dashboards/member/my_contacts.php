<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    // header("Location: ../../login.html");
    // exit();
}
require_once 'layout.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Contacts - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderSidebar('contacts'); ?>
        
        <main class="main-content">
            <?php renderHeader('My Contacts'); ?>

            <div class="glass-card" style="margin-bottom: 2rem;">
                <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: var(--text-main); border-bottom: 1px solid var(--border-light); padding-bottom: 1rem;">Add New Contact</h3>
                <form id="addContactForm" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 1.5rem; align-items: end;">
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
                    <button type="submit" class="btn-premium" style="height: 52px; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-plus"></i> Add
                    </button>
                </form>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;" id="contactsList">
                <!-- JS will populate this -->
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
                        Swal.fire({ 
                            icon: 'success', 
                            title: 'Saved', 
                            toast: true, 
                            position: 'top-end', 
                            showConfirmButton: false, 
                            timer: 1500
                        });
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
                            <div class="glass-card" style="position: relative; transition: transform 0.2s; margin-bottom: 0;">
                                <button onclick="deleteContact(${c.id})" style="position: absolute; top: 1rem; right: 1rem; background: transparent; border: none; color: #ef4444; cursor: pointer; padding: 5px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                                    <div style="width: 50px; height: 50px; background: var(--gradient-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: white; font-weight: bold; box-shadow: var(--shadow-md);">
                                        ${c.name.charAt(0)}
                                    </div>
                                    <div>
                                        <h4 style="margin: 0; color: var(--text-main); font-size: 1.1rem; margin-bottom: 0.25rem;">${c.name}</h4>
                                        <span style="font-size: 0.9rem; color: var(--accent);">${c.relation || 'Contact'}</span>
                                    </div>
                                </div>
                                <a href="tel:${c.phone}" class="btn-secondary" style="display: block; text-align: center; width: 100%; padding: 0.75rem;">
                                    <i class="fas fa-phone"></i> ${c.phone}
                                </a>
                            </div>
                        `;
                    });
                } else {
                    container.innerHTML = '<div class="glass-card" style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 3rem;"><i class="fas fa-address-book" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i><p>No contacts added yet.</p></div>';
                }
            } catch (e) { console.error(e); }
        }

        async function deleteContact(id) {
            Swal.fire({
                title: 'Delete Contact?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#3b82f6',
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

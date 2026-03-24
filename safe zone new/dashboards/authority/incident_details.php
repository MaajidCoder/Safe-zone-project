<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'authority') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$incident_id = intval($_GET['id']);
$sql = "SELECT i.*, u.first_name, u.last_name, u.phone, u.email FROM incidents i JOIN users u ON i.user_id = u.id WHERE i.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $incident_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Incident not found.";
    exit();
}

$incident = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Details - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Lightbox CSS -->
    <style>
        .lightbox {
            display: none;
            position: fixed;
            z-index: 9999;
            padding-top: 50px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.9);
        }
        .lightbox-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 900px;
            max-height: 80vh;
            object-fit: contain;
        }
        .close-lightbox {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
        }
        .close-lightbox:hover,
        .close-lightbox:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
        }
        
        /* Notes Styles */
        .notes-section {
            margin-top: 2rem;
            border-top: 1px solid var(--border);
            padding-top: 1rem;
        }
        .note-item {
            background: rgba(255,255,255,0.03);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 3px solid var(--accent);
        }
        .note-header {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        /* Edit Styles */
        .edit-input {
            width: 100%;
            background: rgba(0,0,0,0.2);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 0.5rem;
        }
        
        /* Toggling visibility based on state */
        .edit-mode { display: none !important; }
        .view-mode { display: block; }
        .view-mode.flex-mode { display: flex; }
        
        /* When body has 'editing' class */
        body.editing .edit-mode { display: block !important; }
        body.editing .edit-mode.flex-mode { display: flex !important; }
        body.editing .view-mode { display: none !important; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAuthoritySidebar('home'); ?>
        
        <main class="main-content">
            <?php renderAuthorityHeader('Incident Details'); ?>

            <div class="glass-card" style="margin-top: 1rem;">
                <!-- Header with Edit Button -->
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 2rem;">
                    <div style="flex-grow: 1;">
                        <?php
                            $source = $_GET['source'] ?? 'home';
                            $backLink = 'home.php';
                            $backText = 'Dashboard';
                            
                            if ($source === 'history') {
                                $backLink = 'history.php';
                                $backText = 'History';
                            } elseif ($source === 'tasks') {
                                $backLink = 'tasks.php';
                                $backText = 'Active Tasks';
                            }
                        ?>
                        <a href="<?php echo $backLink; ?>" style="color: var(--text-muted); text-decoration: none; display: inline-flex; align-items: center; margin-bottom: 1rem;">
                            <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Back to <?php echo $backText; ?>
                        </a>
                        
                        <!-- Title (Type) Editable -->
                        <div class="view-mode">
                             <h2><?php echo htmlspecialchars($incident['type']); ?></h2>
                        </div>
                        <div class="edit-mode">
                            <input type="text" id="edit-type" class="edit-input" value="<?php echo htmlspecialchars($incident['type']); ?>" style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0.5rem;">
                        </div>

                        <p style="color: var(--text-muted);">
                            <i class="far fa-clock"></i> Reported: <?php echo date('F j, Y, g:i a', strtotime($incident['created_at'])); ?>
                        </p>
                    </div>
                    
                    <div class="status-actions">
                         <div style="margin-bottom: 1rem;">
                             <!-- View Mode Button -->
                             <div class="view-mode">
                                <button onclick="toggleEditMode(true)" class="btn-secondary" style="padding: 0.5rem 1rem;">
                                    <i class="fas fa-edit"></i> Edit Details
                                </button>
                             </div>
                             
                             <!-- Edit Mode Buttons (Flex) -->
                             <div class="edit-mode flex-mode" style="gap: 0.5rem;">
                                <button onclick="saveDetails()" class="btn-primary" style="background: #10b981; padding: 0.5rem 1rem;">
                                    <i class="fas fa-save"></i> Save
                                </button>
                                <button onclick="toggleEditMode(false)" class="btn-secondary" style="background: #ef4444; padding: 0.5rem 1rem;">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                             </div>
                         </div>

                        <span class="status-badge status-<?php echo $incident['status']; ?>" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            Status: <?php echo ucfirst($incident['status']); ?>
                        </span>
                    </div>
                </div>
                
                <!-- Action Buttons (Only in view mode) -->
                 <?php if ($incident['status'] !== 'resolved' && $incident['status'] !== 'false_alarm'): ?>
                <div class="view-mode flex-mode action-buttons" style="margin-bottom: 2rem; gap: 0.5rem;">
                     <button onclick="updateStatus('investigating')" class="btn-primary" style="background: #3b82f6;">
                        <i class="fas fa-search"></i> Investigate
                    </button>
                    <button onclick="updateStatus('resolved')" class="btn-primary" style="background: #10b981;">
                        <i class="fas fa-check-circle"></i> Resolve
                    </button>
                    <button onclick="updateStatus('false_alarm')" class="btn-primary" style="background: #6b7280;">
                        <i class="fas fa-times-circle"></i> False Alarm
                    </button>
                </div>
                <?php else: ?>
                <div class="view-mode flex-mode action-buttons" style="margin-bottom: 2rem; gap: 0.5rem;">
                     <button onclick="updateStatus('investigating')" class="btn-primary" style="background: #f59e0b; color: white;">
                        <i class="fas fa-undo-alt"></i> Re-open Case
                    </button>
                </div>
                <?php endif; ?>

                <div class="details-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                    <div class="left-col">
                        <div class="detail-section" style="margin-bottom: 2rem;">
                            <h3 style="margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-main);">
                                <i class="fas fa-align-left" style="color: var(--accent);"></i> Description
                            </h3>
                            
                            <!-- Description Editable -->
                            <div class="view-mode">
                                <div style="color: var(--text-main); background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border); font-size: 1.05rem; line-height: 1.7; word-wrap: break-word;">
                                    <?php 
                                        if (!empty($incident['description'])) {
                                            echo nl2br(htmlspecialchars($incident['description'])); 
                                        } else {
                                            echo '<span style="color: var(--text-muted); font-style: italic;">No description provided.</span>';
                                        }
                                    ?>
                                </div>
                            </div>
                            <div class="edit-mode">
                                <textarea id="edit-description" class="edit-input" rows="6" style="background: rgba(0,0,0,0.2); color: var(--text-main); border: 1px solid var(--border); padding: 1rem; border-radius: 12px; font-size: 1rem; line-height: 1.6; width: 100%; resize: vertical; transition: border-color 0.3s;"><?php echo htmlspecialchars($incident['description']); ?></textarea>
                            </div>
                        </div>

                        <?php if ($incident['evidence']): ?>
                        <div class="detail-section">
                            <h3 style="margin-bottom: 0.5rem;">Evidence</h3>
                            <div class="evidence-container" style="cursor: pointer;" onclick="openLightbox(this)">
                                <?php 
                                    $ext = pathinfo($incident['evidence'], PATHINFO_EXTENSION);
                                    // Clean the path: remove '../' stored by the API to get path relative to root
                                    $cleanPath = str_replace('../', '', $incident['evidence']);
                                    // Prepend '../../' to go from dashboards/authority/ back to root
                                    $displayPath = '../../' . $cleanPath;
                                    
                                    if(in_array(strtolower($ext), ['mp4', 'webm'])): 
                                ?>
                                    <video src="<?php echo htmlspecialchars($displayPath); ?>" controls style="max-width: 100%; border-radius: 8px;"></video>
                                <?php else: ?>
                                    <img src="<?php echo htmlspecialchars($displayPath); ?>" alt="Evidence" style="max-width: 100%; border-radius: 8px; border: 1px solid var(--border);">
                                    <p style="text-align: center; color: var(--text-muted); font-size: 0.8rem; margin-top: 0.5rem;"><i class="fas fa-search-plus"></i> Click to enlarge</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Internal Notes Section -->
                        <div class="notes-section" style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
                            <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-clipboard-list" style="color: var(--accent);"></i> Internal Notes
                            </h3>
                            
                            <div id="notesList" style="max-height: 400px; overflow-y: auto; margin-bottom: 2rem; padding-right: 0.5rem;">
                                <!-- Notes will be loaded here via JS -->
                                <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                    <i class="fas fa-circle-notch fa-spin"></i> Loading notes...
                                </div>
                            </div>
                            
                            <div style="background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border);">
                                <h4 style="margin-bottom: 1rem; font-size: 0.9rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 1px;">Add New Note</h4>
                                <textarea id="newNote" class="form-control" rows="3" placeholder="Type your observation or update here..." style="width: 100%; background: rgba(0,0,0,0.2); color: var(--text-main); border: 1px solid var(--border); padding: 1rem; border-radius: 8px; resize: vertical; margin-bottom: 1rem; font-family: inherit; transition: border-color 0.3s;"></textarea>
                                <div style="text-align: right;">
                                    <button id="addNoteBtn" onclick="addNote()" class="btn-primary" style="padding: 0.6rem 1.5rem;">
                                        <i class="fas fa-paper-plane"></i> Post Note
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="right-col">
                        <div class="glass-card" style="background: rgba(255,255,255,0.05);">
                            <h3 style="margin-bottom: 1rem;"><i class="fas fa-map-marker-alt" style="color: #ef4444;"></i> Location</h3>
                            
                            <!-- Location Editable -->
                            <div class="view-mode">
                                <p style="font-size: 1.1rem; font-weight: bold; margin-bottom: 1rem;">
                                    <?php echo htmlspecialchars($incident['location']); ?>
                                </p>
                            </div>
                             <div class="edit-mode">
                                <input type="text" id="edit-location" class="edit-input" value="<?php echo htmlspecialchars($incident['location']); ?>">
                            </div>

                            <!-- Interactive Map -->
                            <div id="map" style="width: 100%; height: 250px; border-radius: 8px; z-index: 1;"></div>
                        </div>

                        <div class="glass-card" style="margin-top: 1.5rem; background: rgba(255,255,255,0.05);">
                            <h3 style="margin-bottom: 1rem;"><i class="fas fa-user-circle" style="color: #3b82f6;"></i> Reporter</h3>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($incident['first_name'] . ' ' . $incident['last_name']); ?></p>
                            <p><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($incident['phone']); ?>" style="color: var(--accent);"><?php echo htmlspecialchars($incident['phone']); ?></a></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($incident['email']); ?></p>
                            
                             <a href="tel:<?php echo htmlspecialchars($incident['phone']); ?>" class="btn-premium" style="width: 100%; margin-top: 1rem; text-align: center; display: block;">
                                <i class="fas fa-phone"></i> Call Reporter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="lightbox">
        <span class="close-lightbox" onclick="document.getElementById('lightbox').style.display='none'">&times;</span>
        <img class="lightbox-content" id="lightbox-img">
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
    // --- Edit Mode Logic ---
    function toggleEditMode(enable) {
        if (enable) {
            document.body.classList.add('editing');
        } else {
            document.body.classList.remove('editing');
        }
    }

    async function saveDetails() {
        const type = document.getElementById('edit-type').value;
        const description = document.getElementById('edit-description').value;
        const location = document.getElementById('edit-location').value;

        const formData = new FormData();
        formData.append('action', 'update_incident_details');
        formData.append('id', <?php echo $incident_id; ?>);
        formData.append('type', type);
        formData.append('description', description);
        formData.append('location', location);

        try {
            const response = await fetch('../../api/incident.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    title: 'Saved!',
                    text: 'Incident details updated successfully.',
                    icon: 'success',
                    background: '#1e293b',
                    color: '#fff',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    title: 'Error',
                    text: result.message,
                    icon: 'error',
                    background: '#1e293b',
                    color: '#fff'
                });
            }
        } catch (error) {
            console.error(error);
             Swal.fire({
                title: 'Error',
                text: 'Connection failed',
                icon: 'error',
                background: '#1e293b',
                color: '#fff'
            });
        }
    }


    // --- Map Initialization ---
    document.addEventListener('DOMContentLoaded', function() {
        try {
            const map = L.map('map').setView([40.7128, -74.0060], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            L.marker([40.7128, -74.0060]).addTo(map)
                .bindPopup('Approximate Location based on: <br><b><?php echo htmlspecialchars($incident['location']); ?></b>')
                .openPopup();
        } catch(e) {
            console.error("Map Load Error:", e);
            document.getElementById('map').innerHTML = "<p style='text-align:center; padding: 2rem; color:red;'>Map failed to load.</p>";
        }
            
        // Load Notes
        loadNotes();
    });

    // --- Status Update ---
    async function updateStatus(newStatus) {
        const formData = new FormData();
        formData.append('action', 'update_status');
        formData.append('id', <?php echo $incident_id; ?>);
        formData.append('status', newStatus);

        try {
            const response = await fetch('../../api/incident.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    title: 'Status Updated',
                    text: 'Incident status changed to ' + newStatus,
                    icon: 'success',
                    background: '#1e293b',
                    color: '#fff',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                 Swal.fire({
                    title: 'Error',
                    text: result.message,
                    icon: 'error',
                    background: '#1e293b',
                    color: '#fff'
                });
            }
        } catch (error) {
            console.error(error);
        }
    }

    // --- Lightbox ---
    function openLightbox(element) {
        const img = element.querySelector('img');
        if (img) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            lightbox.style.display = "block";
            lightboxImg.src = img.src;
        }
    }

    // --- Notes System ---
    const incidentId = <?php echo $incident_id; ?>;

    async function loadNotes() {
        const listDiv = document.getElementById('notesList');
        try {
            const response = await fetch(`../../api/incident.php?action=get_notes&id=${incidentId}`);
            if (!response.ok) throw new Error('Network response was not ok');
            
            const result = await response.json();
            
            if (result.success) {
                if (result.notes.length === 0) {
                    listDiv.innerHTML = `
                        <div style="text-align: center; padding: 2rem; background: rgba(255,255,255,0.02); border-radius: 8px; border: 1px dashed var(--border);">
                            <i class="far fa-comment-alt" style="font-size: 2rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                            <p style="color: var(--text-muted);">No notes recorded yet.</p>
                        </div>`;
                } else {
                    listDiv.innerHTML = result.notes.map(note => `
                        <div class="note-item" style="background: rgba(255,255,255,0.05); border-radius: 12px; padding: 1.2rem; margin-bottom: 1rem; border-left: 4px solid var(--accent); box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div class="note-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem; padding-bottom: 0.8rem; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                <div style="display: flex; align-items: center; gap: 0.8rem;">
                                    <div style="width: 32px; height: 32px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                        ${note.first_name.charAt(0)}
                                    </div>
                                    <div>
                                        <span style="display: block; font-weight: bold; color: var(--text-main); line-height: 1;">${note.first_name}</span>
                                        <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">${note.role}</span>
                                    </div>
                                </div>
                                <span style="font-size: 0.8rem; color: var(--text-muted);"><i class="far fa-clock"></i> ${new Date(note.created_at).toLocaleString()}</span>
                            </div>
                            <div class="note-content" style="line-height: 1.6; color: var(--text-secondary); white-space: pre-wrap;">${note.note}</div>
                        </div>
                    `).join('');
                }
            } else {
                 listDiv.innerHTML = `<p style="color:red">Error: ${result.message}</p>`;
            }
        } catch (e) {
            console.error("Notes Error:", e);
            listDiv.innerHTML = '<p style="color:red">Failed to load notes. Please check network/console.</p>';
        }
    }

    async function addNote() {
        const noteInput = document.getElementById('newNote');
        const btn = document.getElementById('addNoteBtn');
        const noteText = noteInput.value.trim();
        
        if (!noteText) return;

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';

        const formData = new FormData();
        formData.append('action', 'add_note');
        formData.append('incident_id', incidentId);
        formData.append('note', noteText);

        try {
            const response = await fetch('../../api/incident.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                noteInput.value = ''; // Clear
                loadNotes(); // Reload
            } else {
                alert(result.message || 'Failed to add note');
            }
        } catch (e) {
            console.error(e);
            alert('Connection failed');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Add Note';
        }
    }
    </script>
</body>
</html>

// Dashboard Interactions
document.addEventListener('DOMContentLoaded', function() {
    
    // active link handler
    const currentPath = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-item');
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

    // Drag and Drop Handler
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const dropText = document.getElementById('dropText');

    if (dropZone && fileInput) {
        // Click to browse
        dropZone.addEventListener('click', () => fileInput.click());

        // File selection updates text
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                dropText.textContent = `Selected: ${fileInput.files[0].name}`;
                dropZone.style.borderColor = '#10b981';
                dropZone.style.background = 'rgba(16, 185, 129, 0.1)';
            }
        });

        // Drag events
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.style.borderColor = '#3b82f6';
            dropZone.style.background = 'rgba(59, 130, 246, 0.1)';
        }

        function unhighlight(e) {
            // Only unhighlight if we are actually leaving the dropZone, not entering a child
            if (e.relatedTarget && (dropZone.contains(e.relatedTarget) || e.relatedTarget === dropZone)) {
                return;
            }
            dropZone.style.borderColor = 'rgba(255,255,255,0.2)';
            dropZone.style.background = 'transparent';
        }

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            
            if (files.length > 0) {
                dropText.textContent = `Selected: ${files[0].name}`;
                dropZone.style.borderColor = '#10b981';
                dropZone.style.background = 'rgba(16, 185, 129, 0.1)';
            }
        }
    }

    // Report Form Handler
    const reportForm = document.getElementById('reportForm');
    if (reportForm) {
        reportForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = reportForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Submitting...';
            submitBtn.disabled = true;

            const formData = new FormData(reportForm);
            formData.append('action', 'create_incident');

            try {
                const response = await fetch('../../api/incident.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    Swal.fire({
                        title: 'Report Submitted!',
                        text: 'Authorities have been notified.',
                        icon: 'success',
                        background: '#1e293b',
                        color: '#fff',
                        confirmButtonColor: '#3b82f6'
                    }).then(() => {
                        window.location.href = 'history.php';
                    });
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                Swal.fire({
                    title: 'Error',
                    text: error.message,
                    icon: 'error',
                    background: '#1e293b',
                    color: '#fff'
                });
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    // SOS Handler
    const sosBtn = document.getElementById('sosBtn');
    if (sosBtn) {
        sosBtn.addEventListener('click', () => {
            Swal.fire({
                title: 'EMERGENCY SOS?',
                text: "This will immediately alert nearby authorities and send your location!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#3b82f6',
                confirmButtonText: 'YES, SEND HELP!',
                background: '#1e293b',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send SOS API call here
                    submitSOS();
                }
            });
        });
    }
});

async function submitSOS() {
    const formData = new FormData();
    formData.append('action', 'create_incident');
    formData.append('type', 'SOS EMERGENCY');
    formData.append('description', 'User Triggered Emergency Panic Button');
    formData.append('location', 'GPS Location Pending...'); // Integrate GeoLocation later

    try {
        const response = await fetch('../../api/incident.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            Swal.fire({
                title: 'SOS SENT',
                text: 'Help is on the way!',
                icon: 'success',
                background: '#1e293b',
                color: '#fff'
            });
        }
    } catch (e) {
        console.error(e);
    }
}

function respondToIncident(id) {
    Swal.fire({
        title: 'Respond to Incident',
        text: "Mark this incident as Investigating?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Yes, Investigate',
        background: '#1e293b',
        color: '#fff'
    }).then((result) => {
        if (result.isConfirmed) {
            updateIncidentStatus(id, 'investigating');
        }
    });
}

async function updateIncidentStatus(id, status) {
    const formData = new FormData();
    formData.append('action', 'update_status');
    formData.append('id', id);
    formData.append('status', status);

    try {
        const response = await fetch('../../api/incident.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();

        if (result.success) {
            Swal.fire({
                title: 'Status Updated',
                icon: 'success',
                background: '#1e293b',
                color: '#fff',
                timer: 1500,
                showConfirmButton: false
            }).then(() => location.reload());
        }
    } catch (error) {
        console.error(error);
    }
}

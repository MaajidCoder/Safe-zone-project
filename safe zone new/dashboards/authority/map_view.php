<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'authority') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// Fetch ALL pending and investigating incidents with location data
$sql = "SELECT i.*, u.first_name, u.phone FROM incidents i 
        JOIN users u ON i.user_id = u.id 
        WHERE (i.status = 'pending' OR i.status = 'investigating') 
        AND i.location IS NOT NULL AND i.location != ''
        ORDER BY i.created_at DESC";
$result = $conn->query($sql);

$incidents = [];
while($row = $result->fetch_assoc()) {
    $incidents[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Map View - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <style>
        .map-container {
            height: calc(100vh - 140px);
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
            position: relative;
            z-index: 1;
        }
        
        .leaflet-popup-content-wrapper {
            background: #1e293b;
            color: #fff;
            border-radius: 8px;
            border: 1px solid var(--border);
        }
        .leaflet-popup-tip {
            background: #1e293b;
        }
        .popup-title {
            font-weight: bold;
            font-size: 1.1rem;
            color: var(--accent);
            margin-bottom: 0.5rem;
            display: block;
        }
        .popup-detail {
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
            color: var(--text-muted);
        }
        .popup-btn {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.3rem 0.8rem;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAuthoritySidebar('map'); ?>
        
        <main class="main-content">
            <?php renderAuthorityHeader('Global Map View'); ?>

            <div class="glass-card" style="padding: 1rem;">
                <div id="map" class="map-container"></div>
            </div>
            
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const map = L.map('map').setView([40.7128, -74.0060], 12); // Default to NYC
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    const incidents = <?php echo json_encode($incidents); ?>;
                    
                    // Custom Icons
                    const redIcon = L.icon({
                        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34],
                        shadowSize: [41, 41]
                    });

                    const yellowIcon = L.icon({
                        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-gold.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34],
                        shadowSize: [41, 41]
                    });

                    if (incidents.length > 0) {
                        const bounds = [];
                        
                        incidents.forEach(inc => {
                            // Simulate random offset if location is vague/same (for demo purposes) or use a real geocoding cache if we had one.
                            // For now, we'll put them all near the center or just use a placeholder if we can't parse coordinates.
                            // Since we don't have real lat/lng in DB, we will simulate varied positions around NYC for demo.
                            // In a real app, 'location' would be geocoded.
                            
                            // Random spread for demo
                            const lat = 40.7128 + (Math.random() - 0.5) * 0.1;
                            const lng = -74.0060 + (Math.random() - 0.5) * 0.1;

                            const markerIcon = inc.status === 'pending' ? redIcon : yellowIcon;

                            const marker = L.marker([lat, lng], {icon: markerIcon}).addTo(map);
                            bounds.push([lat, lng]);

                            const popupContent = `
                                <span class="popup-title">${inc.type}</span>
                                <div class="popup-detail"><i class="far fa-clock"></i> ${new Date(inc.created_at).toLocaleString()}</div>
                                <div class="popup-detail"><i class="fas fa-map-marker-alt"></i> ${inc.location}</div>
                                <div class="popup-detail">Status: <b>${inc.status.toUpperCase()}</b></div>
                                <a href="incident_details.php?id=${inc.id}&source=map" class="popup-btn">View Details</a>
                            `;
                            
                            marker.bindPopup(popupContent);
                        });

                        if(bounds.length > 0) {
                            map.fitBounds(bounds);
                        }
                    } else {
                         // No incidents
                         L.popup()
                            .setLatLng([40.7128, -74.0060])
                            .setContent('<p style="color:black">No active incidents found.</p>')
                            .openOn(map);
                    }
                });
            </script>
        </main>
    </div>
</body>
</html>

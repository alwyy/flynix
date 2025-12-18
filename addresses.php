<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success_msg = '';
$error_msg = '';

// Handle Add Address
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $label = $_POST['label'];
    $recipient = $_POST['recipient_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
    $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : null;
    $is_default = isset($_POST['is_default']) ? 1 : 0;
    
    try {
        if ($is_default) {
            // Unset other defaults
            $db->prepare("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?")->execute([$_SESSION['user_id']]);
        }
        
        $stmt = $db->prepare("INSERT INTO user_addresses (user_id, label, recipient_name, phone, address, latitude, longitude, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $label, $recipient, $phone, $address, $latitude, $longitude, $is_default]);
        
        $success_msg = 'Alamat berhasil ditambahkan.';
    } catch (Exception $e) {
        $error_msg = 'Gagal menambahkan alamat: ' . $e->getMessage();
    }
}

// Handle Set Default
if (isset($_GET['default_id'])) {
    try {
        $db->beginTransaction();
        $db->prepare("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?")->execute([$_SESSION['user_id']]);
        $db->prepare("UPDATE user_addresses SET is_default = 1 WHERE id = ? AND user_id = ?")->execute([$_GET['default_id'], $_SESSION['user_id']]);
        $db->commit();
        header('Location: addresses.php');
        exit();
    } catch (Exception $e) {
        $db->rollBack();
    }
}

// Handle Delete
if (isset($_POST['delete_id'])) {
    $stmt = $db->prepare("DELETE FROM user_addresses WHERE id = ? AND user_id = ?");
    $stmt->execute([$_POST['delete_id'], $_SESSION['user_id']]);
    $success_msg = 'Alamat berhasil dihapus.';
}

$pageTitle = 'Daftar Alamat - FLYNIX';
include 'includes/header.php';

// Get addresses
$stmt = $db->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$addresses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<style>
    #map {
        height: 300px;
        width: 100%;
        border-radius: 4px;
        margin-bottom: 15px;
        z-index: 1; /* Fix z-index issue in modal */
    }
    .leaflet-container {
        font-family: inherit;
    }
</style>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold mb-3" style="font-family: 'Bebas Neue', sans-serif; letter-spacing: 2px;">AKUN SAYA</h1>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-3 mb-4">
            <?php include 'includes/profile_sidebar.php'; ?>
        </div>
        
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Daftar Alamat</h4>
                        <button class="btn btn-dark btn-sm" onclick="openAddModal()">
                            <i class="fas fa-plus me-1"></i> Tambah Alamat
                        </button>
                    </div>
                    
                    <?php if ($success_msg): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
                    <?php endif; ?>
                    <?php if ($error_msg): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
                    <?php endif; ?>
                    
                    <?php if (empty($addresses)): ?>
                        <div class="text-center py-5 bg-light rounded">
                            <div class="mb-3"><i class="fas fa-map-marker-alt text-muted fa-3x"></i></div>
                            <p class="text-muted">Belum ada alamat tersimpan.</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($addresses as $addr): ?>
                                <div class="col-md-6">
                                    <div class="card h-100 <?php echo $addr['is_default'] ? 'border-dark' : 'border-light'; ?>">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between mb-2">
                                                <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($addr['label']); ?></h6>
                                                <?php if ($addr['is_default']): ?>
                                                    <span class="badge bg-dark">Utama</span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="mb-1 fw-bold"><?php echo htmlspecialchars($addr['recipient_name']); ?></p>
                                            <p class="mb-1 text-muted small"><?php echo htmlspecialchars($addr['phone']); ?></p>
                                            <p class="mb-3 text-muted small"><?php echo nl2br(htmlspecialchars($addr['address'])); ?></p>
                                            
                                            <div class="d-flex gap-2">
                                                <?php if (!$addr['is_default']): ?>
                                                    <a href="?default_id=<?php echo $addr['id']; ?>" class="btn btn-outline-dark btn-sm">Jadikan Utama</a>
                                                <?php endif; ?>
                                                <form method="POST" onsubmit="return confirm('Hapus alamat ini?');">
                                                    <input type="hidden" name="delete_id" value="<?php echo $addr['id']; ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                                </form>
                                                <?php if ($addr['latitude'] && $addr['longitude']): ?>
                                                    <a href="https://www.google.com/maps?q=<?php echo $addr['latitude']; ?>,<?php echo $addr['longitude']; ?>" target="_blank" class="btn btn-outline-secondary btn-sm" title="Lihat di Peta"><i class="fas fa-map-marked-alt"></i></a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Alamat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <input type="hidden" id="latitude" name="latitude">
                <input type="hidden" id="longitude" name="longitude">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Label Alamat</label>
                                <input type="text" name="label" class="form-control" placeholder="Rumah, Kantor, dll" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Penerima</label>
                                <input type="text" name="recipient_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Pilih Lokasi di Peta</label>
                                <div id="map"></div>
                                <small class="text-muted">Geser pin ke lokasi alamat Anda.</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap (Otomatis dari Peta)</label>
                        <textarea name="address" id="address" class="form-control" rows="3" required readonly></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_default" id="defaultCheck">
                        <label class="form-check-label" for="defaultCheck">Jadikan Alamat Utama</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let map, marker;

function initMap() {
    if (map) return; // Already initialized
    
    // Default to Indonesia (Jakarta center approx)
    const defaultLat = -6.2088;
    const defaultLng = 106.8456;
    
    map = L.map('map').setView([defaultLat, defaultLng], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    marker = L.marker([defaultLat, defaultLng], {
        draggable: true
    }).addTo(map);
    
    // Attempt to get user location
    if ("geolocation" in navigator) {
        navigator.geolocation.getCurrentPosition(position => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            map.setView([lat, lng], 15);
            marker.setLatLng([lat, lng]);
            updatePosition(lat, lng);
        });
    }

    // Event listeners
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        updatePosition(position.lat, position.lng);
    });
    
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updatePosition(e.latlng.lat, e.latlng.lng);
    });
}

function updatePosition(lat, lng) {
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;
    
    // Reverse Geocoding via Nominatim
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(response => response.json())
        .then(data => {
            if (data.display_name) {
                document.getElementById('address').value = data.display_name;
            }
        })
        .catch(error => console.error('Error:', error));
}

function openAddModal() {
    var myModal = new bootstrap.Modal(document.getElementById('addAddressModal'));
    myModal.show();
    
    // Leaflet needs map size check after modal is visible
    setTimeout(() => {
        initMap();
        map.invalidateSize();
    }, 500);
}
</script>

<?php include 'includes/footer.php'; ?>

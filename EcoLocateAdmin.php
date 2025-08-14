<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php?error=unauthorized");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoLocate Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html, body {
        background-color: #F5EFE6;
    }
  </style>
</head>
<body>
    <div class="page-wrapper">
        <div id="header">
            <div style="display: flex; align-items: center;">
                <img src="images/EcoLocate Logo.png" alt="Logo of EcoLocate" height="65px" width="65px">
                <h1 id="title">EcoLocate</h1>
                <span class="park-badge">Admin Dashboard</span>
            </div>
            <div id="admin-link">
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>

        <div id="map">
            <img src="images/Map.png" alt="MAP">
        </div>

        <div class="edit-section">
            <h4>Edit Map Image</h4>
            <form action="upload_map.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="map_image" class="form-control" accept="image/*" required>
                <button type="submit" class="btn"><i class="fas fa-map"></i> Upload New Map</button>
            </form>
        </div>

        <h3 id="cards-title">Trees That Can Be Found in the Cavite State University Agri-Eco Tourism Park</h3>

        <div id="filter-bar" class="filter-bar-container">
        <div class="filter-group">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search tree name">
        </div>

        <div class="filter-group">
            <i class="fas fa-leaf"></i>
            <select id="statusSelect">
            <option value="">All Statuses</option>
            <option value="Not Threatened">Not Threatened</option>
            <option value="Least Concern">Least Concern</option>
            <option value="Near Threatened">Near Threatened</option>
            <option value="Vulnerable">Vulnerable</option>
            <option value="At Risk">At Risk</option>
            <option value="Endangered">Endangered</option>
            <option value="Critically Endangered">Critically Endangered</option>
            </select>
        </div>

        <button onclick="fetchFilteredTrees()">
            <i class="fas fa-filter"></i> Filter
        </button>
        </div>

        <div class="container mt-3 text-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addTreeModal"><i class="fas fa-tree"></i> Add Tree</button>
        </div>

        <div class="container mt-4">
            <div class="row" id="treeCards">
            <?php
            $mysqli = new mysqli("localhost", "root", "", "EcoLocate");

            if ($mysqli->connect_error) {
                die("Connection failed: " . $mysqli->connect_error);
            }

            // Fetch tree records
            $result = $mysqli->query("SELECT * FROM trees");

            while ($tree = $result->fetch_assoc()) {
                // Determine badge color based on conservation status
                $status = strtolower($tree['conservation_status']);
                $badgeClass = 'bg-secondary'; // default

                if (in_array($status, ['critically endangered', 'endangered'])) {
                    $badgeClass = 'bg-danger'; // red
                } elseif (in_array($status, ['vulnerable', 'near threatened', 'at risk'])) {
                    $badgeClass = 'bg-warning text-dark'; // yellow
                } elseif (in_array($status, ['least concern', 'not threatened'])) {
                    $badgeClass = 'bg-success'; // green
                }

                echo '
                <div class="col-md-3 mb-4">
                    <div class="card h-100 tree-card" data-id="' . $tree['id'] . '">
                        <img src="' . $tree['image_path'] . '" class="card-img-top" alt="Tree Info">
                        <div class="card-body">
                            <div class="tree-fields">
                                <h5 class="card-title">' . $tree['common_name'] . ' Tree</h5>
                                <p class="card-text"><strong>Common Name:</strong> <span class="common-name">' . $tree['common_name'] . '</span></p>
                                <p class="card-text"><strong>Scientific Name:</strong> <span class="scientific-name">' . $tree['scientific_name'] . '</span></p>
                                <p class="card-text"><strong>Native to the Philippines:</strong> <span class="native-to-ph">' . ($tree['native_to_ph'] ? 'Yes' : 'No') . '</span></p>
                                <p class="card-text"><strong>Flowering/Fruiting Season:</strong> <span class="flowering-season">' . $tree['flowering_season'] . '</span></p>
                                <p class="card-text"><strong>Ecological Role:</strong> <span class="ecological-role">' . $tree['ecological_role'] . '</span></p>
                                <p class="card-text"><strong>Local Uses:</strong> <span class="local-uses">' . $tree['local_uses'] . '</span></p>
                                <p class="card-text"><strong>Environmental Impact:</strong> <span class="environmental-impact">' . $tree['environmental_impact'] . '</span></p>
                                <p class="card-text"><strong>Propagation Tips:</strong> <span class="propagation-tips">' . $tree['propagation_tips'] . '</span></p>
                                <span class="badge ' . $badgeClass . '">' . ucfirst($tree['conservation_status']) . '</span>
                            </div><br>
                                <button class="btn btn-outline-primary btn-sm edit-btn" onclick="editCard(this)"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-success btn-sm save-btn" onclick="saveCard(this)" style="display:none;"><i class="fas fa-save"></i> Save</button>
                                <button class="btn btn-danger btn-sm cancel-btn" onclick="cancelEdit(this)" style="display:none;"><i class="fas fa-times"></i> Cancel</button>
                            <div class="edit-fields" style="display:none;">
                                <input type="text" class="form-control mb-2 common-name-input" value="' . $tree['common_name'] . '">
                                <input type="text" class="form-control mb-2 scientific-name-input" value="' . $tree['scientific_name'] . '">
                                <input type="text" class="form-control mb-2 flowering-season-input" value="' . $tree['flowering_season'] . '">
                                <input type="text" class="form-control mb-2 ecological-role-input" value="' . $tree['ecological_role'] . '">
                                <input type="text" class="form-control mb-2 local-uses-input" value="' . $tree['local_uses'] . '">
                                <input type="text" class="form-control mb-2 environmental-impact-input" value="' . $tree['environmental_impact'] . '">
                                <input type="text" class="form-control mb-2 propagation-tips-input" value="' . $tree['propagation_tips'] . '">
                                <input type="text" class="form-control mb-2 conservation-status-input" value="' . $tree['conservation_status'] . '">
                                <div class="form-check mb-2">
                                    <input class="form-check-input native-to-ph-input" type="checkbox" ' . ($tree['native_to_ph'] ? 'checked' : '') . '>
                                    <label class="form-check-label">Native to PH</label>
                                </div>
                                <button class="btn btn-danger btn-sm delete-btn" onclick="deleteTree(this)"><i class="fas fa-trash"></i> Delete</button>
                            </div>
                        </div>
                    </div>
                </div>';
            }

            $mysqli->close();
            ?>
            </div>
        </div>

        <div class="modal fade" id="addTreeModal" tabindex="-1" aria-labelledby="addTreeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addTreeModalLabel">Add New Tree</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="add-tree-form">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-common-name" placeholder="Common Name" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-scientific-name" placeholder="Scientific Name" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-conservation-status" placeholder="Conservation Status" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-image-path" placeholder="Image Path: images/">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-flowering-season" placeholder="Flowering/Fruiting Season">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-ecological-role" placeholder="Ecological Role">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-local-uses" placeholder="Local Uses">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-environmental-impact" placeholder="Environmental Impact">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="add-propagation-tips" placeholder="Propagation Tips">
                            </div>
                            <div class="col-md-6 mb-2 form-check">
                                <input type="checkbox" class="form-check-input" id="add-native-to-ph">
                                <label class="form-check-label" for="add-native-to-ph">Native to PH</label>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times"></i> Cancel</button>
                        <button class="btn btn-success btn-sm add-btn" onclick="addTree()"><i class="fas fa-tree"></i> Add New Tree</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="download">
            <p>To download the <strong>EcoLocate App</strong>, click the link or scan the QR code below:</p>
            <a href="https://example.com/ecolocate-app" class="download-btn" target="_blank">Download EcoLocate</a>
            <img src="ecolocate-qr.png" alt="EcoLocate QR Code" class="qr-image" />
        </div>

        <div class="edit-section" style="width: 80%;">
            <h4>Edit QR Code</h4>
            <form action="upload_qr.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="qr_image" class="form-control" accept="image/*" required>
                <button type="submit" class="btn"><i class="fas fa-qrcode"></i> Upload QR Code</button>
            </form>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && document.activeElement === searchInput) {
                e.preventDefault();
                fetchFilteredTrees();
            }
        });

        function fetchFilteredTrees() {
        const search = document.getElementById('searchInput').value;
        const status = document.getElementById('statusSelect').value;

        fetch(`search-filter.php?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}`)
            .then(res => res.json())
            .then(data => {
            const container = document.getElementById('treeCards');
            container.innerHTML = ''; // Clear existing cards

            if (data.length === 0) {
                container.innerHTML = '<p class="text-center">No trees found matching your filters.</p>';
                return;
            }

            data.forEach(tree => {
                const status = tree.conservation_status.toLowerCase();
                let badgeClass = 'bg-secondary';

                if (['critically endangered', 'endangered'].includes(status)) {
                badgeClass = 'bg-danger';
                } else if (['vulnerable', 'near threatened', 'at risk'].includes(status)) {
                badgeClass = 'bg-warning text-dark';
                } else if (['least concern', 'not threatened'].includes(status)) {
                badgeClass = 'bg-success';
                }

                const card = document.createElement('div');
                card.className = 'col-md-3 mb-4';
                card.innerHTML = `
                <div class="card h-100">
                    <img src="${tree.image_path}" class="card-img-top" alt="Tree Info">
                    <div class="card-body">
                    <h5 class="card-title">${tree.common_name} Tree</h5>
                    <p class="card-text"><strong>Common Name:</strong> ${tree.common_name}</p>
                    <p class="card-text"><strong>Scientific Name:</strong> ${tree.scientific_name}</p>
                    <p class="card-text"><strong>Native to the Philippines:</strong> ${tree.native_to_ph}</p>
                    <span class="badge ${badgeClass}">${tree.conservation_status}</span>
                    </div>
                </div>
                `;
                container.appendChild(card);
            });
            })
            .catch(err => console.error('Fetch error:', err));
        }

        function addTree() {
        const data = {
            common_name: document.querySelector('#add-common-name').value,
            scientific_name: document.querySelector('#add-scientific-name').value,
            conservation_status: document.querySelector('#add-conservation-status').value,
            image_path: document.querySelector('#add-image-path').value,
            native_to_ph: document.querySelector('#add-native-to-ph').checked ? 1 : 0,
            flowering_season: document.querySelector('#add-flowering-season').value,
            ecological_role: document.querySelector('#add-ecological-role').value,
            local_uses: document.querySelector('#add-local-uses').value,
            environmental_impact: document.querySelector('#add-environmental-impact').value,
            propagation_tips: document.querySelector('#add-propagation-tips').value
        };

        fetch('add-tree.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success') {
            alert('Tree added successfully!');
            location.reload(); // Or dynamically insert the new card if you want smoother UX
            } else {
            alert('Error: ' + res.message);
            }
        });
        }

        function editCard(btn) {
        const card = btn.closest('.tree-card');
            card.querySelector('.tree-fields').style.display = 'none';
            card.querySelector('.edit-fields').style.display = 'block';
            card.querySelector('.edit-btn').style.display = 'none';
            card.querySelector('.save-btn').style.display = 'inline-block';
            card.querySelector('.cancel-btn').style.display = 'inline-block';
        }

        function cancelEdit(btn) {
        const card = btn.closest('.tree-card');
            card.querySelector('.tree-fields').style.display = 'block';
            card.querySelector('.edit-fields').style.display = 'none';
            card.querySelector('.edit-btn').style.display = 'inline-block';
            card.querySelector('.save-btn').style.display = 'none';
            card.querySelector('.cancel-btn').style.display = 'none';
        }

        function getBadgeClass(status) {
        const s = status.toLowerCase();
            if (['critically endangered', 'endangered'].includes(s)) return 'bg-danger';
            if (['vulnerable', 'near threatened', 'at risk'].includes(s)) return 'bg-warning text-dark';
            if (['least concern', 'not threatened'].includes(s)) return 'bg-success';
            return 'bg-secondary';
        }

        function saveCard(btn) {
            const card = btn.closest('.tree-card');
            const id = card.dataset.id;

            const data = {
                id,
                common_name: card.querySelector('.common-name-input').value,
                scientific_name: card.querySelector('.scientific-name-input').value,
                flowering_season: card.querySelector('.flowering-season-input').value,
                ecological_role: card.querySelector('.ecological-role-input').value,
                local_uses: card.querySelector('.local-uses-input').value,
                environmental_impact: card.querySelector('.environmental-impact-input').value,
                propagation_tips: card.querySelector('.propagation-tips-input').value,
                conservation_status: card.querySelector('.conservation-status-input').value,
                native_to_ph: card.querySelector('.native-to-ph-input').checked ? 1 : 0
            };

            fetch('update-tree.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(data)
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    // Update card title
                    card.querySelector('.card-title').textContent = `${data.common_name} Tree`;
                    
                    // Update all visible fields
                    card.querySelector('.common-name').textContent = data.common_name;
                    card.querySelector('.scientific-name').textContent = data.scientific_name;
                    card.querySelector('.flowering-season').textContent = data.flowering_season;
                    card.querySelector('.ecological-role').textContent = data.ecological_role;
                    card.querySelector('.local-uses').textContent = data.local_uses;
                    card.querySelector('.environmental-impact').textContent = data.environmental_impact;
                    card.querySelector('.propagation-tips').textContent = data.propagation_tips;
                    card.querySelector('.native-to-ph').textContent = data.native_to_ph ? 'Yes' : 'No';

                    // Update conservation status badge
                    const badge = card.querySelector('.badge');
                    badge.textContent = data.conservation_status;
                    badge.className = 'badge ' + getBadgeClass(data.conservation_status);

                    // Also update the input fields to maintain consistency
                    card.querySelector('.common-name-input').value = data.common_name;
                    card.querySelector('.scientific-name-input').value = data.scientific_name;
                    card.querySelector('.flowering-season-input').value = data.flowering_season;
                    card.querySelector('.ecological-role-input').value = data.ecological_role;
                    card.querySelector('.local-uses-input').value = data.local_uses;
                    card.querySelector('.environmental-impact-input').value = data.environmental_impact;
                    card.querySelector('.propagation-tips-input').value = data.propagation_tips;
                    card.querySelector('.conservation-status-input').value = data.conservation_status;
                    card.querySelector('.native-to-ph-input').checked = data.native_to_ph;

                    // Show success message
                    const successAlert = document.createElement('div');
                    successAlert.className = 'alert alert-success position-fixed top-0 start-50 translate-middle-x mt-3';
                    successAlert.style.zIndex = '1000';
                    successAlert.innerHTML = `
                        <i class="fas fa-check-circle"></i> Tree information updated successfully!
                        <button type="button" class="btn-close float-end" data-bs-dismiss="alert"></button>
                    `;
                    document.body.appendChild(successAlert);

                    // Remove alert after 3 seconds
                    setTimeout(() => {
                        successAlert.remove();
                    }, 3000);

                    cancelEdit(btn); // Exit edit mode
                } else {
                    // Show error message
                    const errorAlert = document.createElement('div');
                    errorAlert.className = 'alert alert-danger position-fixed top-0 start-50 translate-middle-x mt-3';
                    errorAlert.style.zIndex = '1000';
                    errorAlert.innerHTML = `
                        <i class="fas fa-exclamation-circle"></i> Update failed: ${res.message}
                        <button type="button" class="btn-close float-end" data-bs-dismiss="alert"></button>
                    `;
                    document.body.appendChild(errorAlert);

                    // Remove alert after 3 seconds
                    setTimeout(() => {
                        errorAlert.remove();
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Show error message
                const errorAlert = document.createElement('div');
                errorAlert.className = 'alert alert-danger position-fixed top-0 start-50 translate-middle-x mt-3';
                errorAlert.style.zIndex = '1000';
                errorAlert.innerHTML = `
                    <i class="fas fa-exclamation-circle"></i> An error occurred while updating the tree information.
                    <button type="button" class="btn-close float-end" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(errorAlert);

                // Remove alert after 3 seconds
                setTimeout(() => {
                    errorAlert.remove();
                }, 3000);
            });
        }

        function deleteTree(btn) {
        const card = btn.closest('.tree-card');
        const id = card.dataset.id;

        if (!confirm('Are you sure you want to delete this tree?')) return;

        fetch('delete-tree.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ id })
        })
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success') {
            card.remove(); // Instantly remove the card from the UI
            } else {
            alert('Error: ' + res.message);
            }
        });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
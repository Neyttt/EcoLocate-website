<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EcoLocate Public Website</title>
  <link rel="stylesheet" href="public.css">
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
        <img src="images/EcoLocate Logo.png" alt="Logo of EcoLocate">
        <h1 id="title">EcoLocate</h1>
        <span class="park-badge">Agri-Eco Tourism Park Project</span>
      </div>
    </div>

    <div id="map">
      <img src="images/Map.png" alt="MAP">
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

    <div class="container-fluid mt-4">
      <div class="content-wrapper">
        <div class="row" id="treeCards">
          <?php
          $mysqli = new mysqli("localhost", "root", "", "EcoLocate");

          if ($mysqli->connect_error) {
              die("Connection failed: " . $mysqli->connect_error);
          }

          $result = $mysqli->query("SELECT * FROM trees");

          while ($tree = $result->fetch_assoc()) {
              $status = strtolower($tree['conservation_status']);
              $badgeClass = 'bg-secondary';

              if (in_array($status, ['critically endangered', 'endangered'])) {
                  $badgeClass = 'bg-danger';
              } elseif (in_array($status, ['vulnerable', 'near threatened', 'at risk'])) {
                  $badgeClass = 'bg-warning text-dark';
              } elseif (in_array($status, ['least concern', 'not threatened'])) {
                  $badgeClass = 'bg-success';
              }

              echo '
              <div class="col-md-3 mb-4">
                <div class="card h-100">
                  <img src="' . $tree['image_path'] . '" class="card-img-top" alt="Tree Info">
                  <div class="card-body">
                    <h5 class="card-title">' . $tree['common_name'] . ' Tree</h5>
                    <p class="card-text"><strong>Common Name:</strong> ' . $tree['common_name'] . '</p>
                    <p class="card-text"><strong>Scientific Name:</strong> ' . $tree['scientific_name'] . '</p>
                    <p class="card-text"><strong>Native to the Philippines:</strong> ' . ($tree['native_to_ph'] ? 'Yes' : 'No') . '</p>
                    <span class="badge ' . $badgeClass . '">' . ucfirst($tree['conservation_status']) . '</span>
                  </div>
                </div>
              </div>';
          }

          $mysqli->close();
          ?>
        </div>
      </div>
    </div>

    <div id="download">
      <p>To download the <strong>EcoLocate App</strong>, click the link or scan the QR code below:</p>
      <a href="https://example.com/ecolocate-app" class="download-btn" target="_blank">Download EcoLocate</a>
      <img src="ecolocate-qr.png" alt="EcoLocate QR Code" class="qr-image" />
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
    </script>
</body>
</html>
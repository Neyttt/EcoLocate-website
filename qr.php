<!DOCTYPE html>
<html>
<head>
  <title>Tree QR Codes</title>
  <script src="qrcode.min.js"></script>
  <style>
    .qr-container { display: flex; flex-wrap: wrap; gap: 20px; }
    .qr-box { text-align: center; padding: 10px; border: 1px solid #ccc; border-radius: 8px; }
  </style>
</head>
<body>
  <h1>Tree QR Codes</h1>
  <div class="qr-container" id="qrContainer"></div>

  <script>
    const token = 'mySuperSecretToken123'; // Your secret token
    const container = document.getElementById('qrContainer');

    fetch('get-trees.php')
      .then(res => res.json())
      .then(response => {
        if(response.status !== 'success') {
          console.error('Failed to fetch trees');
          return;
        }

        const trees = response.data;
        trees.forEach(tree => {
          const url = `https://yourdomain.com/qr.php?id=${tree.id}&token=${token}`;

          const box = document.createElement('div');
          box.className = 'qr-box';

          const title = document.createElement('div');
          title.textContent = tree.common_name || `Tree ${tree.id}`;
          box.appendChild(title);

          const qrDiv = document.createElement('div');
          box.appendChild(qrDiv);

          new QRCode(qrDiv, { text: url, width: 128, height: 128 });

          container.appendChild(box);
        });
      })
      .catch(err => console.error('Error fetching trees:', err));
  </script>
</body>
</html>

<?php
// leafletjs.php
// pastikan file ini disimpan di folder htdocs yang sama dengan projectmu

// --- setting database ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "latihan_8";          
$table = "data_kecamatan";    

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi DB gagal: " . $conn->connect_error);
}

// ambil data dari tabel
$sql = "SELECT * FROM `$table`";
$res = $conn->query($sql);

$markers = [];
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $kec = isset($r['kecamatan']) ? $r['kecamatan'] : null;
        $lat = isset($r['latitude']) ? $r['latitude'] : null;
        $lng = isset($r['longitude']) ? $r['longitude'] : null;
        $luas = isset($r['luas']) ? $r['luas'] : null;
        $pop = isset($r['jumlah_penduduk']) ? $r['jumlah_penduduk'] : null;
        $id = isset($r['id']) ? $r['id'] : null;

        // validasi lat/lng numeric
        if ($lat !== null && $lng !== null && is_numeric($lat) && is_numeric($lng)) {
            $markers[] = [
                'id' => $id,
                'kecamatan' => $kec,
                'lat' => (float)$lat,
                'lng' => (float)$lng,
                'luas' => $luas,
                'penduduk' => is_numeric($pop) ? (int)$pop : null
            ];
        }
    }
}
$conn->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Peta Kecamatan — Leaflet</title>

  <!-- Leaflet CSS / JS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  <style>
    html,body { height:100%; margin:0; }
    #map { width:100%; height:100vh; }
    .legend { background:#fff; padding:8px; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,0.3); }
    .legend div { margin:4px 0; font-size:14px; }
    .popup-title { font-weight:700; margin-bottom:6px; }
  </style>
</head>
<body>
  <div id="map"></div>

  <script>
    // Data markers dari PHP (aman: json_encode)
    const markers = <?php echo json_encode($markers, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;

    // Inisialisasi peta (center di Yogyakarta - sesuaikan jika perlu)
    const map = L.map('map').setView([-7.75, 110.37], 11);

    // Tile layer OSM
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // fungsi untuk memilih warna marker berdasarkan jumlah penduduk
    function getColorByPop(pop) {
      if (pop === null) return '#2b7bba';     // default biru
      if (pop > 100000) return '#d32f2f';     // merah kuat
      if (pop > 50000)  return '#fb8c00';     // oranye
      if (pop > 20000)  return '#fbc02d';     // kuning
      return '#43a047';                      // hijau
    }

    // buat custom circle marker style
    function makeCircleMarker(feature) {
      const pop = feature.penduduk;
      const color = getColorByPop(pop);
      const radius = Math.max(6, Math.min(18, (pop ? Math.sqrt(pop)/50 : 8)));
      return L.circleMarker([feature.lat, feature.lng], {
        radius: radius,
        fillColor: color,
        color: '#ffffff',
        weight: 1,
        opacity: 1,
        fillOpacity: 0.9
      });
    }

    // tambahkan markers
    const group = L.featureGroup();
    markers.forEach(item => {
      // skip kalau lat/lng invalid (seharusnya sudah disaring di PHP)
      if (typeof item.lat !== 'number' || typeof item.lng !== 'number') return;

      const marker = makeCircleMarker(item).addTo(map);

      // popup: pastikan menampilkan nama kecamatan (tidak null)
      const name = item.kecamatan ? item.kecamatan : '(Nama kosong)';
      const luas = (item.luas !== null && item.luas !== '') ? item.luas + ' km²' : '—';
      const penduduk = (item.penduduk !== null) ? item.penduduk.toLocaleString() : '—';

      const popupHtml = `
        <div>
          <div class="popup-title">${escapeHtml(name)}</div>
          <div><strong>Luas:</strong> ${escapeHtml(luas)}</div>
          <div><strong>Penduduk:</strong> ${escapeHtml(penduduk)}</div>
        </div>
      `;
      marker.bindPopup(popupHtml);
      group.addLayer(marker);
    });

    group.addTo(map);

    // atur zoom/center agar semua marker terlihat
    if (group.getLayers().length > 0) {
      map.fitBounds(group.getBounds().pad(0.15));
    }

    // helper untuk escape html agar aman
    function escapeHtml(str) {
      if (str === null || str === undefined) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    // tambahkan legend kecil
    const legend = L.control({position: 'bottomright'});
    legend.onAdd = function(map) {
      const div = L.DomUtil.create('div','legend');
      div.innerHTML = '<b>Legenda (penduduk)</b>';
      div.innerHTML += '<div><span style="display:inline-block;width:12px;height:12px;background:#d32f2f;margin-right:6px;"></span> >100.000</div>';
      div.innerHTML += '<div><span style="display:inline-block;width:12px;height:12px;background:#fb8c00;margin-right:6px;"></span> 50.001 - 100.000</div>';
      div.innerHTML += '<div><span style="display:inline-block;width:12px;height:12px;background:#fbc02d;margin-right:6px;"></span> 20.001 - 50.000</div>';
      div.innerHTML += '<div><span style="display:inline-block;width:12px;height:12px;background:#43a047;margin-right:6px;"></span> <=20.000</div>';
      return div;
    };
    legend.addTo(map);
  </script>
</body>
</html>

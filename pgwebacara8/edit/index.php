<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Edit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #0a0f2c;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      background: #10163f;
      border: 1px solid #1a237e;
      box-shadow: 0 0 10px rgba(0, 162, 255, 0.4);
    }
    .btn-primary {
      background-color: #2196f3;
      border-color: #2196f3;
    }
    .btn-primary:hover {
      background-color: #0d47a1;
      border-color: #0d47a1;
    }
    label {
      color: #90caf9;
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow-lg" style="width: 420px;">
  <h3 class="text-center mb-4 text-primary fw-bold">Form Edit Data</h3>

  <?php
    // Koneksi database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "latihan_8";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("<div class='alert alert-danger'>Koneksi gagal: " . $conn->connect_error . "</div>");
    }

    $id = $_GET['id'];
    $sql = "SELECT * FROM data_kecamatan WHERE id = $id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "<form action='edit.php' onsubmit='return validateForm()' method='post'>";
        while($row = $result->fetch_assoc()) {
            echo "<input type='hidden' name='id' value='".$row['id']."'>";
            echo "<div class='mb-3'><label>Kecamatan:</label><input type='text' class='form-control' name='kecamatan' value='".$row['kecamatan']."'></div>";
            echo "<div class='mb-3'><label>Longitude:</label><input type='text' class='form-control' name='longitude' value='".$row['longitude']."'></div>";
            echo "<div class='mb-3'><label>Latitude:</label><input type='text' class='form-control' name='latitude' value='".$row['latitude']."'></div>";
            echo "<div class='mb-3'><label>Luas:</label><input type='text' id='luas' class='form-control' name='luas' value='".$row['luas']."'></div>";
            echo "<div class='mb-3'><label>Jumlah Penduduk:</label><input type='text' class='form-control' name='jumlah_penduduk' value='".$row['jumlah_penduduk']."'></div>";
        }
        echo "<button type='submit' class='btn btn-primary w-100'>Simpan Perubahan</button>";
        echo "</form>";
    } else {
        echo "<div class='alert alert-warning'>Data tidak ditemukan.</div>";
    }
  ?>

  <p id="informasi" class="mt-3 text-warning"></p>
</div>

<script>
function validateForm() {
    let luas = document.getElementById("luas").value;
    let text = "";
    if (isNaN(luas) || luas < 1) {
        text = "Data luas harus angka dan tidak boleh bernilai negatif!";
        event.preventDefault();
    }
    document.getElementById("informasi").innerHTML = text;
}
</script>

</body>
</html>

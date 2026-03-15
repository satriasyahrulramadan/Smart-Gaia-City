<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Citizen Report - GaiaCity</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- FONT -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- MAP -->
    <link
      rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />

    <style>
      * {
        box-sizing: border-box;
        font-family: "Inter", sans-serif;
      }

      ::placeholder {
        color: white;
        font-weight: 200;
      }

      body {
        margin: 0;
        background: #234d61;
        background: linear-gradient(
          157deg,
          rgba(35, 77, 97, 1) 0%,
          rgba(97, 199, 140, 1) 94%,
          rgba(237, 221, 83, 1) 100%
        );
        background-attachment: fixed;
        color: #fff;
      }

      .container {
        max-width: 1100px;
        margin: auto;
        padding: 24px;
      }

      .glass {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      }

      .navbar {
        position: sticky;
        top: 0;
        z-index: 1000;
        padding: 16px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
      }

      .nav-left .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 20px;
        font-weight: 700;
        background: linear-gradient(to right, #10b981, #0ea5e9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      nav img {
        width: 50px;
        height: 50px;
      }
      .nav-menu {
        list-style: none;
        display: flex;
        gap: 20px;
        padding: 0;
        margin: 0;
      }

      .nav-menu a {
        color: #fff;
        text-decoration: none;
        opacity: 0.85;
        font-weight: 500;
      }

      .nav-menu a:hover {
        opacity: 1;
      }

      .nav-btn {
        padding: 8px 14px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
      }
      /* ===== FORM ===== */
      h2 {
        margin-top: 0;
      }

      label {
        display: block;
        margin: 16px 0 6px;
        font-weight: 600;
      }

      select,
      textarea,
      input {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: none;
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        outline: none;
      }

      textarea {
        resize: vertical;
        min-height: 120px;
      }

      /* ===== UPLOAD ===== */
      .dropzone {
        border: 2px dashed rgba(255, 255, 255, 0.4);
        padding: 20px;
        border-radius: 16px;
        text-align: center;
        cursor: pointer;
      }

      .preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 10px;
        margin-top: 12px;
      }

      .preview img {
        width: 100%;
        border-radius: 10px;
        object-fit: cover;
      }

      /* ===== MAP ===== */
      #map {
        height: 280px;
        border-radius: 16px;
        margin-top: 12px;
      }

      /* ===== BUTTON ===== */
      .submit-btn {
        margin-top: 24px;
        padding: 14px;
        width: 100%;
        border-radius: 14px;
        border: none;
        font-weight: 700;
        font-size: 16px;
        background: linear-gradient(to right, #10b981, #0ea5e9);
        color: #fff;
        cursor: pointer;
      }
    </style>
  </head>

  <body>
    <!-- NAVBAR -->
    <nav class="navbar glass">
      <div class="nav-left">
        <span class="logo"
          ><img src="https://png.pngtree.com/png-clipart/20230623/original/pngtree-environmental-protection-natural-environment-logo-vector-png-image_9204796.png" alt="" />
          GaiaCity</span
        >
      </div>

      <ul class="nav-menu">
        <li><a href="../Citizen_Dashboard/index.html">Dashboard</a></li>
        <li>
          <a
            href="#"
            style="
              background-color: #10b98199;
              padding: 4px 10px;
              border-radius: 20px;
            "
            >Reports</a
          >
        </li>
        <li>
          <a href="../My_Report/index.html">My Reports</a>
        </li>
        <li><a href="#">Leaderboard</a></li>
        <li><a href="#">Profile</a></li>
      </ul>

      <div class="nav-right">
        <button class="nav-btn">Logout</button>
      </div>
    </nav>
    >

    <div class="container">
      <div class="glass" style="padding: 24px">
        <h2>Laporkan Kondisi Lingkungan</h2>

        <!-- REPORT TYPE -->
        <label>Jenis Laporan</label>
        <select required>
          <option>Polusi Tinggi</option>
          <option>Area Gersang</option>
          <option>Pohon Mati</option>
          <option>Lainnya</option>
        </select>

        <!-- UPLOAD -->
        <label>Upload Foto</label>
        <div class="dropzone" onclick="fileInput.click()">
          Drag & Drop atau Klik untuk Upload
          <input type="file" id="fileInput" multiple hidden />
        </div>
        <div class="preview" id="preview"></div>

        <!-- LOCATION -->
        <label>Lokasi (GPS)</label>
        <input placeholder="Alamat (opsional)" />
        <div id="map"></div>

        <!-- DESC -->
        <label>Deskripsi</label>
        <textarea
          style="color: white"
          placeholder="Jelaskan kondisi yang Anda temukan..."
        ></textarea>

        <button class="submit-btn">Kirim Laporan</button>
      </div>
    </div>

    <!-- MAP -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
      const map = L.map("map").setView([-6.9175, 107.6191], 13);
      L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png").addTo(
        map
      );

      let marker;
      map.on("click", (e) => {
        if (marker) map.removeLayer(marker);
        marker = L.marker(e.latlng).addTo(map);
      });
    </script>

    <!-- IMAGE PREVIEW -->
    <script>
      const input = document.getElementById("fileInput");
      const preview = document.getElementById("preview");

      input.addEventListener("change", () => {
        preview.innerHTML = "";
        [...input.files].forEach((file) => {
          const img = document.createElement("img");
          img.src = URL.createObjectURL(file);
          preview.appendChild(img);
        });
      });
    </script>
  </body>
</html>

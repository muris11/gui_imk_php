<?php
// index.php - Tugas Individu: Form Input dengan Komponen GUI & Penyimpanan
require_once __DIR__ . '/config/db.php';

// Start session and set secure cookie params
session_set_cookie_params([
  'httponly' => true,
  'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
  'samesite' => 'Strict',
]);
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$successMsg = "";
$errorMsg   = "";

// PROSES FORM SUBMIT (INSERT)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Verify CSRF token
  if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $errorMsg = "Token CSRF tidak valid. Silakan refresh halaman dan coba lagi.";
  } else {
    // Handle delete
    if (isset($_POST['delete_id']) && intval($_POST['delete_id']) > 0) {
      $deleteId = intval($_POST['delete_id']);
      $stmt = $conn->prepare("DELETE FROM form_data WHERE id=?");
      if ($stmt) {
        $stmt->bind_param("i", $deleteId);
        if ($stmt->execute()) {
          $successMsg = "Data berhasil dihapus!";
        } else {
          error_log('Delete error: ' . $stmt->error);
          $errorMsg = "Gagal menghapus data.";
        }
        $stmt->close();
      } else {
        $errorMsg = "Gagal menyiapkan statement delete.";
      }
    } else {
      $name     = trim($_POST['name'] ?? '');
      $age      = intval($_POST['age'] ?? 0);
      $gender   = $_POST['gender'] ?? '';
      $category = $_POST['category'] ?? '';
      $interestsArr = $_POST['interests'] ?? [];
      $hobbiesArr   = $_POST['hobbies'] ?? [];
      $mood     = intval($_POST['mood'] ?? 50);
      $notes    = trim($_POST['notes'] ?? '');

      $interests = implode(", ", $interestsArr);
      $hobbies   = implode(", ", $hobbiesArr);

      if ($name === '' || $age <= 0 || $gender === '' || $category === '') {
        $errorMsg = "Nama, umur, jenis kelamin, dan kategori wajib diisi.";
      } else {
        // Check if edit or insert
        if (isset($_POST['edit_id']) && intval($_POST['edit_id']) > 0) {
          // UPDATE
          $editId = intval($_POST['edit_id']);
          $stmt = $conn->prepare("UPDATE form_data SET name=?, age=?, gender=?, category=?, interests=?, hobbies=?, mood=?, notes=? WHERE id=?");
          if ($stmt) {
            $stmt->bind_param("sissssisi", $name, $age, $gender, $category, $interests, $hobbies, $mood, $notes, $editId);
            if ($stmt->execute()) {
              $successMsg = "Data berhasil diperbarui!";
            } else {
              $errorMsg = "Gagal memperbarui data: " . $stmt->error;
            }
            $stmt->close();
          } else {
            $errorMsg = "Gagal menyiapkan statement update.";
          }
        } else {
          // INSERT
          $stmt = $conn->prepare("INSERT INTO form_data (name, age, gender, category, interests, hobbies, mood, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
          if ($stmt) {
            $stmt->bind_param("sissssis", $name, $age, $gender, $category, $interests, $hobbies, $mood, $notes);
            if ($stmt->execute()) {
              $successMsg = "Data berhasil disimpan!";
            } else {
              $errorMsg = "Gagal menyimpan data: " . $stmt->error;
            }
            $stmt->close();
          } else {
            $errorMsg = "Gagal menyiapkan statement insert.";
          }
        }
      }
    }
  }
}

// Ambil data tersimpan
$rows = [];
$result = $conn->query("SELECT * FROM form_data ORDER BY created_at DESC");
if ($result && $result->num_rows > 0) {
  while ($r = $result->fetch_assoc()) {
    $rows[] = $r;
  }
}

include __DIR__ . '/partials/header.php';
?>

<section class="hero-intro">
  <div class="hero-badge">
    <span>📌 Tugas Individu</span>
    <span>PHP Native · MySQL · Komponen GUI Lengkap</span>
  </div>
  <h1 class="hero-title">Form Input Modern dengan Komponen GUI & Animasi Halus</h1>
  <p class="hero-subtitle">
    Form ini mengimplementasikan tombol, spin box, list box, combo box, radio button, check button,
    slider, icon, text box, dan editor box, lengkap dengan proses penyimpanan ke database MySQL serta
    tampilan output seperti website modern pada umumnya.
  </p>
  <div class="hero-author">
    <span>Dibuat oleh: Muhammad Rifqy Saputra</span>
    <span>NIM: 2307046</span>
    <span>Kelas: D4 SIKC 3B</span>
  </div>
  <div class="hero-tags">
    <span class="hero-tag">PHP Native</span>
    <span class="hero-tag">MySQL</span>
    <span class="hero-tag">Glassmorphism UI</span>
    <span class="hero-tag">Animated</span>
    <span class="hero-tag">Responsif</span>
  </div>
</section>

<!-- FORM -->
<section class="card" id="form-section">
  <div class="card-header">
    <div class="card-icon">📝</div>
    <div>
      <div class="card-title">
        Form Input Tugas Individu
        <span class="card-chip">Input & Simpan</span>
      </div>
      <div class="card-subtitle">
        Lengkapi data di bawah, lalu simpan untuk menyimpan ke database MySQL.
      </div>
    </div>
  </div>

  <?php if ($successMsg): ?>
    <div class="status status-success">
      ✅ <?= htmlspecialchars($successMsg); ?>
    </div>
  <?php endif; ?>

  <?php if ($errorMsg): ?>
    <div class="status status-error">
      ⚠️ <?= htmlspecialchars($errorMsg); ?>
    </div>
  <?php endif; ?>

  <form method="post" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">
    <!-- 8. ICON + 9. TEXT BOX -->
    <div class="form-group">
      <label><span class="icon">👤</span> Nama Lengkap <span class="required">*</span></label>
      <input type="text" name="name" class="input" placeholder="Masukkan nama kamu..." required>
    </div>

    <!-- 2. SPIN BOX (number) -->
    <div class="form-group">
      <label><span class="icon">🎂</span> Umur (Spin Box) <span class="required">*</span></label>
      <input type="number" name="age" class="input" min="1" max="120" value="20" required>
    </div>

    <!-- 5. RADIO BUTTON -->
    <div class="form-group">
      <label><span class="icon">⚧</span> Jenis Kelamin (Radio Button) <span class="required">*</span></label>
      <div class="radio-group">
        <label class="radio-item">
          <input type="radio" name="gender" value="Laki-laki" required> Laki-laki
        </label>
        <label class="radio-item">
          <input type="radio" name="gender" value="Perempuan"> Perempuan
        </label>
        <label class="radio-item">
          <input type="radio" name="gender" value="Lainnya"> Lainnya
        </label>
      </div>
    </div>

    <!-- 4. COMBO BOX -->
    <div class="form-group">
      <label><span class="icon">🏷️</span> Kategori (Combo Box) <span class="required">*</span></label>
      <select name="category" required>
        <option value="">-- Pilih kategori --</option>
        <option value="Mahasiswa">Mahasiswa</option>
        <option value="Dosen">Dosen</option>
        <option value="Staff">Staff</option>
        <option value="Umum">Umum</option>
      </select>
    </div>

    <!-- 3. LIST BOX -->
    <div class="form-group full-span">
      <label><span class="icon">📋</span> Minat Utama (List Box - multi select)</label>
      <select name="interests[]" size="4" multiple>
        <option value="AI & Machine Learning">AI & Machine Learning</option>
        <option value="Web Development">Web Development</option>
        <option value="Mobile Development">Mobile Development</option>
        <option value="IoT & Embedded">IoT & Embedded</option>
        <option value="UI/UX & Design">UI/UX & Design</option>
        <option value="Data Science">Data Science</option>
      </select>
      <small style="font-size:11px;color:#9ca3af;margin-top:2px;">
        Tekan <strong>Ctrl</strong> (atau Cmd di Mac) untuk memilih lebih dari satu.
      </small>
    </div>

    <!-- 6. CHECK BUTTON -->
    <div class="form-group full-span">
      <label><span class="icon">🎯</span> Hobi (Check Button)</label>
      <div class="checkbox-group">
        <label class="checkbox-item">
          <input type="checkbox" name="hobbies[]" value="Ngoding"> Ngoding
        </label>
        <label class="checkbox-item">
          <input type="checkbox" name="hobbies[]" value="Desain"> Desain
        </label>
        <label class="checkbox-item">
          <input type="checkbox" name="hobbies[]" value="Game"> Game
        </label>
        <label class="checkbox-item">
          <input type="checkbox" name="hobbies[]" value="Membaca"> Membaca
        </label>
        <label class="checkbox-item">
          <input type="checkbox" name="hobbies[]" value="Olahraga"> Olahraga
        </label>
      </div>
    </div>

    <!-- 7. SLIDER -->
    <div class="form-group full-span">
      <label><span class="icon">😊</span> Level Mood Hari Ini (Slider)</label>
      <div class="slider-row">
        <input
          type="range"
          name="mood"
          id="moodRange"
          min="0"
          max="100"
          value="50"
          oninput="document.getElementById('moodValue').innerText=this.value + '%';">
        <div class="slider-value" id="moodValue">50%</div>
      </div>
    </div>

    <!-- 10. EDITOR BOX -->
    <div class="form-group full-span">
      <label><span class="icon">📝</span> Catatan / Deskripsi Diri (Editor Box)</label>
      <div class="editor-box">
        <div class="editor-toolbar">
          <div class="editor-dots">
            <span class="editor-dot"></span>
            <span class="editor-dot"></span>
            <span class="editor-dot"></span>
          </div>
          <span>Simple Editor</span>
        </div>
        <textarea name="notes" placeholder="Ceritakan sedikit tentang dirimu, tujuan belajar, atau komentar lain..."></textarea>
      </div>
    </div>

    <!-- 1. TOMBOL TEKAN -->
    <div class="form-group full-span">
      <div class="btn-row">
        <button type="reset" class="btn btn-secondary">
          ↺ Reset
        </button>
        <button type="submit" class="btn btn-primary" id="submitBtn">
          <span id="btnText">💾 Simpan Data</span>
          <div id="btnLoader" class="btn-loader" style="display: none;">
            <div class="spinner"></div>
          </div>
        </button>
      </div>
    </div>
  </form>
</section>

<div style="margin-top: 2rem;"></div>

<!-- OUTPUT -->
<section class="card" id="output-section">
  <div class="card-header">
    <div class="card-icon" style="background:radial-gradient(circle at 0% 0%, #38bdf8, #0ea5e9);box-shadow:0 12px 25px rgba(14,165,233,0.6);">
      📊
    </div>
    <div>
      <div class="card-title">
        Data Tersimpan
        <span class="card-chip" style="background:var(--accent-blue-soft);color:#e0f2fe;border-color:rgba(56,189,248,.5);">
          MySQL Database
        </span>
      </div>
      <div class="card-subtitle">
        Menampilkan data yang telah disimpan dari form di atas.
      </div>
    </div>
  </div>

  <div class="output-header">
    <span>Riwayat Inputan</span>
    <span class="pill-badge"><?= count($rows); ?> entri</span>
  </div>

  <?php if (count($rows) === 0): ?>
    <div class="output-empty">
      Belum ada data tersimpan. Isi form dan klik <strong>"Simpan Data"</strong> untuk melihat di sini.
    </div>
  <?php else: ?>
    <div class="output-list">
      <?php foreach ($rows as $row): ?>
        <div class="output-item">
          <div class="output-content">
            <div class="output-main">
              <div class="output-item-header">
                <div class="output-name">
                  <?= htmlspecialchars($row['name']); ?>
                </div>
                <div class="output-pill">
                  <?= (int)$row['age']; ?> th · <?= htmlspecialchars($row['gender']); ?>
                </div>
              </div>
              <div class="output-row">
                <span>Kategori:</span>
                <strong><?= htmlspecialchars($row['category']); ?></strong>
              </div>
              <div class="output-row">
                <span>Minat:</span>
                <strong><?= htmlspecialchars($row['interests'] ?: '-'); ?></strong>
              </div>
            </div>
            <div class="output-secondary">
              <div class="output-row">
                <span>Hobi:</span>
                <strong><?= htmlspecialchars($row['hobbies'] ?: '-'); ?></strong>
              </div>
              <div class="output-row">
                <span>Mood:</span>
                <strong><?= (int)$row['mood']; ?>%</strong>
              </div>
              <div class="output-row" style="margin-top:4px;">
                <span>Waktu:</span>
                <strong><?= htmlspecialchars($row['created_at']); ?></strong>
              </div>
            </div>
          </div>
          <?php if (!empty($row['notes'])): ?>
            <div class="output-notes">
              <span style="color:#9ca3af;font-size:11px;">Catatan:</span><br>
              <?= nl2br(htmlspecialchars($row['notes'])); ?>
            </div>
          <?php endif; ?>
          <div class="output-actions">
            <button class="btn-action btn-edit" onclick="editRecord(<?= $row['id']; ?>)">
              ✏️ Edit
            </button>
            <button class="btn-action btn-delete" onclick="deleteRecord(<?= $row['id']; ?>)">
              🗑️ Hapus
            </button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Hidden delete form -->
<form id="deleteForm" method="post" style="display:none;">
  <input type="hidden" name="delete_id" id="deleteIdForm" value="">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">
</form>

<!-- Modal Edit -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Edit Data</h3>
      <button class="modal-close" onclick="closeModal()">&times;</button>
    </div>
    <form id="editForm" method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">
      <input type="hidden" name="edit_id" id="editId">

      <div class="form-group">
        <label><span class="icon">👤</span> Nama Lengkap</label>
        <input type="text" name="name" id="editName" class="input" required>
      </div>

      <div class="form-group">
        <label><span class="icon">🎂</span> Umur (Spin Box)</label>
        <input type="number" name="age" id="editAge" class="input" min="1" max="120" required>
      </div>

      <div class="form-group">
        <label><span class="icon">⚧</span> Jenis Kelamin (Radio Button)</label>
        <div class="radio-group">
          <label class="radio-item">
            <input type="radio" name="gender" value="Laki-laki" id="editGenderMale" required> Laki-laki
          </label>
          <label class="radio-item">
            <input type="radio" name="gender" value="Perempuan" id="editGenderFemale"> Perempuan
          </label>
          <label class="radio-item">
            <input type="radio" name="gender" value="Lainnya" id="editGenderOther"> Lainnya
          </label>
        </div>
      </div>

      <div class="form-group">
        <label><span class="icon">🏷️</span> Kategori (Combo Box)</label>
        <select name="category" id="editCategory" required>
          <option value="">-- Pilih kategori --</option>
          <option value="Mahasiswa">Mahasiswa</option>
          <option value="Dosen">Dosen</option>
          <option value="Staff">Staff</option>
          <option value="Umum">Umum</option>
        </select>
      </div>

      <div class="form-group full-span">
        <label><span class="icon">📋</span> Minat Utama (List Box - multi select)</label>
        <select name="interests[]" id="editInterests" size="4" multiple>
          <option value="AI & Machine Learning">AI & Machine Learning</option>
          <option value="Web Development">Web Development</option>
          <option value="Mobile Development">Mobile Development</option>
          <option value="IoT & Embedded">IoT & Embedded</option>
          <option value="UI/UX & Design">UI/UX & Design</option>
          <option value="Data Science">Data Science</option>
        </select>
      </div>

      <div class="form-group full-span">
        <label><span class="icon">🎯</span> Hobi (Check Button)</label>
        <div class="checkbox-group">
          <label class="checkbox-item">
            <input type="checkbox" name="hobbies[]" value="Ngoding" id="editHobbyCoding"> Ngoding
          </label>
          <label class="checkbox-item">
            <input type="checkbox" name="hobbies[]" value="Desain" id="editHobbyDesign"> Desain
          </label>
          <label class="checkbox-item">
            <input type="checkbox" name="hobbies[]" value="Game" id="editHobbyGame"> Game
          </label>
          <label class="checkbox-item">
            <input type="checkbox" name="hobbies[]" value="Membaca" id="editHobbyReading"> Membaca
          </label>
          <label class="checkbox-item">
            <input type="checkbox" name="hobbies[]" value="Olahraga" id="editHobbySport"> Olahraga
          </label>
        </div>
      </div>

      <div class="form-group full-span">
        <label><span class="icon">😊</span> Level Mood Hari Ini (Slider)</label>
        <div class="slider-row">
          <input type="range" name="mood" id="editMood" min="0" max="100" value="50" oninput="document.getElementById('editMoodValue').innerText=this.value + '%';">
          <div class="slider-value" id="editMoodValue">50%</div>
        </div>
      </div>

      <div class="form-group full-span">
        <label><span class="icon">📝</span> Catatan / Deskripsi Diri (Editor Box)</label>
        <div class="editor-box">
          <div class="editor-toolbar">
            <div class="editor-dots">
              <span class="editor-dot"></span>
              <span class="editor-dot"></span>
              <span class="editor-dot"></span>
            </div>
            <span>Simple Editor</span>
          </div>
          <textarea name="notes" id="editNotes" placeholder="Ceritakan sedikit tentang dirimu..."></textarea>
        </div>
      </div>

      <div class="form-group full-span">
        <div class="btn-row">
          <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
  // Fungsi untuk mengisi data ke form edit
  function editRecord(id) {
    var modal = document.getElementById("editModal");
    var form = document.getElementById("editForm");
    var data = <?= json_encode($rows); ?>;
    var record = data.find(function(r) {
      return r.id == id;
    });

    if (record) {
      form.edit_id.value = record.id;
      form.name.value = record.name;
      form.age.value = record.age;
      form.category.value = record.category;
      form.mood.value = record.mood;
      form.notes.value = record.notes;

      // Set gender
      document.querySelectorAll('input[name="gender"]').forEach(function(radio) {
        radio.checked = radio.value === record.gender;
      });

      // Set interests
      var interests = record.interests ? record.interests.split(", ") : [];
      var interestsEl = document.getElementById("editInterests");
      for (var i = 0; i < interestsEl.options.length; i++) {
        interestsEl.options[i].selected = interests.indexOf(interestsEl.options[i].value) !== -1;
      }

      // Set hobbies
      var hobbies = record.hobbies ? record.hobbies.split(", ") : [];
      document.querySelectorAll('#editForm input[name="hobbies[]"]').forEach(function(cb) {
        cb.checked = hobbies.indexOf(cb.value) !== -1;
      });

      // Update mood label
      document.getElementById("editMoodValue").innerText = form.mood.value + '%';

      modal.style.display = "block";
    }
  }

  // Fungsi untuk menutup modal
  function closeModal() {
    document.getElementById("editModal").style.display = "none";
  }

  // Tutup modal jika klik di luar
  window.onclick = function(event) {
    var modal = document.getElementById("editModal");
    if (event.target == modal) {
      closeModal();
    }
  }

  // Konfirmasi hapus
  function deleteRecord(id) {
    if (confirm("Anda yakin ingin menghapus data ini?")) {
      document.getElementById("deleteIdForm").value = id;
      document.getElementById("deleteForm").submit();
    }
  }
</script>

<?php
include __DIR__ . '/partials/footer.php';
?>
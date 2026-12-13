
<?php
require_once "koneksi.php";
require_once "Mahasiswa.php";

$mahasiswa = new Mahasiswa($koneksi);
$pesan = "";
$jenisPesan = "success";

// Proses hapus
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    if ($mahasiswa->hapus($id)) {
        header("Location: index.php?pesan=hapus");
        exit;
    } else {
        $pesan = "Gagal menghapus data!";
        $jenisPesan = "danger";
    }
}

// Proses simpan dan edit
if (isset($_POST['simpan'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];

    if ($nim == "" || $nama == "" || $kelas == "" ||
        $tugas === "" || $uts === "" || $uas === "") {

        $pesan = "Semua data wajib diisi!";
        $jenisPesan = "danger";

    } elseif (
        !is_numeric($tugas) ||
        !is_numeric($uts) ||
        !is_numeric($uas) ||
        $tugas < 0 || $tugas > 100 ||
        $uts < 0 || $uts > 100 ||
        $uas < 0 || $uas > 100
    ) {
        $pesan = "Nilai harus berupa angka 0 sampai 100!";
        $jenisPesan = "danger";

    } else {
        if ($id > 0) {
            $hasil = $mahasiswa->edit(
                $id, $nim, $nama, $kelas,
                $tugas, $uts, $uas
            );

            $pesan = $hasil
                ? "Data mahasiswa berhasil diperbarui!"
                : "Gagal memperbarui data!";
        } else {
            $hasil = $mahasiswa->tambah(
                $nim, $nama, $kelas,
                $tugas, $uts, $uas
            );

            $pesan = $hasil
                ? "Data mahasiswa berhasil disimpan!"
                : "Gagal menyimpan data! Periksa NIM.";
        }

        $jenisPesan = $hasil ? "success" : "danger";
    }
}

// Mengambil data untuk diedit
$dataEdit = null;

if (isset($_GET['edit'])) {
    $dataEdit = $mahasiswa->ambilSatu((int) $_GET['edit']);

    if (!$dataEdit) {
        $pesan = "Data mahasiswa tidak ditemukan!";
        $jenisPesan = "danger";
    }
}

// Pesan setelah hapus
if (isset($_GET['pesan']) && $_GET['pesan'] == "hapus") {
    $pesan = "Data mahasiswa berhasil dihapus!";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIPENMA - Pengelolaan Nilai Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #F5F3EC;
            color: #303B32;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #35483B !important;
        }

        .card {
            border: 1px solid #E5E2D9;
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header.bg-primary {
            background-color: #687D69 !important;
            padding: 15px;
        }

        .card-header.bg-dark {
            background-color: #35483B !important;
            padding: 15px;
        }

        .btn-primary {
            background-color: #35483B !important;
            border-color: #35483B !important;
        }

        .btn-primary:hover {
            background-color: #26372C !important;
        }

        .btn-warning {
            background-color: #D9A66F;
            border-color: #D9A66F;
            color: #30271F;
        }

        .btn-danger {
            background-color: #A65D50;
            border-color: #A65D50;
        }

        .table-primary {
            --bs-table-bg: #E4E9DF;
            --bs-table-color: #35483B;
        }

        .table {
            border-color: #E1E3DA;
        }

        .form-control {
            border-radius: 7px;
            padding: 10px;
        }

        .form-control:focus {
            border-color: #687D69;
            box-shadow: 0 0 0 0.2rem rgba(104, 125, 105, 0.2);
        }

        .badge.bg-success {
            background-color: #687D69 !important;
        }

        footer {
            color: #777D72 !important;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark shadow">
    <div class="container">
        <span class="navbar-brand fw-bold">SIPENMA</span>
        <span class="text-white">
            Sistem Pengelolaan Nilai Mahasiswa
        </span>
    </div>
</nav>

<div class="container py-4">

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold">SIPENMA</h4>
            <p class="mb-1">Sistem Pengelolaan Nilai Mahasiswa</p>
            <hr>
            <p class="mb-1"><strong>Nama:</strong> Mahir Zikri</p>
            <p class="mb-0"><strong>NIM:</strong> 701250144</p>
        </div>
    </div>

    <?php if ($pesan != "") { ?>
        <div class="alert alert-<?php echo $jenisPesan; ?> alert-dismissible fade show">
            <?php echo htmlspecialchars($pesan); ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <?php echo $dataEdit ? "Edit Data Mahasiswa" : "Tambah Data Mahasiswa"; ?>
            </h5>
        </div>

        <div class="card-body">

            <form method="POST">

                <input type="hidden" name="id"
                       value="<?php echo $dataEdit['id'] ?? ''; ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim"
                               class="form-control" required
                               value="<?php echo htmlspecialchars($dataEdit['nim'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nama"
                               class="form-control" required
                               value="<?php echo htmlspecialchars($dataEdit['nama'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas"
                               class="form-control" required
                               value="<?php echo htmlspecialchars($dataEdit['kelas'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nilai Tugas</label>
                        <input type="number" name="tugas"
                               class="form-control" min="0" max="100" required
                               value="<?php echo $dataEdit['nilai_tugas'] ?? ''; ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nilai UTS</label>
                        <input type="number" name="uts"
                               class="form-control" min="0" max="100" required
                               value="<?php echo $dataEdit['nilai_uts'] ?? ''; ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nilai UAS</label>
                        <input type="number" name="uas"
                               class="form-control" min="0" max="100" required
                               value="<?php echo $dataEdit['nilai_uas'] ?? ''; ?>">
                    </div>

                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    <?php echo $dataEdit ? "Update Data" : "Simpan Data"; ?>
                </button>

                <?php if ($dataEdit) { ?>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                <?php } ?>

            </form>

        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Data Nilai Mahasiswa</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Tugas</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Grade</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $data = $mahasiswa->tampilkanSemua();
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($data)) {

                        $nilaiAkhir =
                            ($row['nilai_tugas'] * 0.3) +
                            ($row['nilai_uts'] * 0.3) +
                            ($row['nilai_uas'] * 0.4);

                        // Menentukan grade menggunakan switch-case
                        switch (true) {
                            case ($nilaiAkhir >= 85):
                                $grade = "A";
                                break;

                            case ($nilaiAkhir >= 75):
                                $grade = "B";
                                break;

                            case ($nilaiAkhir >= 65):
                                $grade = "C";
                                break;

                            case ($nilaiAkhir >= 50):
                                $grade = "D";
                                break;

                            default:
                                $grade = "E";
                                break;
                        }
                    ?>

                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nim']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                            <td><?php echo $row['nilai_tugas']; ?></td>
                            <td><?php echo $row['nilai_uts']; ?></td>
                            <td><?php echo $row['nilai_uas']; ?></td>
                            <td><?php echo number_format($nilaiAkhir, 2); ?></td>
                            <td>
                                <span class="badge bg-success">
                                    <?php echo $grade; ?>
                                </span>
                            </td>
                            <td>
                                <a href="index.php?edit=<?php echo $row['id']; ?>"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <a href="index.php?hapus=<?php echo $row['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <footer class="text-center text-muted py-4">
        SIPENMA &copy; 2026 - Mahir Zikri
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

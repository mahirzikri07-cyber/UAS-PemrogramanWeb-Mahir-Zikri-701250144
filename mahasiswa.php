
<?php

class Mahasiswa
{
    private $koneksi;

    public function __construct($db)
    {
        $this->koneksi = $db;
    }

    // Menampilkan semua data
    public function tampilkanSemua()
    {
        $query = "SELECT * FROM mahasiswa ORDER BY id DESC";
        return mysqli_query($this->koneksi, $query);
    }

    // Menambahkan data mahasiswa
    public function tambah($nim, $nama, $kelas, $tugas, $uts, $uas)
    {
        $query = "INSERT INTO mahasiswa
        (nim, nama, kelas, nilai_tugas, nilai_uts, nilai_uas)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param(
            $stmt, "sssddd",
            $nim, $nama, $kelas, $tugas, $uts, $uas
        );

        return mysqli_stmt_execute($stmt);
    }

    // Mengambil satu data berdasarkan ID
    public function ambilSatu($id)
    {
        $query = "SELECT * FROM mahasiswa WHERE id = ?";
        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($hasil);
    }

    // Mengedit data mahasiswa
    public function edit($id, $nim, $nama, $kelas, $tugas, $uts, $uas)
    {
        $query = "UPDATE mahasiswa SET
                  nim = ?,
                  nama = ?,
                  kelas = ?,
                  nilai_tugas = ?,
                  nilai_uts = ?,
                  nilai_uas = ?
                  WHERE id = ?";

        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param(
            $stmt, "sssdddi",
            $nim, $nama, $kelas, $tugas, $uts, $uas, $id
        );

        return mysqli_stmt_execute($stmt);
    }

    // Menghapus data mahasiswa
    public function hapus($id)
    {
        $query = "DELETE FROM mahasiswa WHERE id = ?";
        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param($stmt, "i", $id);

        return mysqli_stmt_execute($stmt);
    }
}

?>



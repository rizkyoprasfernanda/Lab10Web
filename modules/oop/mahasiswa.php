<?php
require_once __DIR__ . '/../../class/Mahasiswa.php';

$mahasiswaA = new Mahasiswa('312510101', 'Rizky Opras Fernanda', 'Teknik Informatika');
$mahasiswaB = new Mahasiswa('312510102', 'Mahasiswa Kedua', 'Sistem Informasi');
$mahasiswaC = new Mahasiswa('312510103', 'Mahasiswa Ketiga', 'Manajemen Informatika');
$mahasiswaB->ubahProgramStudi('Teknik Informatika');
$daftarMahasiswa = [$mahasiswaA, $mahasiswaB, $mahasiswaC];
?>
<section class="content">
  <h2>Latihan Class Mahasiswa</h2>
  <p>Tiga object dibuat dari class yang sama. Method <code>ubahProgramStudi()</code> hanya mengubah object yang dipanggil.</p>
  <div class="table-wrap">
    <table>
      <thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Program Studi</th></tr></thead>
      <tbody>
        <?php foreach ($daftarMahasiswa as $index => $mahasiswa): $dataMahasiswa = $mahasiswa->tampilkanData(); ?>
          <tr>
            <td><?= $index + 1 ?></td>
            <td><?= e($dataMahasiswa['nim']) ?></td>
            <td><?= e($dataMahasiswa['nama']) ?></td>
            <td><?= e($dataMahasiswa['program_studi']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

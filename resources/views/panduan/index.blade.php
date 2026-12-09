@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">

  {{-- Header --}}
  <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
      <h5 class="mb-0 fw-bold text-white">
        <i class="fas fa-book-open me-2" style="color: var(--neon-purple-light);"></i>Buku Panduan Penggunaan Website Agrovia
      </h5>
      <p class="text-sm mb-0" style="color: rgba(255,255,255,0.55);">
        Petunjuk lengkap bergambar langkah demi langkah cara memakai seluruh fitur sistem perkebunan kelapa sawit Agrovia
      </p>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap no-print">
      <span class="agr-guide-role-pill">
        <i class="fas fa-user-shield me-1"></i> Role Anda: {{ strtoupper(auth()->user()->role ?? 'USER') }}
      </span>
      @if(file_exists(public_path('panduan/buku-panduan-agrovia.pdf')))
        <a href="{{ asset('panduan/buku-panduan-agrovia.pdf') }}" download class="btn-agrovia-add text-decoration-none">
          <i class="fas fa-file-pdf me-2"></i>Unduh PDF
        </a>
      @endif
      <button type="button" onclick="window.print()" class="btn-guide-print">
        <i class="fas fa-print me-2"></i>Cetak / Simpan PDF
      </button>
    </div>
  </div>

  {{-- Alur Singkat Pemakaian Website dari Awal --}}
  <div class="agr-guide-card p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div class="d-flex align-items-center gap-2">
        <span class="agr-guide-badge badge-green"><i class="fas fa-route me-1"></i> Alur Cepat</span>
        <h6 class="text-white fw-bold mb-0">Urutan Cara Memakai Website Ini dari Awal</h6>
      </div>
      <span class="agr-guide-subbadge">Ikuti urutan ini agar data saling terhubung dengan benar</span>
    </div>

    <div class="row g-3">
      <div class="col-md-6 col-xl">
        <div class="agr-flow-step">
          <span class="agr-flow-badge">Langkah 1</span>
          <div class="agr-flow-title">Masuk ke Akun</div>
          <p class="agr-flow-desc mb-0">Login memakai <strong>Username</strong> atau <strong>Email</strong>. Pengguna baru dapat mendaftar lewat halaman Register (otomatis sebagai Pengawas).</p>
        </div>
      </div>
      <div class="col-md-6 col-xl">
        <div class="agr-flow-step">
          <span class="agr-flow-badge">Langkah 2</span>
          <div class="agr-flow-title">Isi Data Master</div>
          <p class="agr-flow-desc mb-0"><strong>Admin</strong> mengisi <strong>Data Lahan</strong> (blok kebun) dan <strong>Data Pekerja</strong> lebih dulu sebagai acuan pencatatan.</p>
        </div>
      </div>
      <div class="col-md-6 col-xl">
        <div class="agr-flow-step">
          <span class="agr-flow-badge">Langkah 3</span>
          <div class="agr-flow-title">Catat Operasional</div>
          <p class="agr-flow-desc mb-0">Catat produksi sawit di menu <strong>Hasil Panen</strong> serta aktivitas perawatan kebun di <strong>Kegiatan Kebun</strong>.</p>
        </div>
      </div>
      <div class="col-md-6 col-xl">
        <div class="agr-flow-step">
          <span class="agr-flow-badge">Langkah 4</span>
          <div class="agr-flow-title">Pantau &amp; Ekspor</div>
          <p class="agr-flow-desc mb-0">Lihat ringkasan di <strong>Dashboard</strong>, lalu buka menu <strong>Laporan</strong> untuk melihat grafik tahunan &amp; ekspor Excel/CSV.</p>
        </div>
      </div>
      <div class="col-md-12 col-xl">
        <div class="agr-flow-step">
          <span class="agr-flow-badge">Langkah 5</span>
          <div class="agr-flow-title">Komunikasi &amp; Profil</div>
          <p class="agr-flow-desc mb-0">Kirim pesan antara Admin &amp; Pengawas di <strong>Pesan Email</strong>, dan lengkapi foto/email di <strong>Pengaturan Profil</strong>.</p>
        </div>
      </div>
    </div>
  </div>

  {{-- Toolbar Pencarian & Filter Role --}}
  <div class="agr-guide-card p-3 p-md-4 mb-4 no-print">
    <div class="row g-3 align-items-center">
      <div class="col-lg-6">
        <div class="agr-guide-search">
          <i class="fas fa-search"></i>
          <input type="text" id="guideSearchInput" placeholder="Cari cara pakai fitur (contoh: panen, lahan, foto profil, laporan, pesan, 419)...">
        </div>
      </div>
      <div class="col-lg-6 d-flex justify-content-lg-end gap-2 flex-wrap">
        <button type="button" class="agr-guide-tab active" data-filter="all">Semua Fitur</button>
        <button type="button" class="agr-guide-tab" data-filter="umum">Umum (Admin &amp; Pengawas)</button>
        <button type="button" class="agr-guide-tab" data-filter="admin">Khusus Admin</button>
      </div>
    </div>
  </div>

  {{-- Ringkasan Hak Akses Role --}}
  <div class="row g-4 mb-4">
    <div class="col-md-6">
      <div class="agr-guide-card p-4 h-100">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="agr-guide-badge badge-purple"><i class="fas fa-crown me-1"></i> Admin</span>
          <h6 class="text-white fw-bold mb-0">Hak Akses Penuh</h6>
        </div>
        <p class="mb-2 text-guide-muted">
          Admin bertugas mengelola seluruh data master perkebunan, mencatat aktivitas operasional, serta memantau laporan dan komunikasi.
        </p>
        <ul class="agr-guide-list mb-0">
          <li>Tambah, ubah, dan hapus <strong>Data Lahan</strong>, <strong>Data Pekerja</strong>, dan <strong>Kegiatan Kebun</strong>.</li>
          <li>Tambah, ubah, dan hapus catatan <strong>Hasil Panen</strong>.</li>
          <li>Akses penuh <strong>Dashboard</strong>, <strong>Laporan &amp; Export ke Excel / CSV</strong>, <strong>Pesan Email</strong>, dan <strong>Pengaturan Profil</strong>.</li>
        </ul>
      </div>
    </div>

    <div class="col-md-6">
      <div class="agr-guide-card p-4 h-100">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="agr-guide-badge badge-green"><i class="fas fa-user-check me-1"></i> Pengawas</span>
          <h6 class="text-white fw-bold mb-0">Hak Akses Pemantauan &amp; Komunikasi</h6>
        </div>
        <p class="mb-2 text-guide-muted">
          Pengawas (role bawaan saat daftar akun baru) berfokus pada pemantauan statistik, hasil panen, laporan, dan koordinasi pesan dengan Admin.
        </p>
        <ul class="agr-guide-list mb-0">
          <li>Memantau ringkasan statistik &amp; grafik di <strong>Dashboard</strong>.</li>
          <li>Melihat daftar catatan <strong>Hasil Panen</strong> (mode lihat/baca).</li>
          <li>Melihat <strong>Laporan Produksi</strong>, mengunduh file <strong>Export ke Excel / CSV</strong>, memakai <strong>Pesan Email</strong>, dan mengatur <strong>Profil</strong>.</li>
        </ul>
      </div>
    </div>
  </div>

  {{-- Daftar Panduan Langkah demi Langkah + Gambar Tutorial --}}
  <div class="row g-4" id="guideSections">

    {{-- 1. Masuk & Daftar Akun --}}
    <div class="col-lg-6 guide-item" data-role="umum" data-keywords="login masuk daftar register akun password lupa sandi username email keluar logout">
      <div class="agr-guide-card p-4 h-100">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">01</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Masuk, Daftar Akun &amp; Keluar</h6>
            <span class="agr-guide-subbadge">Umum • Halaman Awal</span>
          </div>
        </div>
        <div class="agr-guide-mockup mb-3">
          <img src="{{ asset('assets/img/panduan/01-login-register.svg') }}" alt="Gambar Tutorial Login dan Register Agrovia" class="agr-tutorial-img" data-title="01. Login, Daftar Akun &amp; Keluar">
          <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <ol class="agr-guide-steps">
          <li>Buka website lalu masuk di halaman <strong>Login</strong> menggunakan <strong>Username</strong> atau <strong>Alamat Email</strong> dan <strong>Kata Sandi</strong> Anda.</li>
          <li>Centang opsi <em>Ingat saya</em> jika ingin sesi login tetap tersimpan lebih lama, lalu klik tombol <strong>Masuk</strong>.</li>
          <li>Jika belum memiliki akun, klik menu <strong>Daftar</strong>, isi Nama Lengkap, Username, Email, dan Kata Sandi (minimal 6 karakter). Akun baru otomatis berstatus <strong>Pengawas</strong>.</li>
          <li>Jika lupa sandi, gunakan fitur <strong>Lupa Kata Sandi</strong> di halaman login. Untuk keluar dari sistem, klik tombol keluar di pojok kanan atas navbar atau di panel profil kiri bawah sidebar.</li>
        </ol>
      </div>
    </div>

    {{-- 2. Dashboard --}}
    <div class="col-lg-6 guide-item" data-role="umum" data-keywords="dashboard statistik grafik produksi total lahan pekerja kegiatan terbaru">
      <div class="agr-guide-card p-4 h-100">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">02</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Membaca Dashboard</h6>
            <span class="agr-guide-subbadge">Umum • Menu Dashboard</span>
          </div>
          <a href="{{ route('dashboard') }}" class="agr-guide-link ms-auto no-print">Buka <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="agr-guide-mockup mb-3">
          <img src="{{ asset('assets/img/panduan/02-dashboard.svg') }}" alt="Gambar Tutorial Dashboard Agrovia" class="agr-tutorial-img" data-title="02. Dashboard Ringkasan Statistik">
          <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <ol class="agr-guide-steps">
          <li>Halaman <strong>Dashboard</strong> terbuka otomatis setelah login dan menampilkan kondisi kebun secara ringkas.</li>
          <li>Periksa kartu statistik utama: <strong>Total Lahan</strong> (jumlah blok terdaftar), <strong>Total Pekerja</strong>, dan <strong>Total Produksi TBS Bulan Ini</strong>.</li>
          <li>Amati <strong>Grafik Produksi Bulanan</strong> untuk memantau kenaikan atau penurunan panen sepanjang tahun berjalan.</li>
          <li>Pada bagian bawah/samping, lihat daftar <strong>5 Kegiatan Operasional Terbaru</strong> yang baru saja dicatat.</li>
        </ol>
      </div>
    </div>

    {{-- 3. Data Lahan --}}
    <div class="col-lg-6 guide-item" data-role="admin" data-keywords="data lahan blok perkebunan luas hektar tambah edit hapus cari admin">
      <div class="agr-guide-card p-4 h-100">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">03</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Mengelola Data Lahan</h6>
            <span class="agr-guide-subbadge badge-admin-sub">Khusus Admin • Menu Data Lahan</span>
          </div>
          @if(auth()->user()->role === 'admin')
            <a href="{{ route('lahan.index') }}" class="agr-guide-link ms-auto no-print">Buka <i class="fas fa-arrow-right ms-1"></i></a>
          @endif
        </div>
        <div class="agr-guide-mockup mb-3">
          <img src="{{ asset('assets/img/panduan/03-data-lahan.svg') }}" alt="Gambar Tutorial Kelola Data Lahan" class="agr-tutorial-img" data-title="03. Kelola Data Blok Lahan">
          <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <ol class="agr-guide-steps">
          <li>Klik menu <strong>Data Lahan</strong> di sidebar untuk melihat seluruh blok perkebunan sawit.</li>
          <li>Untuk menambah blok baru, klik <strong>Tambah Blok Lahan</strong>, isi <strong>Nama / Kode Lahan</strong> (harus unik, contoh: <code>Blok A1</code>) dan <strong>Luas Lahan</strong>, lalu simpan.</li>
          <li>Gunakan kotak pencarian <em>Cari nama blok lahan...</em> untuk menyaring data secara cepat.</li>
          <li>Klik tombol <strong>Edit</strong> untuk memperbarui data blok, atau tombol <strong>Hapus</strong> jika blok sudah tidak dipakai.</li>
        </ol>
      </div>
    </div>

    {{-- 4. Data Pekerja --}}
    <div class="col-lg-6 guide-item" data-role="admin" data-keywords="data pekerja mandor karyawan jabatan telepon tambah edit hapus cari admin">
      <div class="agr-guide-card p-4 h-100">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">04</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Mengelola Data Pekerja</h6>
            <span class="agr-guide-subbadge badge-admin-sub">Khusus Admin • Menu Data Pekerja</span>
          </div>
          @if(auth()->user()->role === 'admin')
            <a href="{{ route('pekerja.index') }}" class="agr-guide-link ms-auto no-print">Buka <i class="fas fa-arrow-right ms-1"></i></a>
          @endif
        </div>
        <div class="agr-guide-mockup mb-3">
          <img src="{{ asset('assets/img/panduan/04-data-pekerja.svg') }}" alt="Gambar Tutorial Kelola Data Pekerja" class="agr-tutorial-img" data-title="04. Kelola Data Pekerja">
          <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <ol class="agr-guide-steps">
          <li>Buka menu <strong>Data Pekerja</strong> di sidebar untuk melihat daftar mandor dan karyawan kebun.</li>
          <li>Klik tombol <strong>Tambah Pekerja</strong>, isi <strong>Nama</strong> (wajib), lalu lengkapi <strong>Jabatan</strong> dan <strong>Nomor Telepon</strong> (opsional) kemudian simpan.</li>
          <li>Data pekerja ini nantinya dapat dipilih saat Admin mencatat <strong>Hasil Panen</strong> dan <strong>Kegiatan Kebun</strong>.</li>
          <li>Gunakan tombol <strong>Edit</strong> atau <strong>Hapus</strong> pada kolom Aksi bila ada perubahan data pekerja.</li>
        </ol>
      </div>
    </div>

    {{-- 5. Hasil Panen --}}
    <div class="col-lg-6 guide-item" data-role="umum" data-keywords="hasil panen tbs sawit berat kg tanggal lahan pekerja catat baru edit hapus">
      <div class="agr-guide-card p-4 h-100">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">05</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Mencatat &amp; Memantau Hasil Panen</h6>
            <span class="agr-guide-subbadge">Admin (Kelola) &amp; Pengawas (Lihat)</span>
          </div>
          <a href="{{ route('panen.index') }}" class="agr-guide-link ms-auto no-print">Buka <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="agr-guide-mockup mb-3">
          <img src="{{ asset('assets/img/panduan/05-hasil-panen.svg') }}" alt="Gambar Tutorial Hasil Panen TBS" class="agr-tutorial-img" data-title="05. Pencatatan &amp; Pemantauan Hasil Panen">
          <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <ol class="agr-guide-steps">
          <li>Klik menu <strong>Hasil Panen</strong> di sidebar untuk melihat riwayat produksi Tandan Buah Segar (TBS) urut dari tanggal terbaru.</li>
          <li>Gunakan kotak <em>Cari data panen...</em> di atas tabel untuk memfilter catatan berdasarkan blok lahan, pekerja, atau tanggal.</li>
          <li><strong>Khusus Admin:</strong> Klik <strong>Catat Panen Baru</strong>, isi <strong>Tanggal Panen</strong>, <strong>Berat (kg)</strong>, pilih <strong>Blok Lahan</strong> (wajib), dan pilih <strong>Pekerja</strong> (opsional), lalu simpan.</li>
          <li>Admin juga dapat mengubah atau menghapus catatan panen lewat tombol di kolom Aksi.</li>
        </ol>
      </div>
    </div>

    {{-- 6. Kegiatan Kebun --}}
    <div class="col-lg-6 guide-item" data-role="admin" data-keywords="kegiatan kebun operasional pemupukan perawatan parit tanggal lahan pekerja tambah baru admin">
      <div class="agr-guide-card p-4 h-100">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">06</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Mencatat Kegiatan Kebun</h6>
            <span class="agr-guide-subbadge badge-admin-sub">Khusus Admin • Menu Kegiatan Kebun</span>
          </div>
          @if(auth()->user()->role === 'admin')
            <a href="{{ route('kegiatan.index') }}" class="agr-guide-link ms-auto no-print">Buka <i class="fas fa-arrow-right ms-1"></i></a>
          @endif
        </div>
        <div class="agr-guide-mockup mb-3">
          <img src="{{ asset('assets/img/panduan/06-kegiatan-kebun.svg') }}" alt="Gambar Tutorial Kegiatan Operasional Kebun" class="agr-tutorial-img" data-title="06. Data Kegiatan Operasional Kebun">
          <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <ol class="agr-guide-steps">
          <li>Masuk ke menu <strong>Kegiatan Kebun</strong> untuk mendata aktivitas operasional seperti pemupukan, pembersihan parit, atau perawatan blok.</li>
          <li>Klik tombol <strong>Tambah Kegiatan Baru</strong>, isi <strong>Jenis Kegiatan</strong>, <strong>Tanggal</strong>, pilih <strong>Blok Lahan</strong>, dan pilih <strong>Pekerja</strong> (opsional).</li>
          <li>Gunakan kolom pencarian <em>Cari kegiatan atau blok...</em> untuk menemukan catatan tertentu, serta tombol Edit/Hapus untuk memperbarui data.</li>
        </ol>
      </div>
    </div>

    {{-- 7. Laporan & Ekspor --}}
    <div class="col-lg-6 guide-item" data-role="umum" data-keywords="laporan produksi grafik tahun tampilkan export excel csv unduh download rekap">
      <div class="agr-guide-card p-4 h-100">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">07</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Melihat &amp; Mengunduh Laporan</h6>
            <span class="agr-guide-subbadge">Umum • Menu Laporan</span>
          </div>
          <a href="{{ route('laporan.index') }}" class="agr-guide-link ms-auto no-print">Buka <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="agr-guide-mockup mb-3">
          <img src="{{ asset('assets/img/panduan/07-laporan-ekspor.svg') }}" alt="Gambar Tutorial Laporan Produksi dan Ekspor CSV" class="agr-tutorial-img" data-title="07. Laporan Produksi &amp; Ekspor Excel/CSV">
          <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <ol class="agr-guide-steps">
          <li>Klik menu <strong>Laporan</strong> di sidebar untuk membuka halaman pemilihan periode.</li>
          <li>Pilih <strong>Tahun Laporan Produksi</strong> yang ingin diperiksa, lalu klik tombol <strong>Tampilkan Laporan</strong>.</li>
          <li>Pada halaman hasil laporan, periksa total produksi tahunan, ringkasan per bulan, dan rekap per blok lahan.</li>
          <li>Klik tombol <strong>Export ke Excel / CSV</strong> di pojok kanan atas untuk mengunduh file <code>laporan_produksi_TAHUN.csv</code> yang dapat dibuka di Microsoft Excel.</li>
        </ol>
      </div>
    </div>

    {{-- 8. Pesan Email --}}
    <div class="col-lg-6 guide-item" data-role="umum" data-keywords="pesan email kotak masuk terkirim tulis pesan baru smtp admin pengawas baca hapus">
      <div class="agr-guide-card p-4 h-100">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">08</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Menggunakan Pesan Email</h6>
            <span class="agr-guide-subbadge">Umum • Menu Pesan Email / Ikon Surat</span>
          </div>
          <a href="{{ route('pesan.index') }}" class="agr-guide-link ms-auto no-print">Buka <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="agr-guide-mockup mb-3">
          <img src="{{ asset('assets/img/panduan/08-pesan-email.svg') }}" alt="Gambar Tutorial Pesan Email Internal dan SMTP" class="agr-tutorial-img" data-title="08. Pesan Email Internal &amp; SMTP">
          <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
        </div>
        <ol class="agr-guide-steps">
          <li>Buka menu <strong>Pesan Email</strong> di sidebar atau klik ikon amplop di kanan atas navbar (angka merah menunjukkan pesan masuk yang belum dibaca).</li>
          <li>Klik <strong>Tulis Pesan Baru</strong>, pilih <strong>Penerima</strong> (Admin/Pengawas di sistem) dan/atau isi <strong>Alamat Email Tujuan</strong>, tulis <strong>Subjek</strong> dan <strong>Isi Pesan</strong>, lalu kirim.</li>
          <li>Gunakan tab <strong>Kotak Masuk</strong> dan <strong>Pesan Terkirim</strong> untuk memantau riwayat pesan, klik pesan untuk membaca detailnya, atau hapus pesan yang tidak diperlukan.</li>
        </ol>
      </div>
    </div>

    {{-- 9. Pengaturan Profil & Tema --}}
    <div class="col-lg-12 guide-item" data-role="umum" data-keywords="profil pengaturan foto upload hapus password kata sandi simpan perubahan tema warna roda gigi">
      <div class="agr-guide-card p-4">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">09</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Cara Mengatur Profil, Foto Akun &amp; Tema Tampilan</h6>
            <span class="agr-guide-subbadge">Umum • Klik Nama/Avatar di Pojok Kanan Atas atau Kiri Bawah Sidebar</span>
          </div>
          <a href="{{ route('profil.edit') }}" class="agr-guide-link ms-auto no-print">Buka <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4 align-items-center mt-1">
          <div class="col-lg-5">
            <div class="agr-guide-mockup">
              <img src="{{ asset('assets/img/panduan/09-profil-tema.svg') }}" alt="Gambar Tutorial Pengaturan Profil dan Tema Warna" class="agr-tutorial-img" data-title="09. Pengaturan Profil, Foto Akun &amp; Tema">
              <div class="agr-mockup-caption no-print"><i class="fas fa-search-plus me-1"></i>Klik gambar untuk memperbesar</div>
            </div>
          </div>
          <div class="col-lg-7">
            <ol class="agr-guide-steps mb-0">
              <li>Klik chip profil Anda di pojok kanan atas navbar atau panel akun di kiri bawah sidebar untuk membuka <strong>Pengaturan Profil</strong>.</li>
              <li><strong>Foto Profil:</strong> Klik <em>Choose File</em> lalu pilih gambar berformat <code>JPG</code>, <code>PNG</code>, atau <code>WEBP</code> (maksimal <code>2 MB</code>). Centang <em>Hapus foto saat ini</em> jika ingin menghapus foto dan kembali ke avatar inisial.</li>
              <li><strong>Informasi Akun:</strong> Ubah Nama Lengkap, Username, dan Alamat Email Anda (email yang tersimpan juga bisa dipakai untuk login).</li>
              <li><strong>Ubah Kata Sandi (Opsional):</strong> Biarkan kosong jika tidak ingin mengganti password. Jika ingin mengganti, isi <em>Kata Sandi Saat Ini</em>, <em>Kata Sandi Baru</em> (min. 6 karakter), dan <em>Konfirmasi Kata Sandi Baru</em>, lalu klik <strong>Simpan Perubahan</strong>.</li>
              <li><strong>Ganti Tema Warna:</strong> Klik tombol ikon <strong>roda gigi (<i class="fas fa-cog"></i>)</strong> di pojok kanan bawah layar untuk mengganti warna aksen website (Ungu Neon, Hijau Sawit, Cyan Cyber, Emas Panen, Ruby Merah, atau Neon Pink).</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    {{-- 10. Kendala Umum / FAQ --}}
    <div class="col-lg-12 guide-item" data-role="umum" data-keywords="kendala masalah error 419 page expired menu tidak muncul foto gagal upload faq bantuan">
      <div class="agr-guide-card p-4">
        <div class="agr-guide-card-head">
          <span class="agr-guide-num">10</span>
          <div>
            <h6 class="text-white fw-bold mb-0">Solusi Kendala Umum (FAQ)</h6>
            <span class="agr-guide-subbadge">Tips Cepat Jika Mengalami Kendala</span>
          </div>
        </div>
        <div class="row g-3">
          <div class="col-md-4">
            <div class="agr-faq-box h-100">
              <div class="agr-faq-q">Muncul halaman 419 | Page Expired saat Login?</div>
              <p class="agr-faq-a mb-0">Hal ini terjadi jika halaman login terbuka terlalu lama atau halaman <code>/session</code> di-refresh. Buka langsung alamat <code>/login</code>, tekan <code>Ctrl + F5</code>, lalu login kembali.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="agr-faq-box h-100">
              <div class="agr-faq-q">Menu Data Lahan / Pekerja / Kegiatan tidak muncul?</div>
              <p class="agr-faq-a mb-0">Menu tersebut memang khusus untuk akun dengan role <strong>Admin</strong>. Akun <strong>Pengawas</strong> hanya menampilkan Dashboard, Hasil Panen (lihat), Laporan, Pesan Email, Buku Panduan, dan Profil.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="agr-faq-box h-100">
              <div class="agr-faq-q">Foto profil gagal disimpan?</div>
              <p class="agr-faq-a mb-0">Pastikan file berformat <code>JPG</code>, <code>PNG</code>, atau <code>WEBP</code> dan ukurannya tidak lebih dari <code>2 MB</code>, lalu klik tombol <strong>Simpan Perubahan</strong>.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  {{-- Pesan jika pencarian kosong --}}
  <div id="guideEmptyState" class="agr-guide-card p-5 text-center mt-4 d-none no-print">
    <i class="fas fa-search mb-2" style="font-size: 1.8rem; color: var(--neon-purple-light);"></i>
    <h6 class="text-white fw-bold mb-1">Panduan tidak ditemukan</h6>
    <p class="mb-0 text-guide-muted">Coba kata kunci lain seperti <em>panen</em>, <em>lahan</em>, <em>laporan</em>, <em>pesan</em>, <em>profil</em>, atau <em>419</em>.</p>
  </div>

</div>

{{-- Modal Zoom Gambar Tutorial --}}
<div class="modal fade no-print" id="guideZoomModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background: rgba(14,14,28,0.98); border: 1px solid var(--neon-purple); border-radius: 18px;">
      <div class="modal-header border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
        <h6 class="modal-title fw-bold text-white" id="guideZoomTitle">Pratinjau Gambar Tutorial</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3 text-center">
        <img src="" id="guideZoomImg" alt="Preview" style="width: 100%; height: auto; border-radius: 12px;">
      </div>
    </div>
  </div>
</div>
@endsection

@push('css')
<style>
.agr-guide-role-pill {
  display: inline-flex;
  align-items: center;
  padding: 0.45rem 0.95rem;
  border-radius: 50px;
  background: rgba(184, 68, 247, 0.14);
  border: 1px solid rgba(184, 68, 247, 0.35);
  color: var(--neon-purple-light);
  font-size: 0.76rem;
  font-weight: 800;
  letter-spacing: 0.04em;
}
.btn-guide-print {
  display: inline-flex;
  align-items: center;
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.16);
  color: #fff;
  border-radius: 50px;
  padding: 0.52rem 1.15rem;
  font-size: 0.8rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.25s ease;
}
.btn-guide-print:hover {
  background: var(--neon-glow-soft);
  border-color: var(--neon-purple);
  transform: translateY(-1px);
}
.btn-agrovia-add {
  display: inline-flex;
  align-items: center;
  background: linear-gradient(135deg, #22c55e, #16a34a);
  color: #fff !important;
  border: none;
  border-radius: 50px;
  padding: 0.52rem 1.2rem;
  font-size: 0.8rem;
  font-weight: 700;
  box-shadow: 0 4px 16px rgba(34, 197, 94, 0.35);
  transition: all 0.25s ease;
}
.btn-agrovia-add:hover {
  transform: translateY(-1px);
  box-shadow: 0 8px 22px rgba(34, 197, 94, 0.48);
}
.agr-guide-card {
  background: rgba(14, 14, 28, 0.85);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(184, 68, 247, 0.2);
  border-radius: 20px;
}
.agr-guide-mockup {
  background: rgba(9, 10, 20, 0.85);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 14px;
  padding: 0.55rem;
  position: relative;
}
.agr-tutorial-img {
  width: 100%;
  height: auto;
  display: block;
  border-radius: 10px;
  cursor: zoom-in;
  transition: transform 0.2s ease;
}
.agr-tutorial-img:hover {
  transform: scale(1.01);
}
.agr-mockup-caption {
  font-size: 0.7rem;
  color: rgba(255, 255, 255, 0.5);
  text-align: right;
  margin-top: 0.35rem;
  padding-right: 0.2rem;
}
.agr-flow-step {
  height: 100%;
  background: rgba(255, 255, 255, 0.035);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 14px;
  padding: 0.9rem 1rem;
}
.agr-flow-badge {
  display: inline-block;
  font-size: 0.68rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--neon-purple-light);
  margin-bottom: 0.35rem;
}
.agr-flow-title {
  font-size: 0.9rem;
  font-weight: 700;
  color: #fff;
  margin-bottom: 0.3rem;
}
.agr-flow-desc {
  font-size: 0.78rem;
  line-height: 1.5;
  color: rgba(255, 255, 255, 0.72);
}
.agr-guide-search {
  display: flex;
  align-items: center;
  gap: 0.65rem;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 12px;
  padding: 0.55rem 0.95rem;
  color: var(--neon-purple-light);
}
.agr-guide-search input {
  background: transparent;
  border: none;
  outline: none;
  color: #fff;
  width: 100%;
  font-size: 0.85rem;
}
.agr-guide-search input::placeholder {
  color: rgba(255, 255, 255, 0.45);
}
.agr-guide-tab {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.12);
  color: rgba(255, 255, 255, 0.78);
  border-radius: 50px;
  padding: 0.45rem 0.95rem;
  font-size: 0.78rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
}
.agr-guide-tab:hover,
.agr-guide-tab.active {
  background: var(--neon-glow-soft);
  border-color: var(--neon-purple);
  color: #fff;
}
.agr-guide-badge {
  display: inline-flex;
  align-items: center;
  padding: 0.25rem 0.7rem;
  border-radius: 50px;
  font-size: 0.74rem;
  font-weight: 700;
}
.badge-purple {
  background: rgba(184, 68, 247, 0.18);
  border: 1px solid rgba(184, 68, 247, 0.4);
  color: var(--neon-purple-light);
}
.badge-green {
  background: rgba(34, 197, 94, 0.18);
  border: 1px solid rgba(34, 197, 94, 0.4);
  color: #86efac;
}
.text-guide-muted {
  color: rgba(255, 255, 255, 0.65);
  font-size: 0.83rem;
}
.agr-guide-list {
  padding-left: 1.15rem;
  color: rgba(255, 255, 255, 0.82);
  font-size: 0.83rem;
  display: grid;
  gap: 0.4rem;
}
.agr-guide-card-head {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  margin-bottom: 1rem;
  padding-bottom: 0.85rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.agr-guide-num {
  width: 38px;
  height: 38px;
  border-radius: 12px;
  background: linear-gradient(135deg, var(--neon-purple-dark), var(--neon-purple));
  color: #fff;
  font-size: 0.85rem;
  font-weight: 800;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 12px var(--neon-glow-soft);
}
.agr-guide-subbadge {
  display: inline-block;
  font-size: 0.72rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.55);
}
.badge-admin-sub {
  color: #fde68a;
}
.agr-guide-link {
  display: inline-flex;
  align-items: center;
  padding: 0.32rem 0.75rem;
  border-radius: 50px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.14);
  color: var(--neon-purple-light) !important;
  font-size: 0.74rem;
  font-weight: 700;
  text-decoration: none;
  transition: all 0.2s ease;
  flex-shrink: 0;
}
.agr-guide-link:hover {
  background: var(--neon-glow-soft);
  border-color: var(--neon-purple);
  color: #fff !important;
}
.agr-guide-steps {
  padding-left: 1.2rem;
  margin-bottom: 0;
  color: rgba(255, 255, 255, 0.84);
  font-size: 0.84rem;
  line-height: 1.6;
  display: grid;
  gap: 0.5rem;
}
.agr-guide-steps code,
.agr-faq-a code {
  color: #86efac;
  background: rgba(34, 197, 94, 0.12);
  padding: 0.1rem 0.35rem;
  border-radius: 6px;
}
.agr-faq-box {
  background: rgba(255, 255, 255, 0.035);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 14px;
  padding: 1rem;
}
.agr-faq-q {
  color: #fff;
  font-weight: 700;
  font-size: 0.85rem;
  margin-bottom: 0.45rem;
}
.agr-faq-a {
  color: rgba(255, 255, 255, 0.75);
  font-size: 0.8rem;
  line-height: 1.55;
}

@media print {
  @page {
    size: A4 portrait;
    margin: 12mm;
  }
  * {
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
    animation: none !important;
    transition: none !important;
  }
  html,
  body,
  .g-sidenav-show,
  main.main-content,
  .main-content,
  .main-content.max-height-vh-100,
  .main-content.h-100,
  .main-content-inner,
  .container-fluid {
    display: block !important;
    position: static !important;
    width: 100% !important;
    max-width: 100% !important;
    height: auto !important;
    max-height: none !important;
    min-height: 0 !important;
    overflow: visible !important;
    margin: 0 !important;
    padding: 0 !important;
    background: #ffffff !important;
    color: #111827 !important;
    transform: none !important;
  }
  .video-bg-container,
  aside#sidenav-main,
  .sidenav-backdrop,
  nav#navbarBlur,
  .fixed-plugin,
  footer,
  .footer,
  .no-print {
    display: none !important;
  }
  #guideSections,
  .row {
    display: block !important;
    margin: 0 !important;
  }
  .row > [class*="col-"] {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    flex: none !important;
    padding: 0 !important;
    margin-bottom: 12px !important;
  }
  .guide-item {
    display: block !important;
  }
  .guide-item.d-none {
    display: none !important;
  }
  .agr-guide-card {
    background: #ffffff !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    border: 1px solid #cbd5e1 !important;
    box-shadow: none !important;
    border-radius: 12px !important;
    padding: 14px 16px !important;
    height: auto !important;
    break-inside: avoid !important;
    page-break-inside: avoid !important;
  }
  .agr-flow-step,
  .agr-faq-box {
    background: #f8fafc !important;
    border: 1px solid #cbd5e1 !important;
    height: auto !important;
    break-inside: avoid !important;
    page-break-inside: avoid !important;
  }
  .agr-guide-mockup {
    background: #0d0e1a !important;
    border: 1px solid #334155 !important;
    padding: 6px !important;
    break-inside: avoid !important;
    page-break-inside: avoid !important;
  }
  .agr-tutorial-img {
    max-height: 210px !important;
    width: auto !important;
    max-width: 100% !important;
    margin: 0 auto !important;
  }
  .agr-guide-card h1,
  .agr-guide-card h2,
  .agr-guide-card h3,
  .agr-guide-card h4,
  .agr-guide-card h5,
  .agr-guide-card h6,
  .agr-guide-card p,
  .agr-guide-card span,
  .agr-guide-card a,
  .agr-guide-card label,
  .agr-guide-card strong,
  .agr-guide-card small,
  .agr-guide-card li,
  .agr-guide-card div,
  h5,
  h6,
  p,
  span,
  strong,
  small,
  li {
    color: #1e293b !important;
  }
  .agr-guide-num {
    background: #16a34a !important;
    color: #ffffff !important;
    box-shadow: none !important;
  }
  .agr-guide-badge,
  .agr-flow-badge {
    background: #e2e8f0 !important;
    color: #0f172a !important;
    border-color: #94a3b8 !important;
  }
  .agr-guide-steps,
  .agr-guide-list {
    display: block !important;
  }
  .agr-guide-steps li,
  .agr-guide-list li {
    margin-bottom: 4px !important;
  }
  .agr-guide-steps code,
  .agr-faq-a code {
    background: #dcfce7 !important;
    color: #166534 !important;
    border: 1px solid #86efac !important;
  }
}
</style>
@endpush

@push('dashboard')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('guideSearchInput');
  const tabs = document.querySelectorAll('.agr-guide-tab');
  const items = document.querySelectorAll('.guide-item');
  const emptyState = document.getElementById('guideEmptyState');
  let activeFilter = 'all';

  function applyGuideFilter() {
    const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
    let visibleCount = 0;

    items.forEach(function(item) {
      const role = item.getAttribute('data-role') || 'umum';
      const keywords = (item.getAttribute('data-keywords') || '').toLowerCase();
      const text = (item.textContent || '').toLowerCase();

      const matchRole = activeFilter === 'all' || role === activeFilter;
      const matchQuery = !query || keywords.includes(query) || text.includes(query);

      if (matchRole && matchQuery) {
        item.classList.remove('d-none');
        visibleCount++;
      } else {
        item.classList.add('d-none');
      }
    });

    if (emptyState) {
      emptyState.classList.toggle('d-none', visibleCount > 0);
    }
  }

  tabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      tabs.forEach(function(t) { t.classList.remove('active'); });
      this.classList.add('active');
      activeFilter = this.getAttribute('data-filter') || 'all';
      applyGuideFilter();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', applyGuideFilter);
  }

  // Lightbox zoom untuk gambar tutorial
  const zoomModalEl = document.getElementById('guideZoomModal');
  const zoomImg = document.getElementById('guideZoomImg');
  const zoomTitle = document.getElementById('guideZoomTitle');
  if (zoomModalEl && zoomImg && typeof bootstrap !== 'undefined') {
    document.body.appendChild(zoomModalEl); // keluar dari stacking context .main-content-inner agar tidak tertutup backdrop
    const zoomModal = new bootstrap.Modal(zoomModalEl);
    document.querySelectorAll('.agr-tutorial-img').forEach(function(img) {
      img.addEventListener('click', function() {
        zoomImg.src = this.getAttribute('src');
        if (zoomTitle) {
          zoomTitle.textContent = this.getAttribute('data-title') || 'Gambar Tutorial';
        }
        zoomModal.show();
      });
    });
  }
});
</script>
@endpush

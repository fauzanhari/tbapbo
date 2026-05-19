# Activity Diagram SKPM Zain App

Dokumen ini berisi activity diagram utama untuk aplikasi SKPM Zain App. Diagram menggunakan format Mermaid dan bisa dirender di GitHub, VS Code dengan ekstensi Mermaid, atau Mermaid Live Editor.

## 1. Alur Login dan Hak Akses

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka halaman login]
    B --> C[Input username/email dan password]
    C --> D{Kredensial valid?}
    D -- Tidak --> E[Tampilkan pesan gagal login]
    E --> C
    D -- Ya --> F{Role pengguna}
    F -- Admin --> G[Masuk Dashboard Admin]
    F -- Petugas --> H[Masuk Dashboard Petugas]
    F -- Masyarakat --> I[Masuk halaman Masyarakat]
    G --> J[Akses menu admin]
    H --> K[Akses menu petugas]
    I --> L[Akses lapor, laporan saya, profil]
    J --> M([Selesai])
    K --> M
    L --> M
```

## 2. Alur Pengaduan Masyarakat

```mermaid
flowchart TD
    A([Mulai]) --> B[Masyarakat login]
    B --> C[Buka menu Lapor]
    C --> D[Sistem generate kode pengaduan]
    D --> E[Isi data pengaduan]
    E --> F[Pilih kategori pengaduan]
    F --> G[Upload lampiran bukti]
    G --> H{Lapor anonim?}
    H -- Ya --> I[Tandai pengaduan anonim]
    H -- Tidak --> J[Gunakan identitas pelapor]
    I --> K[Submit laporan]
    J --> K
    K --> L{Validasi berhasil?}
    L -- Tidak --> M[Tampilkan pesan validasi]
    M --> E
    L -- Ya --> N[Simpan pengaduan status pending]
    N --> O[Tampilkan pesan berhasil]
    O --> P[Masyarakat melihat laporan saya/status]
    P --> Q([Selesai])
```

## 3. Alur Pengelolaan Pengaduan Admin/Petugas

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin/Petugas login]
    B --> C[Buka Data Pengaduan]
    C --> D[Sistem menampilkan daftar pengaduan]
    D --> E{Pilih aksi}
    E -- Detail --> F[Lihat detail pengaduan]
    F --> D
    E -- Balas --> G[Buka percakapan pengaduan]
    G --> H[Input balasan]
    H --> I{Pengaduan masih pending?}
    I -- Ya --> J[Ubah status menjadi proses]
    I -- Tidak --> K[Status tetap]
    J --> L[Simpan balasan]
    K --> L
    L --> D
    E -- Selesai --> M[Isi hasil akhir]
    M --> N[Ubah status menjadi selesai]
    N --> D
    E -- Arsipkan --> O[Konfirmasi arsip]
    O --> P[Ubah status menjadi arsip]
    P --> D
    E -- Batal Arsip --> Q[Konfirmasi batal arsip]
    Q --> R[Ubah status menjadi proses]
    R --> D
    E -- Hapus --> S[Konfirmasi hapus]
    S --> T[Hapus pengaduan dan percakapan]
    T --> D
    D --> U([Selesai])
```

## 4. Alur Manajemen Data Pengguna

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin/Petugas login]
    B --> C{Role}
    C -- Admin --> D[Akses Data Pengguna penuh]
    C -- Petugas --> E[Akses lihat Masyarakat/Semua Pengguna]
    D --> F{Pilih menu}
    F -- Admin --> G[Lihat/tambah/hapus admin]
    F -- Petugas --> H[Lihat/tambah/edit/hapus petugas]
    F -- Masyarakat --> I[Lihat/tambah/edit/ban/unban/hapus masyarakat]
    F -- Semua Pengguna --> J[Lihat semua pengguna]
    E --> K[Lihat data masyarakat]
    E --> L[Lihat semua pengguna]
    G --> M{Validasi data?}
    H --> M
    I --> M
    M -- Tidak --> N[Tampilkan error validasi]
    N --> F
    M -- Ya --> O[Simpan perubahan]
    O --> P[Tampilkan pesan berhasil]
    J --> Q([Selesai])
    K --> Q
    L --> Q
    P --> Q
```

## 5. Alur Manajemen Data Pemerintahan

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin/Petugas login]
    B --> C[Buka Data Pemerintahan]
    C --> D{Pilih data}
    D -- RW --> E[Kelola data RW]
    D -- RT --> F[Kelola data RT]
    D -- Kartu Keluarga --> G[Kelola data KK]
    E --> H{Tambah/Edit/Hapus?}
    F --> H
    G --> H
    H -- Tambah/Edit --> I[Input data]
    I --> J{Validasi berhasil?}
    J -- Tidak --> K[Tampilkan error]
    K --> I
    J -- Ya --> L[Simpan data]
    H -- Hapus --> M[Konfirmasi hapus]
    M --> N[Hapus data]
    L --> O[Tampilkan data terbaru]
    N --> O
    O --> P([Selesai])
```

## 6. Alur Contact Us

```mermaid
flowchart TD
    A([Mulai]) --> B[Pengguna login]
    B --> C[Buka halaman Hubungi/Contact Us]
    C --> D[Isi subject, nama, email, dan pesan]
    D --> E[Checklist reCAPTCHA]
    E --> F{Validasi form berhasil?}
    F -- Tidak --> G[Tampilkan pesan error]
    G --> D
    F -- Ya --> H[Kirim email]
    H --> I{Email terkirim?}
    I -- Tidak --> J[Tampilkan pesan gagal]
    I -- Ya --> K[Simpan pesan ke database contact]
    K --> L[Tampilkan pesan berhasil]
    J --> M([Selesai])
    L --> M
```

## 7. Ringkasan Hak Akses Fitur

```mermaid
flowchart LR
    A[Admin] --> A1[Dashboard]
    A --> A2[Data Pengaduan]
    A --> A3[Data Pengguna]
    A --> A4[Data Pemerintahan]
    A --> A5[Contact Us]
    A --> A6[Sitemap]
    A --> A7[Settings]

    B[Petugas] --> B1[Dashboard]
    B --> B2[Data Pengaduan]
    B --> B3[Lihat Data Pengguna]
    B --> B4[Data Pemerintahan]
    B --> B5[Contact Us]

    C[Masyarakat] --> C1[Lapor]
    C --> C2[Laporan Saya]
    C --> C3[Detail Laporan]
    C --> C4[Profil]
    C --> C5[Hubungi]
```

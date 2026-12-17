# ERD Sistem Peminjaman Peralatan Multimedia

## Diagram Entity Relationship

```mermaid
erDiagram
    USERS ||--o{ PEMINJAMAN : "mengajukan"
    USERS ||--o{ LOG_AKTIVITAS : "melakukan"
    USERS ||--o{ KEUANGAN : "mencatat"
    USERS ||--o{ PENGEMBALIAN : "memproses (petugas)"
    USERS ||--o{ PENGEMBALIAN : "melunasi (pelunas)"
    
    KATEGORI ||--o{ ALAT : "memiliki"
    
    ALAT ||--o{ PEMINJAMAN : "dipinjam"
    
    PEMINJAMAN ||--|| PENGEMBALIAN : "memiliki"
    PEMINJAMAN ||--o{ LOG_AKTIVITAS : "dicatat"
    
    USERS {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
        string email_pemulihan
        string role
        timestamp email_verified_at
        string verifikasi_status
        string verifikasi_ktp
        string verifikasi_selfie
        timestamp verifikasi_dikirim_at
        timestamp verifikasi_diproses_at
        string verifikasi_catatan
        string kode_verifikasi
        timestamp kode_verifikasi_expires_at
        timestamp kode_verifikasi_dikirim_at
        int kode_verifikasi_percobaan
        string google_id
        string remember_token
        timestamps
    }
    
    KATEGORI {
        bigint id PK
        string nama
        text keterangan
        timestamps
    }
    
    ALAT {
        bigint id PK
        bigint kategori_id FK
        string nama
        text deskripsi
        int stok
        string kondisi
        string foto
        timestamps
    }
    
    PEMINJAMAN {
        bigint id PK
        bigint user_id FK
        bigint alat_id FK
        date tanggal_pinjam
        datetime jatuh_tempo
        int jumlah
        string keperluan
        text keterangan
        string status
        string foto_ktp
        string foto_selfie
        datetime dikembalikan_pada
        timestamps
    }
    
    PENGEMBALIAN {
        bigint id PK
        bigint peminjaman_id FK
        bigint petugas_id FK
        datetime tanggal_kembali
        string kondisi_kembali
        text catatan
        int hari_terlambat
        int denda_keterlambatan
        int denda_kerusakan
        int total_denda
        string status_denda
        datetime dilunasi_pada
        bigint dilunasi_oleh FK
        timestamps
    }
    
    LOG_AKTIVITAS {
        bigint id PK
        bigint user_id FK
        bigint peminjaman_id FK
        string aksi
        string deskripsi
        string ip
        timestamps
    }
    
    KEUANGAN {
        bigint id PK
        bigint user_id FK
        date tanggal
        string jenis
        string kategori
        int nominal
        text keterangan
        timestamps
    }
    
    PESAN_KONTAK {
        bigint id PK
        string nama
        string email
        string subjek
        text pesan
        boolean dibaca
        timestamps
    }
```

## Penjelasan Entitas dan Relasi

### Entitas Utama

1. **USERS** (Pengguna)
   - Menyimpan data pengguna sistem (Pelajar, Petugas, Admin)
   - Atribut kunci: role (pelajar/petugas/admin), verifikasi_status

2. **KATEGORI** (Kategori Alat)
   - Mengelompokkan alat berdasarkan jenis
   - Contoh: Kamera, Audio, Lighting, dll

3. **ALAT** (Peralatan)
   - Data inventaris peralatan multimedia
   - Atribut: stok, kondisi (baik/perawatan/rusak)

4. **PEMINJAMAN** (Transaksi Peminjaman)
   - Transaksi peminjaman alat oleh pengguna
   - Status: menunggu, disetujui, ditolak, dikembalikan

5. **PENGEMBALIAN** (Data Pengembalian)
   - Catatan pengembalian alat
   - Menghitung denda keterlambatan dan kerusakan

6. **LOG_AKTIVITAS** (Riwayat Aktivitas)
   - Mencatat semua aktivitas dalam sistem
   - Aksi: ajukan, setujui, tolak, kembali, hapus, dll

7. **KEUANGAN** (Transaksi Keuangan)
   - Catatan pemasukan dan pengeluaran
   - Jenis: pemasukan/pengeluaran

8. **PESAN_KONTAK** (Pesan Kontak)
   - Pesan dari pengunjung melalui form kontak
   - Tabel standalone tanpa relasi

### Kardinalitas Relasi

- **USERS → PEMINJAMAN**: One-to-Many (Satu user bisa mengajukan banyak peminjaman)
- **KATEGORI → ALAT**: One-to-Many (Satu kategori memiliki banyak alat)
- **ALAT → PEMINJAMAN**: One-to-Many (Satu alat bisa dipinjam berkali-kali)
- **PEMINJAMAN → PENGEMBALIAN**: One-to-One (Satu peminjaman memiliki satu data pengembalian)
- **USERS → PENGEMBALIAN**: One-to-Many (Petugas/admin memproses banyak pengembalian)
- **USERS → LOG_AKTIVITAS**: One-to-Many (Satu user melakukan banyak aktivitas)
- **USERS → KEUANGAN**: One-to-Many (Satu user mencatat banyak transaksi keuangan)

### Keterangan Khusus

- Tabel **PENGEMBALIAN** memiliki 2 foreign key ke USERS:
  - `petugas_id`: Petugas yang memproses pengembalian
  - `dilunasi_oleh`: Petugas yang menandai denda lunas
  
- Kolom **status** pada PEMINJAMAN:
  - `menunggu`: Pengajuan menunggu persetujuan
  - `disetujui`: Sedang dipinjam
  - `ditolak`: Pengajuan ditolak
  - `dikembalikan`: Sudah dikembalikan

- Kolom **status_denda** pada PENGEMBALIAN:
  - `tidak_ada`: Tidak ada denda
  - `belum_lunas`: Denda belum dibayar
  - `lunas`: Denda sudah dibayar

## Business Rules

1. User dengan role 'pelajar' harus terverifikasi sebelum bisa meminjam
2. Alat hanya bisa dipinjam jika kondisi 'baik' dan stok tersedia
3. Sistem menghitung denda keterlambatan otomatis saat pengembalian
4. Denda kerusakan ditentukan oleh petugas berdasarkan kondisi kembali
5. Log aktivitas mencatat setiap aksi penting dalam sistem

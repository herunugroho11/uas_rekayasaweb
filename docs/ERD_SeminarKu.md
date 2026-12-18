# Entity Relationship Diagram (ERD) SeminarKu

## Deskripsi

ERD ini menggambarkan hubungan antar tabel pada aplikasi
Sistem Informasi Pendaftaran Seminar SeminarKu.

Database menggunakan MySQL dengan relasi primary key,
foreign key, unique constraint, dan index.

## Diagram ERD

```mermaid
erDiagram
    USERS ||--o| PESERTA : memiliki
    KATEGORI_EVENT ||--o{ EVENTS : mengelompokkan
    PESERTA ||--o{ PENDAFTARAN : melakukan
    EVENTS ||--o{ PENDAFTARAN : menerima
    PENDAFTARAN ||--o| PEMBAYARAN : memiliki

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
    }

    KATEGORI_EVENT {
        bigint id PK
        string nama_kategori UK
        text deskripsi
    }

    EVENTS {
        bigint id PK
        bigint kategori_event_id FK
        string nama_event
        text deskripsi
        string lokasi
        datetime tanggal_mulai
        datetime tanggal_selesai
        datetime batas_pendaftaran
        int kuota
        decimal harga_tiket
        string poster
        string status
    }

    PESERTA {
        bigint id PK
        bigint user_id FK_UK
        string nama_lengkap
        string nim UK
        string no_hp
        text alamat
    }

    PENDAFTARAN {
        bigint id PK
        bigint peserta_id FK
        bigint event_id FK
        string kode_tiket UK
        datetime tanggal_daftar
        string status
    }

    PEMBAYARAN {
        bigint id PK
        bigint pendaftaran_id FK_UK
        string metode_pembayaran
        decimal jumlah_bayar
        string bukti_pembayaran
        datetime tanggal_bayar
        string status
        text catatan_admin
    }
```

## Penjelasan Relasi

1. Users dengan Peserta: satu akun pengguna memiliki satu profil peserta.
2. Kategori Event dengan Events: satu kategori dapat memiliki banyak event.
3. Peserta dengan Pendaftaran: satu peserta dapat melakukan banyak pendaftaran.
4. Events dengan Pendaftaran: satu event dapat menerima banyak pendaftaran.
5. Pendaftaran dengan Pembayaran: satu pendaftaran memiliki maksimal satu data pembayaran.

## Integritas Database

- Setiap tabel memiliki primary key.
- Relasi antar tabel menggunakan foreign key.
- Email, nama kategori, kode tiket, dan beberapa kolom lain menggunakan unique constraint.
- Relasi foreign key menggunakan aturan penghapusan sesuai migration.
- Pendaftaran menggunakan unique gabungan peserta_id dan event_id untuk mencegah pendaftaran ganda.

## Catatan

Diagram dibuat berdasarkan struktur migration dan model aplikasi SeminarKu.
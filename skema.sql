CREATE TABLE pengguna (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    sandi TEXT NOT NULL,
    peran TEXT NOT NULL CHECK (peran IN ('pelapor', 'pengelola')),
    unit TEXT,
    dibuat_pada TEXT NOT NULL
);

CREATE TABLE aset (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kode_aset TEXT NOT NULL UNIQUE,
    nama_aset TEXT NOT NULL,
    kategori TEXT NOT NULL,
    gedung TEXT NOT NULL,
    lantai TEXT NOT NULL,
    ruang TEXT NOT NULL,
    token_qr TEXT NOT NULL UNIQUE,
    status_aset TEXT NOT NULL DEFAULT 'aktif'
);

CREATE TABLE laporan (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nomor_tiket TEXT NOT NULL UNIQUE,
    aset_id INTEGER NOT NULL REFERENCES aset (id),
    pelapor_id INTEGER NOT NULL REFERENCES pengguna (id),
    kategori_kerusakan TEXT NOT NULL,
    keterangan TEXT NOT NULL,
    berkas_foto TEXT,
    prioritas TEXT NOT NULL DEFAULT 'sedang',
    status TEXT NOT NULL DEFAULT 'Diterima'
        CHECK (status IN ('Diterima', 'Diverifikasi', 'Dalam Pengerjaan', 'Selesai', 'Ditolak')),
    dibuat_pada TEXT NOT NULL,
    ditutup_pada TEXT
);

CREATE TABLE riwayat_laporan (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    laporan_id INTEGER NOT NULL REFERENCES laporan (id),
    pengelola_id INTEGER REFERENCES pengguna (id),
    status_lama TEXT,
    status_baru TEXT NOT NULL,
    catatan TEXT,
    foto_bukti TEXT,
    dibuat_pada TEXT NOT NULL
);

CREATE INDEX idx_laporan_status ON laporan (status);
CREATE INDEX idx_laporan_aset ON laporan (aset_id);
CREATE INDEX idx_riwayat_laporan ON riwayat_laporan (laporan_id);

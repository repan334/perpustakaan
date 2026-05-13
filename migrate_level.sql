-- ================================================================
-- Migration: Ubah enum Level di tabel user dari 'Petugas' → 'Pegawai'
-- Dan tambah kolom level di tabel pengunjung (jika belum ada)
-- ================================================================

-- 1. Ubah enum Level di tabel user
ALTER TABLE `user` MODIFY `Level` enum('Admin','Pegawai','Peminjam') NOT NULL DEFAULT 'Peminjam';

-- 2. Update data user yang levelnya 'Petugas' menjadi 'Pegawai'
UPDATE `user` SET `Level` = 'Pegawai' WHERE `Level` = 'Petugas';

-- 3. Tambah kolom level di tabel pengunjung (jika belum ada)
-- User sudah menambahkan ini secara manual, tapi untuk dokumentasi:
-- ALTER TABLE `pengunjung` ADD `level` enum('Admin','Pegawai','Peminjam') NOT NULL DEFAULT 'Peminjam';

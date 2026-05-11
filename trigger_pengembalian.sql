DELIMITER //

CREATE TRIGGER trg_kembalikan_buku
AFTER UPDATE ON peminjaman
FOR EACH ROW
BEGIN
    -- Trigger hanya aktif jika status BERUBAH dari 'Dipinjam' ke 'Dikembalikan'
    -- Mencegah double-increment jika UPDATE dijalankan berulang kali
    IF NEW.status = 'Dikembalikan' AND OLD.status = 'Dipinjam' THEN
        UPDATE buku
        SET stock = stock + 1
        WHERE ISBN = NEW.ISBN;
    END IF;
END;
//

DELIMITER ;

SHOW TRIGGERS FROM `perpus.repan`;
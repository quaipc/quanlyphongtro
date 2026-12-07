<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Thủ tục duyệt tài khoản và hai view mới/cập nhật theo script SQL (lấy nguyên văn).
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_duyet_tai_khoan');
        DB::unprepared(<<<'SQL'
CREATE PROCEDURE sp_duyet_tai_khoan(IN p_nguoi_dung_id INT)
BEGIN
  DECLARE v_vai_tro VARCHAR(20);
  DECLARE v_tt VARCHAR(20);

  START TRANSACTION;
  SELECT vai_tro, trang_thai INTO v_vai_tro, v_tt
  FROM nguoi_dung WHERE id = p_nguoi_dung_id FOR UPDATE;

  IF v_tt IS NULL OR v_tt <> 'cho_duyet' THEN
    ROLLBACK;
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tài khoản không tồn tại hoặc không ở trạng thái chờ duyệt';
  END IF;

  UPDATE nguoi_dung SET trang_thai = 'hoat_dong' WHERE id = p_nguoi_dung_id;

  IF v_vai_tro = 'chu_tro' THEN
    INSERT INTO dich_vu (chu_tro_id, ten, don_gia, don_vi) VALUES
      (p_nguoi_dung_id, 'Điện', 3500, 'kWh'),
      (p_nguoi_dung_id, 'Nước', 20000, 'm3'),
      (p_nguoi_dung_id, 'Rác', 20000, 'tháng'),
      (p_nguoi_dung_id, 'Internet', 100000, 'tháng');
  END IF;
  COMMIT;
END
SQL);

        DB::unprepared('DROP VIEW IF EXISTS v_hoa_don_can_nhac_no');
        DB::unprepared(<<<'SQL'
CREATE VIEW v_hoa_don_can_nhac_no AS
SELECT h.id AS hoa_don_id, h.hop_dong_id, n.chu_tro_id, h.thang, h.tong_tien, h.han_thanh_toan,
       DATEDIFF(CURDATE(), h.han_thanh_toan) AS so_ngay_qua_han
FROM hoa_don h
JOIN hop_dong hd ON hd.id = h.hop_dong_id
JOIN phong p ON p.id = hd.phong_id
JOIN nha_tro n ON n.id = p.nha_tro_id
WHERE h.trang_thai = 'qua_han'
  AND DATEDIFF(CURDATE(), h.han_thanh_toan) >= 4
SQL);

        DB::unprepared('DROP VIEW IF EXISTS v_phong_co_the_thue');
        DB::unprepared(<<<'SQL'
CREATE VIEW v_phong_co_the_thue AS
SELECT p.id AS phong_id, p.nha_tro_id, n.chu_tro_id, n.ten AS ten_nha_tro, n.dia_chi,
       p.ma_phong, p.dien_tich, p.gia_thue, p.mo_ta
FROM phong p
JOIN nha_tro n ON n.id = p.nha_tro_id
JOIN nguoi_dung c ON c.id = n.chu_tro_id
WHERE p.trang_thai = 'trong'
  AND c.vai_tro = 'chu_tro'
  AND c.trang_thai = 'hoat_dong'
  AND c.ngan_hang IS NOT NULL
  AND c.so_tai_khoan IS NOT NULL
  AND c.chu_tai_khoan IS NOT NULL
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS v_phong_co_the_thue');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_duyet_tai_khoan');
    }
};

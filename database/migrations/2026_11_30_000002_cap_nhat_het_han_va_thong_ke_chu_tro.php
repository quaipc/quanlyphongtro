<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Cập nhật sp_xu_ly_het_han (thêm: yêu cầu chờ chủ trọ duyệt quá 3 ngày thì hết hạn) và tạo view thống kê chủ trọ.
// Lấy nguyên văn từ file SQL.
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_xu_ly_het_han');
        DB::unprepared(<<<'SQL'
CREATE PROCEDURE sp_xu_ly_het_han()
BEGIN
  START TRANSACTION;

  -- (1) Quá 24 giờ chưa chuyển cọc: hết hạn, phòng về trống.
  --     Yêu cầu đã có biên lai chờ xác nhận (cho_xac_nhan) không bị tự hủy.
  UPDATE yeu_cau_giu_cho y
  JOIN phong p ON p.id = y.phong_id
  SET y.trang_thai = 'het_han',
      p.trang_thai = IF(p.trang_thai = 'da_giu_cho', 'trong', p.trang_thai)
  WHERE y.trang_thai = 'cho_coc' AND y.han_chuyen_coc < NOW();

  -- (2) Đã cọc nhưng quá 7 ngày chưa ký: hủy hợp đồng chờ ký, phòng về trống.
  --     Cọc chuyển sang 'cho_xu_ly' để chủ trọ quyết định giữ hay hoàn
  --     (khách không ký có thể do lỗi của chủ trọ).
  UPDATE hop_dong h
  JOIN yeu_cau_giu_cho y ON y.id = h.yeu_cau_id
  SET h.trang_thai = 'da_huy'
  WHERE y.trang_thai = 'da_coc' AND y.han_giu < CURDATE() AND h.trang_thai = 'cho_ky';

  UPDATE yeu_cau_giu_cho y
  JOIN phong p ON p.id = y.phong_id
  SET y.trang_thai = 'het_han',
      y.xu_ly_coc = 'cho_xu_ly',
      p.trang_thai = IF(p.trang_thai = 'da_giu_cho', 'trong', p.trang_thai)
  WHERE y.trang_thai = 'da_coc' AND y.han_giu < CURDATE();

  -- (3) Hợp đồng đã ký nhưng quá ngày bắt đầu mà khách chưa nhận phòng
  --     (phòng vẫn 'da_giu_cho'): hủy hợp đồng, phòng về trống,
  --     cọc chuyển sang 'cho_xu_ly' để chủ trọ quyết định.
  UPDATE yeu_cau_giu_cho y
  JOIN hop_dong h ON h.yeu_cau_id = y.id
  JOIN phong p ON p.id = h.phong_id
  SET y.trang_thai = 'da_huy',
      y.xu_ly_coc = 'cho_xu_ly',
      h.trang_thai = 'da_huy',
      p.trang_thai = 'trong'
  WHERE h.trang_thai = 'hieu_luc'
    AND p.trang_thai = 'da_giu_cho'
    AND h.ngay_bat_dau < CURDATE();

  -- (4) Hóa đơn quá hạn thanh toán.
  UPDATE hoa_don SET trang_thai = 'qua_han'
  WHERE trang_thai = 'chua_thanh_toan' AND han_thanh_toan < CURDATE();

  -- (5) Yêu cầu chờ chủ trọ duyệt quá 3 ngày (kể từ lúc gửi): hết hạn, khách có thể gửi lại.
  --     Ở trạng thái này phòng chưa bị giữ nên không đổi trạng thái phòng.
  UPDATE yeu_cau_giu_cho
  SET trang_thai = 'het_han'
  WHERE trang_thai = 'cho_duyet' AND created_at < DATE_SUB(NOW(), INTERVAL 3 DAY);

  COMMIT;
END
SQL);

        DB::unprepared('DROP VIEW IF EXISTS v_thong_ke_chu_tro');
        DB::unprepared(<<<'SQL'
CREATE VIEW v_thong_ke_chu_tro AS
SELECT c.id AS chu_tro_id, c.ho_ten, c.email, c.trang_thai AS trang_thai_tai_khoan,
       COUNT(DISTINCT n.id) AS so_nha_tro,
       COUNT(DISTINCT p.id) AS so_phong,
       COUNT(DISTINCT CASE WHEN p.trang_thai IN ('dang_thue','cho_tra_phong') THEN p.id END) AS so_phong_dang_thue,
       COUNT(DISTINCT h.id) AS so_hop_dong_hieu_luc
FROM nguoi_dung c
LEFT JOIN nha_tro n ON n.chu_tro_id = c.id
LEFT JOIN phong p ON p.nha_tro_id = n.id
LEFT JOIN hop_dong h ON h.phong_id = p.id AND h.trang_thai IN ('hieu_luc','cho_thanh_ly')
WHERE c.vai_tro = 'chu_tro'
GROUP BY c.id, c.ho_ten, c.email, c.trang_thai
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS v_thong_ke_chu_tro');
    }
};

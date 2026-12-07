<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Phong extends Model
{
    protected $table = 'phong';
    public $timestamps = false;
    protected $guarded = [];

    // Nhãn tiếng Việt của trạng thái phòng
    public const NHAN_TRANG_THAI = [
        'trong'         => 'Trống',
        'da_giu_cho'    => 'Đã giữ chỗ',
        'dang_thue'     => 'Đang thuê',
        'cho_tra_phong' => 'Chờ trả phòng',
        'bao_tri'       => 'Bảo trì',
    ];

    // Các trạng thái do quy trình giữ chỗ/hợp đồng điều khiển, chủ trọ không đổi tay
    public const TRANG_THAI_DO_QUY_TRINH = ['da_giu_cho', 'dang_thue', 'cho_tra_phong'];

    protected function casts(): array
    {
        return [
            'dien_tich' => 'decimal:2',
        ];
    }

    public function dangTrongQuyTrinh(): bool
    {
        return in_array($this->trang_thai, self::TRANG_THAI_DO_QUY_TRINH, true);
    }

    public function anhPhong()      { return $this->hasMany(AnhPhong::class); }
    public function lichXem()       { return $this->hasMany(LichXem::class); }
    public function yeuCauGiuCho()  { return $this->hasMany(YeuCauGiuCho::class); }
    public function hopDong()       { return $this->hasMany(HopDong::class); }
    public function suCo()          { return $this->hasMany(SuCo::class); }

    public function nhaTro() { return $this->belongsTo(NhaTro::class); }

    // Phòng thuộc các nhà trọ của chủ trọ có mã $chuTroId
    public function scopeCuaChuTro($query, $chuTroId)
    {
        return $query->whereHas('nhaTro', fn ($n) => $n->where('chu_tro_id', $chuTroId));
    }

    // Phòng khách có thể tìm thấy và đặt: dùng view v_phong_co_the_thue để mọi nơi áp dụng cùng một điều kiện
    // (phòng trống, chủ trọ đang hoạt động và đã khai đủ thông tin nhận tiền).
    public function scopeCoTheThue($query)
    {
        return $query->whereIn($this->getTable() . '.id', DB::table('v_phong_co_the_thue')->select('phong_id'));
    }

    // Phòng của chủ trọ bị khóa hoặc chưa khai thông tin nhận tiền thì không hiển thị với khách
    public function hienThiDuoc(): bool
    {
        $chu = $this->nhaTro?->chuTro;

        return $chu
            && $chu->vai_tro === 'chu_tro'
            && $chu->trang_thai === 'hoat_dong'
            && filled($chu->ngan_hang) && filled($chu->so_tai_khoan) && filled($chu->chu_tai_khoan);
    }
}

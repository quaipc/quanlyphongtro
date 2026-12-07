<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaoLoi extends Model
{
    protected $table = 'bao_loi';
    public $timestamps = false;
    protected $guarded = [];

    public const NHAN = [
        'moi'        => 'Mới gửi',
        'dang_xu_ly' => 'Đang xử lý',
        'da_xu_ly'   => 'Đã xử lý',
    ];

    protected function casts(): array
    {
        return ['ngay_gui' => 'datetime'];
    }

    public function nhan(): string
    {
        return self::NHAN[$this->trang_thai] ?? $this->trang_thai;
    }

    public function nguoiGui()   { return $this->belongsTo(User::class, 'nguoi_gui_id'); }
    public function nguoiXuLy()  { return $this->belongsTo(User::class, 'nguoi_xu_ly_id'); }
}

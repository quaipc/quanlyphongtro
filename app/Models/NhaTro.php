<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhaTro extends Model
{
    protected $table = 'nha_tro';
    public $timestamps = false;
    protected $guarded = [];

    public function chuTro() { return $this->belongsTo(User::class, 'chu_tro_id'); }
    public function phong()  { return $this->hasMany(Phong::class); }
}

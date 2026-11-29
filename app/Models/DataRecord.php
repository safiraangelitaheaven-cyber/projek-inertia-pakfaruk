<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model untuk satu baris data yang disimpan pada tabel data_records.
class DataRecord extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi melalui mass assignment, misalnya saat create() atau update().
    protected $fillable = [
        'name',
        'description',
    ];

    // Setiap data record dimiliki oleh satu pengguna melalui kolom user_id.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbRegistration extends Model
{
    use LogsAdminActivity;

    protected $fillable = [
        'period_id', 'no_pendaftaran', 'nama', 'nisn', 'tempat_lahir', 'tgl_lahir', 'jk',
        'asal_sekolah', 'nama_ortu', 'no_hp', 'alamat', 'berkas', 'status', 'catatan',
    ];

    protected $casts = ['tgl_lahir' => 'date', 'berkas' => 'array'];

    public function period(): BelongsTo
    {
        return $this->belongsTo(PpdbPeriod::class, 'period_id');
    }
}

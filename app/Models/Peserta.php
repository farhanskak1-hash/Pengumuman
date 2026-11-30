<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    public const STATUS_LULUS = 'LULUS';

    public const STATUS_TIDAK_LULUS = 'TIDAK LULUS';

    public const VALID_STATUSES = [
        self::STATUS_LULUS,
        self::STATUS_TIDAK_LULUS,
    ];

    /**
     * Nama tabel pada database.
     *
     * @var string
     */
    protected $table = 'peserta';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'npm',
        'nama',
        'program_studi',
        'status',
    ];

    /**
     * Memastikan status di database termasuk nilai yang sah.
     */
    public function hasValidStatus(): bool
    {
        return in_array($this->status, self::VALID_STATUSES, true);
    }
}

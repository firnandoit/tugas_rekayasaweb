<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Dilempar saat kuota gelombang PPDB sudah penuh. Ditangkap di
 * PpdbController::store() supaya berkas yang sudah terlanjur diunggah
 * ikut dihapus dan pendaftar mendapat pesan yang jelas.
 */
class PpdbQuotaFullException extends RuntimeException
{
    //
}

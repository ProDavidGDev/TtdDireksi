<?php

namespace App\Enums;

class DocumentStatus
{
    public const SUBMITTED = 'submitted';
    public const CLAIMED_LEGAL = 'claimed_legal';
    public const CLAIMED_SECRETARY = 'claimed_secretary';
    public const WAITING_DIRECTOR = 'waiting_director';
    public const REVISION = 'revision';
    public const REJECTED = 'rejected';
    public const AWAITING_STAMP = 'awaiting_stamp';
    public const COMPLETED = 'completed';
    public const PENDING = 'pending';
    public const RETURNED = 'returned_to_unit';

    public static function labels(): array
    {
        return [
            self::SUBMITTED => 'Menunggu Review',
            self::CLAIMED_LEGAL => 'Diproses Kepala Legal',
            self::CLAIMED_SECRETARY => 'Diproses Sekretaris Direktur',
            self::WAITING_DIRECTOR => 'Menunggu Direktur',
            self::REVISION => 'Perlu Revisi',
            self::REJECTED => 'Ditolak',
            self::AWAITING_STAMP => 'Proses Stempel Kepala Legal',
            self::COMPLETED => 'Selesai',
            self::PENDING => 'Pending',
            self::RETURNED => 'Dikembalikan ke Unit',
        ];
    }
}

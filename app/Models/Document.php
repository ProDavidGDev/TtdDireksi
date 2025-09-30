<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

use App\Models\User;
use Illuminate\Support\Carbon;
use Carbon\CarbonInterface;

class Document extends Model
{
    use HasFactory;

    /* ===================== Status Direktur ===================== */
    public const ST_PENDING  = 'PENDING';
    public const ST_REVISI   = 'REVISI';
    public const ST_REJECTED = 'REJECTED';
    public const ST_ACCEPTED = 'ACCEPTED';

    /* ===================== Status Sekretaris ==================== */
    public const SEC_PENDING = 'PENDING';
    public const SEC_DONE    = 'DONE';
    public const SEC_CANCEL  = 'CANCEL';

    public const UNIT_INPUT_FIELDS = [
    /* ====== Field yang aman diisi Unit saat submit ====== */
    protected $fillable = [
        'employee_nik',
        'employee_name',
        'unit_name',
        'submitted_at',
        'sk_protap_date',
        'needed_at',
        'doc_type',
        'doc_category',
        'doc_pages',
        'purpose',
        'purpose_detail',
        'file_url',
        'file_path',
        'created_by',
        'submitted_by',
        'resubmitted_at',
    ];
        'employee_nik', 'employee_name', 'unit_name',
        'submitted_at', 'sk_protap_date', 'needed_at',
        'doc_type', 'doc_category', 'doc_pages', 'purpose', 'purpose_detail',
        'file_url', 'file_path',
        'created_by', 'submitted_by', 'resubmitted_at',
    'employee_nik','employee_name','unit_name',
    'submitted_at','sk_protap_date','needed_at',
    'doc_type','doc_pages','purpose','purpose_detail',
    'needs_stamp','file_url','file_path',
    'created_by','submitted_by', 'resubmitted_at', 'qr_required',      // <- penting
];
        'employee_nik','employee_name','unit_name',
        'submitted_at','sk_protap_date','needed_at',
        'doc_type','doc_category','doc_pages','purpose','purpose_detail',
        'needs_stamp','file_url','file_path',
        'created_by','submitted_by', 'resubmitted_at', 'qr_required',
        'is_cito',
    ];

    /* ====== Field yang aman diisi Unit saat submit ====== */
    protected $fillable = self::UNIT_INPUT_FIELDS;

    /* ====== Field proses dikunci (diubah per-role via controller) ====== */
    protected $guarded = [
        // status & catatan
        'status',
        'keterangan',

        // direktur
        'approval_place',
        'approved_at',
        'approved_by',
        'director_signature_path',

        // pasca-ACC legal
        'ttd_method',
        'pic',
        'is_stamped',
        'qr_required',
        'qr_url',
        'qr_token',

        // sekretaris
        'attachment_signed_url',
        'released_at',
        'sec_status',

        // forward
        'fwd_to_secretary_by',
        'fwd_to_secretary_at',
        'fwd_to_director_by',
        'fwd_to_director_at',

        // penyerahan ke unit (gate visibilitas final)
        'delivered_by',
        'delivered_at',

        // tracking creator/submitter (diisi server-side)
        'created_by',
        'submitted_by',

        // jika ada upload ke storage lokal
        'file_path',
    ];

    protected $casts = [
        'submitted_at'        => 'datetime',
        'sk_protap_date'      => 'date',
        'needed_at'           => 'date',
        'needs_stamp'         => 'boolean',
        'is_cito'             => 'boolean',
        'fwd_to_secretary_at' => 'datetime',
        'fwd_to_director_at'  => 'datetime',
        'approved_at'         => 'datetime',
        'released_at'         => 'datetime',
        'delivered_at'        => 'datetime',
        'is_stamped'          => 'boolean',
        'qr_required'         => 'boolean',
        'resubmitted_at'      => 'datetime',
        'submitted_at'          => 'datetime',
        'sk_protap_date'        => 'date',
        'needed_at'             => 'date',
        'is_cito'               => 'boolean',
        'fwd_to_secretary_at'   => 'datetime',
        'fwd_to_director_at'    => 'datetime',
        'approved_at'           => 'datetime',
        'released_at'           => 'datetime',
        'delivered_at'          => 'datetime',
        'is_stamped'            => 'boolean',
        'qr_required'           => 'boolean',
        'resubmitted_at'        => 'datetime',
        'needed_at'             => 'date',
        'is_cito'               => 'boolean',
    ];

    /* ========================= Scopes ========================== */
    public function scopeVisibleToDirector($query)
    {
        return $query->whereNotNull('fwd_to_director_at');
    }

    public function scopeVisibleToSecretary($query)
    {
        return $query->whereNotNull('fwd_to_secretary_at');
    }

    public function scopeLegalTriage($query)
    {
        return $query->whereNull('fwd_to_secretary_at');
    }

    // Sekretaris: initial triage (jika memang masih dipakai di controller)
    public function scopeSecretaryInitialTriage($query)
    {
        return $query->whereNotNull('fwd_to_secretary_at')
            ->whereNull('fwd_to_director_at');
    }

    public function scopeSecretaryTriage($query)
    {
        return $query->whereNotNull('fwd_to_secretary_at')
            ->whereNull('fwd_to_director_at');
    }

    public function scopeSecretaryQueue($query)
    {
        return $query->where(function ($scope) {
            $scope->whereNotNull('fwd_to_secretary_at')
                ->whereNull('fwd_to_director_at')
                ->orWhere(function ($nested) {
                    $nested->whereNull('fwd_to_secretary_at')
                        ->whereNull('fwd_to_director_at');
                });
        });
    }

    /* ===================== Helper Status ====================== */
    public function isRejectedOrNeedsRevision(): bool
    {
        return in_array($this->status, [self::ST_REJECTED, self::ST_REVISI], true);
    }

    public function isFinal(): bool
    {
        if ($this->needs_stamp) {
            // final jika stempel sudah ditempel atau sudah diserahkan
            return (bool) $this->is_stamped || !is_null($this->delivered_at);
        }

        // tidak perlu stempel -> final jika Sekretaris DONE atau sudah diserahkan
        return $this->sec_status === self::SEC_DONE || !is_null($this->delivered_at);
    }

    /* ============ Logika visibilitas detail untuk Unit ============ */
    public function canBeViewedByUnit(User $user): bool
    {
        if ($user->role !== 'unit') {
            return false;
        }

        $isOwner = (int) $this->submitted_by === (int) $user->id
            || (int) $this->created_by === (int) $user->id;

        // aturan baru: selama bukan PENDING
        return $isOwner && $this->status !== self::ST_PENDING;
    }

    /** Helper dipakai di Blade: $document->can_view_detail */
    public function getCanViewDetailAttribute(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        $user = auth()->user();
        if (in_array($user->role, ['admin', 'head_legal', 'secretary', 'director'], true)) {
            return true;
        }

        return $this->canBeViewedByUnit($user);
    }

    /** Pesan status untuk Unit ketika detail masih terkunci. */
    public function statusMessageForUnit(): string
    {
        if ($this->isRejectedOrNeedsRevision()) {
            return $this->status === self::ST_REVISI
                ? 'Perlu revisi – silakan lihat catatan.'
                : 'Ditolak – silakan lihat alasan.';
        }

        if ($this->status === self::ST_PENDING) {
            return 'Menunggu persetujuan Direktur.';
        }

        if ($this->status === self::ST_ACCEPTED) {
            if ($this->needs_stamp && !$this->is_stamped) {
                return 'Disetujui Direktur. Menunggu stempel dari Kepala Legal.';
            }

            if (!$this->needs_stamp && $this->sec_status !== self::SEC_DONE) {
                return 'Disetujui Direktur. Menunggu finalisasi/serah-terima Sekretaris.';
            }
        }

        return 'Dokumen sedang diproses.';
    }

    /* =================== Badge helpers untuk UI =================== */
    public function getStatusBadgeClassAttribute(): string
    {
        return [
            self::ST_PENDING  => 'badge-secondary',
            self::ST_REVISI   => 'badge-danger',
            self::ST_REJECTED => 'badge-danger',
            self::ST_ACCEPTED => 'badge-success',
        ][$this->status] ?? 'badge-secondary';
    }

    public function getSecStatusBadgeClassAttribute(): string
    {
        return [
            self::SEC_PENDING => 'badge-secondary',
            self::SEC_DONE    => 'badge-success',
            self::SEC_CANCEL  => 'badge-danger',
        ][$this->sec_status] ?? 'badge-secondary';
    }

    public function getForwardStageAttribute(): string
    {
        if ($this->fwd_to_director_at) {
            return 'Ke Direktur';
        }

        if ($this->fwd_to_secretary_at) {
            return 'Ke Sekretaris';
        }

        return 'Belum Diteruskan';
    }

    /* ==================== Otomasi Alur Dokumen ==================== */
    protected static function booted(): void
    {
        static::saving(function (Document $document) {
            $document->syncWorkflowFlags();
        });
    }

    public function syncWorkflowFlags(): void
    {
        $this->needs_stamp = self::needsStampFor($this->doc_category);
        $this->is_cito     = self::isCitoRequired($this->needed_at);

        [$qrRequired, $ttdMethod] = self::determineSignatureHandling($this->doc_type, (int) $this->doc_pages);
        $this->qr_required = $qrRequired;
        $this->ttd_method  = $ttdMethod;

        if (!$this->qr_required) {
            $this->qr_token = null;
            $this->qr_url   = null;
        }
    }

    public static function needsStampFor(?string $category): bool
    {
        return strtoupper((string) $category) === 'SPO';
    }

    public static function isCitoRequired($neededAt): bool
    {
        if (!$neededAt) {
            return false;
        }

        $date = $neededAt instanceof Carbon ? $neededAt : Carbon::parse($neededAt);

        return now(config('app.timezone'))->diffInDays($date, false) < 2;
    }

    /**
     * Tentukan apakah dokumen memakai QR code atau tanda tangan digital langsung.
     *
     * @return array{0:bool,1:?string}
     */
    public static function determineSignatureHandling(?string $docType, int $pages): array
    {
        $normalizedType = strtoupper((string) $docType ?: 'INTERNAL');
        $pages = max($pages, 0);

        if ($pages > 20) {
            if ($normalizedType === 'INTERNAL') {
                return [true, 'INTERNAL'];
            }

            return [false, 'EKSTERNAL'];
        }

        // <= 20 lembar: tanda tangan digital langsung
        return [false, $normalizedType === 'EKSTERNAL' ? 'EKSTERNAL' : 'INTERNAL'];
    }

    public function requiresQr(): bool
    {
        return (bool) $this->qr_required;
      
    /** Tentukan apakah dokumen harus ditandai sebagai CITO. */
    public static function shouldMarkAsCito($neededAt): bool
    {
        if (empty($neededAt)) {
            return false;
        }

        if (!$neededAt instanceof CarbonInterface) {
            try {
                $neededAt = Carbon::parse($neededAt);
            } catch (\Throwable $e) {
                return false;
            }
        }

        return $neededAt->lessThanOrEqualTo(now()->addDays(2));
    }

    /* ========================== Relasi =========================== */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submittedByUser()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function forwardedToSecretaryBy()
    {
        return $this->belongsTo(User::class, 'fwd_to_secretary_by');
    }

    public function forwardedToDirectorBy()
    {
        return $this->belongsTo(User::class, 'fwd_to_director_by');
    }

    public function deliveredBy()
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }
}

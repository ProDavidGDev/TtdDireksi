<?php

namespace App\Services;

use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DocumentWorkflowService
{
    /** Direktur menyetujui (belum unlock untuk Unit) */
    public function approve(Document $doc, User $actor, array $payload = []): Document
    {
        return DB::transaction(function () use ($doc, $actor, $payload) {
            $updates = [
                'status'      => Document::ST_ACCEPTED,
                'approved_by' => $actor->id,
                'approved_at' => now(),
            ];

            // Opsional: atribut tambahan saat approve
            foreach (['ttd_method','approval_place','director_signature_path','pic'] as $k) {
                if (array_key_exists($k, $payload) && !is_null($payload[$k])) {
                    $updates[$k] = $payload[$k];
                }
            }

            $doc->forceFill($updates)->save();
            // Belum unlock; menunggu stempel (jika perlu) atau release Sekretaris
            return $doc->fresh();
        });
    }

    /** Ditolak (Unit langsung boleh lihat detail + alasan) */
    public function reject(Document $doc, User $actor, string $reason): Document
    {
        return DB::transaction(function () use ($doc, $actor, $reason) {
            $doc->forceFill([
                'status'     => Document::ST_REJECTED,
                'keterangan' => $reason,
            ])->save();

            $doc->unlockVisibilityIfNeeded();
            return $doc->fresh();
        });
    }

    /** Minta revisi (Unit langsung boleh lihat catatan revisi) */
    public function revise(Document $doc, User $actor, string $notes): Document
    {
        return DB::transaction(function () use ($doc, $actor, $notes) {
            $doc->forceFill([
                'status'     => Document::ST_REVISI,
                'keterangan' => $notes,
            ])->save();

            $doc->unlockVisibilityIfNeeded();
            return $doc->fresh();
        });
    }

    /** Kepala Legal menempelkan stempel (jalur perlu stempel -> final) */
    public function stamp(Document $doc, User $actor, array $payload = []): Document
    {
        return DB::transaction(function () use ($doc, $actor, $payload) {
            $updates = [
                'is_stamped'     => true,
                'stamp_added_by' => $actor->id,
                'stamp_added_at' => now(),
            ];

            foreach (['attachment_signed_url','qr_required','qr_url'] as $k) {
                if (array_key_exists($k, $payload)) {
                    $updates[$k] = $payload[$k];
                }
            }

            $doc->forceFill($updates)->save();
            $doc->unlockVisibilityIfNeeded(); // final di jalur stempel
            return $doc->fresh();
        });
    }

    /** Sekretaris serah-terima ke Unit (jalur tanpa stempel -> final) */
    public function release(Document $doc, User $actor, ?string $note = null): Document
    {
        return DB::transaction(function () use ($doc, $actor, $note) {
            $updates = [
                'sec_status'  => Document::SEC_DONE,
                'released_at' => now(),
            ];
            if ($note) $updates['keterangan'] = $note;

            $doc->forceFill($updates)->save();
            $doc->unlockVisibilityIfNeeded(); // final di jalur tanpa stempel
            return $doc->fresh();
        });
    }

    /** (Opsional) Forward legal -> sekretaris */
    public function forwardToSecretary(Document $doc, User $actor): Document
    {
        return DB::transaction(function () use ($doc, $actor) {
            if (is_null($doc->fwd_to_secretary_at)) {
                $doc->forceFill([
                    'fwd_to_secretary_by' => $actor->id,
                    'fwd_to_secretary_at' => now(),
                ])->save();
            }
            return $doc->fresh();
        });
    }

    /** (Opsional) Sekretaris -> direktur */
    public function forwardToDirector(Document $doc, User $actor): Document
    {
        return DB::transaction(function () use ($doc, $actor) {
            if (is_null($doc->fwd_to_director_at)) {
                $doc->forceFill([
                    'fwd_to_director_by' => $actor->id,
                    'fwd_to_director_at' => now(),
                ])->save();
            }
            return $doc->fresh();
        });
    }
}

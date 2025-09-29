<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    // ====== Lihat detail ======
    public function view(User $user, Document $document): bool
{
    // Kepala Legal, Sekretaris, Admin: bebas lihat
    if (in_array($user->role, ['head_legal','secretary','admin'], true)) {
        return true;
    }

    // Direktur: hanya boleh jika sudah diforward ke direktur
    if ($user->role === 'director') {
        return !is_null($document->fwd_to_director_at);
    }

    // Unit: harus pemilik + status bukan PENDING
    if ($user->role === 'unit') {
        $owner = ((int) $document->created_by === (int) $user->id)
              || ((int) $document->submitted_by === (int) $user->id);

        return $owner && $document->status !== Document::ST_PENDING;
    }

    return false;
}

    // (opsional) kalau Anda pakai "index" dengan middleware can:viewAny
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin','head_legal','secretary','director','unit'], true);
    }

    public function approve(User $user, Document $doc): bool
    {
        return $user->role === 'director' && !is_null($doc->fwd_to_director_at);
    }
    public function revise(User $user, Document $doc): bool
    {
        return $user->role === 'director' && !is_null($doc->fwd_to_director_at);
    }
    public function reject(User $user, Document $doc): bool
    {
        return $user->role === 'director' && !is_null($doc->fwd_to_director_at);
    }

public function forwardToDirector(User $user, Document $doc): bool
    {
        return in_array($user->role, ['secretary'])    // tambahkan 'head_legal' jika mau
            && is_null($doc->fwd_to_director_at);      // belum pernah ke direktur
    }

    // Alias kalau di controller terlanjur pakai nama lain
    public function forward_director(User $user, Document $doc): bool
    {
        return $this->forwardToDirector($user, $doc);
    }

    // ====== Edit ======
    public function update(User $user, \App\Models\Document $doc): bool
{
    // hanya unit
    if ($user->role !== 'unit') return false;

    // harus pemilik (created_by atau submitted_by)
    $isOwner = ((int)$doc->created_by === (int)$user->id)
            || ((int)$doc->submitted_by === (int)$user->id);
    if (!$isOwner) return false;

    // HANYA boleh edit saat REVISI dan belum diteruskan ke siapa pun
    return $doc->status === \App\Models\Document::ST_REVISI
        && is_null($doc->fwd_to_secretary_at)
        && is_null($doc->fwd_to_director_at);
}
}

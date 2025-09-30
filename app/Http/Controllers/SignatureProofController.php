<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class SignatureProofController extends Controller
{
    public function __invoke(Request $request, string $token)
    {
        $document = Document::where('qr_token', $token)->firstOrFail();

        if ($document->status !== Document::ST_ACCEPTED) {
            abort(404);
        }

        return view('signatures.proof', [
            'document' => $document,
        ]);
    }
}

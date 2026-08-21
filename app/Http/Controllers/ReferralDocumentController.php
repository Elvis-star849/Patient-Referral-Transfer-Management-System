<?php

namespace App\Http\Controllers;

use App\Models\ReferralDocument;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReferralDocumentController extends Controller
{
    public function show(ReferralDocument $document): StreamedResponse
    {
        $this->authorize('view', $document->referral);

        return Storage::disk('local')->download($document->path, $document->original_name);
    }
}

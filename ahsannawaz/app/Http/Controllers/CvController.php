<?php

namespace App\Http\Controllers;

use App\Support\Cv;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CvController extends Controller
{
    /**
     * Stream the CV as a download.
     * Served through a route (not a raw asset link) so the filename stays
     * friendly and a missing file 404s cleanly instead of exposing the path.
     */
    public function download(): BinaryFileResponse
    {
        $path = Cv::path();

        abort_if($path === null, 404, 'No CV has been uploaded yet.');

        return response()->download($path, Cv::name());
    }
}

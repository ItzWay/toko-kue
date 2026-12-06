<?php

namespace App\Http\Controllers;

use App\Support\MediaStorage;
use Symfony\Component\HttpFoundation\Response;

class MediaController extends Controller
{
    /**
     * Serve uploaded public media when the static storage symlink is unavailable.
     */
    public function show(string $path): Response
    {
        return MediaStorage::serve($path);
    }
}

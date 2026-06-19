<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FichierController extends Controller
{
        public function downloadImage()
    {
        $path = 'public/images/image.jpg';
        $name = 'image.jpg';

        return Storage::download($path, $name);
    }
}

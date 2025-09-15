<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response as FacadesResponse;

class FileController extends Controller
{
    public function download($filename)
    {
        
        $path = asset('/storage/photos/'.$filename); //public_path('/storage/photos/'.$filename);  // Path to the file
        return $path;
        return FacadesResponse::download($path);
        //dd(File::exists($path));
        if (File::exists($path)) {
            return FacadesResponse::download($path);
        } else {
            abort(404);  // File not found
        }
    }
}

<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class VideosController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $videos = collect();

        if ($user && method_exists($user, 'alumno') && $user->alumno) {
            $gradoId = $user->alumno->grado_id;
            $seccionId = $user->alumno->seccion_id;

            $videos = Video::where('grado_id', $gradoId)
                ->where('seccion_id', $seccionId)
                ->get();
        }

        return view('student.videos', compact('videos'));
    }
}

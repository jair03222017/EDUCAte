<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Docente;
use App\Models\Grado;
use App\Models\Seccion;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class DocenteController extends Controller
{
    public function index(Request $request)
    {
        $query = Docente::query();
        if ($request->filled('nombres')) {
            $query->where('nombres', 'like', '%' . $request->nombres . '%');
        }
        if ($request->filled('apellido_paterno')) {
            $query->where('apellido_paterno', 'like', '%' . $request->apellido_paterno . '%');
        }
        if ($request->filled('apellido_materno')) {
            $query->where('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        }
        if ($request->filled('dni')) {
            $query->where('dni', 'like', '%' . $request->dni . '%');
        }
        $docentes = $query->get();
        return view('admin.docente.index', compact('docentes'));
    }

    public function create()
    {
        $grados = Grado::all();
        // Solo secciones con menos de 3 docentes asignados
        $seccions = \DB::table('seccions')
            ->leftJoin('docente_grado_seccion', 'seccions.id', '=', 'docente_grado_seccion.seccion_id')
            ->select('seccions.*', \DB::raw('COUNT(docente_grado_seccion.id) as total_docentes'))
            ->groupBy('seccions.id', 'seccions.nombre', 'seccions.grado_id', 'seccions.created_at', 'seccions.updated_at')
            ->having('total_docentes', '<', 3)
            ->get();
        return view('admin.docente.create', compact('grados', 'seccions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'dni' => 'required|digits:8|unique:docentes,dni',
            'email' => 'required|email|unique:docentes,email',
            'telefono' => 'nullable|string|max:20',
            'grados' => 'required|array',
            'grados.*' => 'exists:grados,id',
            'secciones' => 'required|array',
            'secciones.*' => 'exists:seccions,id',
        ]);
        $docente = Docente::create($request->only(['nombres','apellido_paterno','apellido_materno','dni','email','telefono']));

        // Asignar combinaciones grado-seccion (aulas)
        $grados = $request->input('grados', []);
        $secciones = $request->input('secciones', []);
        $total = min(count($grados), count($secciones));
        for ($i = 0; $i < $total; $i++) {
            $grado_id = $grados[$i];
            $seccion_id = $secciones[$i];
            $seccion = \DB::table('seccions')->where('id', $seccion_id)->where('grado_id', $grado_id)->first();
            if ($seccion) {
                $count = \DB::table('docente_grado_seccion')
                    ->where('grado_id', $grado_id)
                    ->where('seccion_id', $seccion_id)
                    ->count();
                if ($count < 3) {
                    \DB::table('docente_grado_seccion')->insert([
                        'docente_id' => $docente->id,
                        'grado_id' => $grado_id,
                        'seccion_id' => $seccion_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Generar usuario para el docente
        $nameBase = strtolower(mb_substr($request->nombres, 0, 1, 'UTF-8') . preg_replace('/\s+/', '', $request->apellido_paterno));
        $name = $nameBase;
        $email = $request->email;
        $count = 0;
        while (User::where('name', $name)->orWhere('email', $email)->exists()) {
            $name = $nameBase . ($count > 0 ? $count : '');
            $email = $name . '@gmail.com';
            $count++;
        }
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('123456789'),
            'role' => 'teacher',
        ]);

        // Enlazar el usuario con el docente
        $user->docente_id = $docente->id;
        $user->save();

        return redirect()->route('admin.docentes.index')->with('success', 'Docente y usuario creados correctamente.');
    }

    public function edit(Docente $docente)
    {
        $grados = Grado::all();
        $seccions = \DB::table('seccions')
            ->leftJoin('docente_grado_seccion', 'seccions.id', '=', 'docente_grado_seccion.seccion_id')
            ->select('seccions.*', \DB::raw('COUNT(docente_grado_seccion.id) as total_docentes'))
            ->groupBy('seccions.id', 'seccions.nombre', 'seccions.grado_id', 'seccions.created_at', 'seccions.updated_at')
            ->having('total_docentes', '<', 3)
            ->get();
        $grados_seleccionados = \DB::table('docente_grado_seccion')->where('docente_id', $docente->id)->pluck('grado_id')->toArray();
        $secciones_seleccionadas = \DB::table('docente_grado_seccion')->where('docente_id', $docente->id)->pluck('seccion_id')->toArray();
        return view('admin.docente.edit', compact('docente', 'grados', 'seccions', 'grados_seleccionados', 'secciones_seleccionadas'));
    }

    public function update(Request $request, Docente $docente)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'dni' => 'required|digits:8|unique:docentes,dni,' . $docente->id,
            'email' => 'required|email|unique:docentes,email,' . $docente->id,
            'telefono' => 'nullable|string|max:20',
            'grados' => 'required|array',
            'grados.*' => 'exists:grados,id',
            'secciones' => 'required|array',
            'secciones.*' => 'exists:seccions,id',
        ]);
        $docente->update($request->only(['nombres','apellido_paterno','apellido_materno','dni','email','telefono']));

        // Eliminar asignaciones previas
        \DB::table('docente_grado_seccion')->where('docente_id', $docente->id)->delete();
        // Asignar nuevas combinaciones grado-seccion
        $grados = $request->input('grados', []);
        $secciones = $request->input('secciones', []);
        $total = min(count($grados), count($secciones));
        for ($i = 0; $i < $total; $i++) {
            $grado_id = $grados[$i];
            $seccion_id = $secciones[$i];
            $seccion = \DB::table('seccions')->where('id', $seccion_id)->where('grado_id', $grado_id)->first();
            if ($seccion) {
                $count = \DB::table('docente_grado_seccion')
                    ->where('grado_id', $grado_id)
                    ->where('seccion_id', $seccion_id)
                    ->count();
                if ($count < 3) {
                    \DB::table('docente_grado_seccion')->insert([
                        'docente_id' => $docente->id,
                        'grado_id' => $grado_id,
                        'seccion_id' => $seccion_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        return redirect()->route('admin.docentes.index')->with('success', 'Docente actualizado correctamente.');
    }

    public function destroy(Docente $docente)
    {
        // Eliminar usuario relacionado por email
        User::where('email', $docente->email)->delete();
        $docente->delete();
        return redirect()->route('admin.docentes.index')->with('success', 'Docente y usuario eliminado correctamente.');
    }
    
}

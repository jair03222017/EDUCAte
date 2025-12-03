<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Alumno;
use App\Models\Docente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user() || !auth()->user()->hasRole('admin')) {
                abort(403, 'Acceso no autorizado');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:usersE,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,student,teacher'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario creado exitosamente');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('usersE')->ignore($user->id)
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,student,teacher'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario actualizado exitosamente');
    }

    /**
     * Crear usuarios faltantes a partir de Alumnos y Docentes que no tienen usuario.
     * - Para alumnos: genera un email basado en el DNI (si existe) o alumno_{id}@alumno.local
     *   y asigna el campo alumno_id en users.
     * - Para docentes: usa el email del docente si existe y no hay un usuario con ese email.
     * La contraseña por defecto para ambos será el DNI (si existe) o una cadena aleatoria.
     */
    public function createMissing(Request $request)
    {
        $created = [
            'alumnos' => [],
            'docentes' => [],
        ];

        // Alumnos sin usuario (usa la relación hasOne user en Alumno)
        $alumnos = Alumno::doesntHave('user')->get();
        foreach ($alumnos as $alumno) {
            // generar email único
            if (!empty($alumno->dni)) {
                $baseEmail = $alumno->dni . '@alumno.local';
            } else {
                $baseEmail = 'alumno_' . $alumno->id . '@alumno.local';
            }

            // asegurar unicidad
            $email = $baseEmail;
            $i = 1;
            while (User::where('email', $email)->exists()) {
                $email = preg_replace('/@.*$/', '', $baseEmail) . "_{$i}@alumno.local";
                $i++;
            }

            $passwordPlain = $alumno->dni ?? Str::random(10);

            $user = User::create([
                'name' => trim($alumno->nombres . ' ' . $alumno->apellido_paterno . ' ' . $alumno->apellido_materno),
                'email' => $email,
                'password' => Hash::make($passwordPlain),
                'role' => 'student',
                'alumno_id' => $alumno->id,
            ]);

            $created['alumnos'][] = [
                'alumno_id' => $alumno->id,
                'name' => $user->name,
                'email' => $user->email,
                'password' => $passwordPlain,
            ];
        }

        // Docentes sin usuario: comprobar que no exista usuario con el mismo email
        $docentes = Docente::whereNotNull('email')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('usersE')
                    ->whereColumn('usersE.email', 'docentes.email');
            })->get();

        foreach ($docentes as $docente) {
            // si por alguna razón no tiene email saltar
            if (empty($docente->email)) continue;

            // preparar contraseña
            $passwordPlain = $docente->dni ?? Str::random(10);

            $user = User::create([
                'name' => trim($docente->nombres . ' ' . $docente->apellido_paterno . ' ' . $docente->apellido_materno),
                'email' => $docente->email,
                'password' => Hash::make($passwordPlain),
                'role' => 'teacher',
            ]);

            $created['docentes'][] = [
                'docente_id' => $docente->id,
                'name' => $user->name,
                'email' => $user->email,
                'password' => $passwordPlain,
            ];
        }

        // Responder con un resumen (no almacenar contraseñas en logs).
        $totalAlumnos = count($created['alumnos']);
        $totalDocentes = count($created['docentes']);
        $total = $totalAlumnos + $totalDocentes;

        if ($total === 0) {
            // No se creó nada: informar al admin y no incluir detalles vacíos
            return redirect()->route('admin.users.index')
                ->with('info', 'No se encontraron alumnos ni docentes sin usuario. Ningún usuario fue creado.');
        }

        $message = "Se han creado {$total} usuario(s) (Alumnos: {$totalAlumnos}, Docentes: {$totalDocentes}).";

        return redirect()->route('admin.users.index')
            ->with('success', $message)
            ->with('created_details', $created);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario eliminado exitosamente');
    }
}
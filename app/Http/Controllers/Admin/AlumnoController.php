<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Models\Grado;
use App\Models\Seccion;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumno::with(['grado', 'seccion']);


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
        if ($request->filled('nivel')) {
            $query->where('nivel', $request->nivel);
        }
        if ($request->filled('grado_id')) {
            $query->where('grado_id', $request->grado_id);
        }
        if ($request->filled('seccion_id')) {
            $query->where('seccion_id', $request->seccion_id);
        }
        

        $alumnos = $query->get();
        $grados = \App\Models\Grado::all();
        $seccions = \App\Models\Seccion::all();
        return view('admin.alumno.index', compact('alumnos', 'grados', 'seccions'));
    }

    public function create()
    {
        $grados = Grado::all();
        $seccions = Seccion::all();
        return view('admin.alumno.create', compact('grados', 'seccions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'dni' => 'required|digits:8|unique:alumnos,dni',
            'grado_id' => 'required|exists:grados,id',
            'seccion_id' => 'required|exists:seccions,id',
            'nivel' => 'nullable|string|max:255',
        ]);
        $alumno = Alumno::create($request->all());

        // Generar name base: inicial del nombre + apellido_paterno (sin espacios, minúsculas)
        $nombre = trim($request->nombres);
        $apellidoP = trim($request->apellido_paterno);
        $apellidoM = trim($request->apellido_materno);
        $inicial = mb_substr($nombre, 0, 1, 'UTF-8');
        $nameBase = strtolower($inicial . preg_replace('/\s+/', '', $apellidoP));
        $name = $nameBase;
        $email = $name . '@gmail.com';

        // Verificar unicidad de name/email
        $count = 0;
        while (User::where('name', $name)->orWhere('email', $email)->exists()) {
            // Si ya existe, agregar inicial del apellido materno si no se ha agregado
            if ($count === 0 && !empty($apellidoM)) {
                $name = $nameBase . strtolower(mb_substr($apellidoM, 0, 1, 'UTF-8'));
            } else {
                $name = $nameBase . strtolower(mb_substr($apellidoM, 0, 1, 'UTF-8')) . ($count);
            }
            $email = $name . '@gmail.com';
            $count++;
        }

        // Crear usuario relacionado
        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('123456789'),
            'role' => 'student',
            'alumno_id' => $alumno->id,
        ]);

        return redirect()->route('admin.alumnos.index')->with('success', 'Alumno y usuario creados correctamente.');
    }

    public function edit(Alumno $alumno)
    {
        $grados = Grado::all();
        $seccions = Seccion::all();
        return view('admin.alumno.edit', compact('alumno', 'grados', 'seccions'));
    }

    public function update(Request $request, Alumno $alumno)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'dni' => 'required|digits:8|unique:alumnos,dni,' . $alumno->id,
            'grado_id' => 'required|exists:grados,id',
            'seccion_id' => 'required|exists:seccions,id',
            'nivel' => 'nullable|string|max:255',
        ]);
        $alumno->update($request->all());
        return redirect()->route('admin.alumnos.index')->with('success', 'Alumno actualizado correctamente.');
    }


    

    /**
     * Importa alumnos desde un archivo CSV.
     * Formato CSV esperado (encabezados): nombres,apellido_paterno,apellido_materno,dni,grado_id,seccion_id,nivel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return redirect()->route('admin.alumnos.index')->with('success', 'No se pudo abrir el archivo.');
        }

        // Leer la primera línea cruda para detectar delimitador (comma, semicolon, tab)
        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return redirect()->route('admin.alumnos.index')->with('success', 'Archivo CSV vacío o con formato inválido.');
        }

        $counts = [
            ',' => substr_count($firstLine, ','),
            ';' => substr_count($firstLine, ';'),
            "\t" => substr_count($firstLine, "\t"),
            '|' => substr_count($firstLine, '|'),
        ];
        // Elegir el delimitador con más ocurrencias (por defecto coma)
        $delimiter = array_keys($counts, max($counts))[0] ?? ',';

        // Reiniciar puntero y leer encabezado con el delimitador detectado
        rewind($handle);
        $header = fgetcsv($handle, 0, $delimiter);
        if (!$header) {
            fclose($handle);
            return redirect()->route('admin.alumnos.index')->with('success', 'Archivo CSV vacío o con formato inválido.');
        }

        // Helper: convertir una cadena a UTF-8 si viene en otra codificación (Windows-1252/ISO-8859-1)
        $toUtf8 = function($value) {
            if ($value === null) return null;
            $value = trim((string)$value);
            // Quitar BOM si lo tiene
            $value = preg_replace('/^\xEF\xBB\xBF/', '', $value);
            $enc = mb_detect_encoding($value, ['UTF-8','ISO-8859-1','WINDOWS-1252','ASCII'], true);
            if ($enc && $enc !== 'UTF-8') {
                $value = mb_convert_encoding($value, 'UTF-8', $enc);
            } elseif (!$enc) {
                // Si no detecta, asumir WINDOWS-1252 (común en Windows)
                $value = mb_convert_encoding($value, 'UTF-8', 'WINDOWS-1252');
            }
            return $value;
        };

        // Normalizar encabezados: quitar BOM, espacios, caracteres extra y mapear sinónimos
        $columns = array_map(function($h) use ($toUtf8) {
            // Convertir encabezado a UTF-8
            $h = $toUtf8($h);
            $norm = Str::of($h)->lower()->trim()->replace(' ', '_')->replace('-', '_')->__toString();
            // Eliminar caracteres no alfanuméricos salvo guión bajo
            $norm = preg_replace('/[^a-z0-9_]/', '', $norm);
            return $norm;
        }, $header);

        // Mapear variantes de nombres de columnas a los esperados
        $map = [
            'grado' => 'grado_id',
            'seccion' => 'seccion_id',
            'gradoid' => 'grado_id',
            'seccionid' => 'seccion_id',
            'apellido paterno' => 'apellido_paterno',
        ];
        // Aplicar mapeo
        $columns = array_map(function($c) use ($map) {
            return $map[$c] ?? $c;
        }, $columns);

        $expected = ['nombres','apellido_paterno','apellido_materno','dni','grado_id','seccion_id','nivel'];

        // Permitimos que vengan columnas en cualquier orden, siempre que estén las mínimas
        $missing = array_diff(['nombres','apellido_paterno','apellido_materno','dni','grado_id','seccion_id'], $columns);
        if (count($missing) > 0) {
            fclose($handle);
            return redirect()->route('admin.alumnos.index')->with('success', 'Faltan columnas obligatorias en el CSV: ' . implode(',', $missing));
        }

        $created = 0;
        $skipped = 0;
        $errors = [];

    while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count(array_filter($row, fn($c) => trim((string)$c) !== '')) === 0) {
                continue; // fila vacía
            }

            $data = [];
            foreach ($columns as $i => $col) {
                $raw = isset($row[$i]) ? $row[$i] : null;
                $data[$col] = $raw !== null ? $toUtf8($raw) : null;
            }

            // Validaciones básicas
            if (empty($data['dni']) || empty($data['nombres']) || empty($data['apellido_paterno']) || empty($data['apellido_materno'])) {
                $skipped++;
                $errors[] = 'Fila con DNI ' . ($data['dni'] ?? 'N/D') . ' omitida: faltan campos requeridos.';
                continue;
            }

            // DNI único
            if (Alumno::where('dni', $data['dni'])->exists()) {
                $skipped++;
                $errors[] = 'DNI ya existe: ' . $data['dni'];
                continue;
            }

            // Verificar grado y seccion: aceptamos tanto IDs numéricos como nombres.
            $gradoVal = $data['grado_id'] ?? $data['grado'] ?? null;
            $seccionVal = $data['seccion_id'] ?? $data['seccion'] ?? null;

            $gradoId = null;
            $seccionId = null;

            // Resolver grado
            if (is_numeric($gradoVal)) {
                $grado = Grado::find((int)$gradoVal);
                if ($grado) $gradoId = $grado->id;
            } elseif (!empty($gradoVal)) {
                // Buscar por nombre (case-insensitive)
                $grado = Grado::whereRaw('LOWER(nombre) = ?', [mb_strtolower(trim($gradoVal))])->first();
                if (!$grado) {
                    // Intentar búsqueda parcial
                    $grado = Grado::where('nombre', 'like', '%' . trim($gradoVal) . '%')->first();
                }
                if ($grado) $gradoId = $grado->id;
            }

            // Resolver seccion
            if (is_numeric($seccionVal)) {
                $seccion = Seccion::find((int)$seccionVal);
                if ($seccion) $seccionId = $seccion->id;
            } elseif (!empty($seccionVal)) {
                $query = Seccion::whereRaw('LOWER(nombre) = ?', [mb_strtolower(trim($seccionVal))]);
                // Si ya resolvimos grado, filtramos por grado
                if ($gradoId) {
                    $query->where('grado_id', $gradoId);
                }
                $seccion = $query->first();
                if (!$seccion) {
                    // Intentar búsqueda parcial
                    $query2 = Seccion::where('nombre', 'like', '%' . trim($seccionVal) . '%');
                    if ($gradoId) $query2->where('grado_id', $gradoId);
                    $seccion = $query2->first();
                }
                if ($seccion) $seccionId = $seccion->id;
            }

            if (!$gradoId || !$seccionId) {
                $skipped++;
                $errors[] = 'No se pudo resolver Grado o Sección para DNI: ' . $data['dni'] . ' (grado: ' . ($gradoVal ?? 'N/D') . ', seccion: ' . ($seccionVal ?? 'N/D') . ')';
                continue;
            }

            try {
                DB::beginTransaction();
                $alumno = Alumno::create([
                    'nombres' => Str::upper($data['nombres']),
                    'apellido_paterno' => Str::upper($data['apellido_paterno']),
                    'apellido_materno' => Str::upper($data['apellido_materno']),
                    'dni' => $data['dni'],
                    'grado_id' => (int)$gradoId,
                    'seccion_id' => (int)$seccionId,
                    'nivel' => $data['nivel'] ?? null,
                ]);

                // Crear usuario asociado (mismo comportamiento que en store)
                $nombre = trim($data['nombres']);
                $apellidoP = trim($data['apellido_paterno']);
                $apellidoM = trim($data['apellido_materno']);
                $inicial = mb_substr($nombre, 0, 1, 'UTF-8');
                $nameBase = strtolower($inicial . preg_replace('/\s+/', '', $apellidoP));
                $name = $nameBase;
                $email = $name . '@gmail.com';

                $count = 0;
                while (User::where('name', $name)->orWhere('email', $email)->exists()) {
                    if ($count === 0 && !empty($apellidoM)) {
                        $name = $nameBase . strtolower(mb_substr($apellidoM, 0, 1, 'UTF-8'));
                    } else {
                        $name = $nameBase . strtolower(mb_substr($apellidoM, 0, 1, 'UTF-8')) . ($count);
                    }
                    $email = $name . '@gmail.com';
                    $count++;
                }

                User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make('123456789'),
                    'role' => 'student',
                    'alumno_id' => $alumno->id,
                ]);

                DB::commit();
                $created++;
            } catch (\Exception $e) {
                DB::rollBack();
                $skipped++;
                $errors[] = 'Error al procesar DNI ' . $data['dni'] . ': ' . $e->getMessage();
                continue;
            }
        }

        fclose($handle);

        $message = "Importación finalizada. Creados: $created. Omitidos: $skipped.";
        if (!empty($errors)) {
            // Guardamos los errores en la sesión para mostrarlos en la vista
            return redirect()->route('admin.alumnos.index')->with('success', $message)->with('import_errors', $errors);
        }

        return redirect()->route('admin.alumnos.index')->with('success', $message);
    }

    /**
     * Elimina un alumno y su usuario asociado (si existe).
     */
    public function destroy(Alumno $alumno)
    {
        try {
            DB::beginTransaction();

            // Eliminar usuario asociado si existe
            User::where('alumno_id', $alumno->id)->delete();

            $alumno->delete();

            DB::commit();
            return redirect()->route('admin.alumnos.index')->with('success', 'Alumno eliminado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.alumnos.index')->with('error', 'Error al eliminar alumno: ' . $e->getMessage());
        }
    }

}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Docente\MateriaController;
use App\Http\Controllers\Docente\ModuloController;
use App\Http\Controllers\Docente\ContenidoController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\MatematicasController;
use App\Http\Controllers\Student\CienciasController;
use App\Http\Controllers\Student\VideosController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\ProfileController as GenericProfileController;
use App\Http\Controllers\Student\ExamenController;

// Rutas de autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // Panel de administración
    Route::get('/admin/dashboard', function () {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Acceso no autorizado');
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    // Panel de estudiante
    Route::get('/student/dashboard', [DashboardController::class, 'index'])->name('student.dashboard');
    
    // Rutas para gestión de usuarios y recursos solo admin
    Route::prefix('admin')->group(function() {
    // Gestión de grados, secciones y alumnos
    Route::resource('grados', App\Http\Controllers\Admin\GradoController::class, ['as' => 'admin']);
    Route::resource('seccions', App\Http\Controllers\Admin\SeccionController::class, ['as' => 'admin']);
    Route::resource('alumnos', App\Http\Controllers\Admin\AlumnoController::class, ['as' => 'admin']);
    // Importar alumnos desde CSV
    Route::post('alumnos/import', [App\Http\Controllers\Admin\AlumnoController::class, 'import'])->name('admin.alumnos.import');
    
    // Reportes y Estadística (dashboard para admin)
    Route::get('/reportes/dashboard', [\App\Http\Controllers\Admin\ReporteController::class, 'dashboard'])->name('admin.reportes.dashboard');
    // Videos (CRUD para admin)
    Route::get('/videos', [\App\Http\Controllers\Docente\VideoController::class, 'index'])->name('admin.videos.index');
    Route::get('/videos/create', [\App\Http\Controllers\Docente\VideoController::class, 'create'])->name('admin.videos.create');
    Route::post('/videos', [\App\Http\Controllers\Docente\VideoController::class, 'store'])->name('admin.videos.store');
    Route::get('/videos/{video}/edit', [\App\Http\Controllers\Docente\VideoController::class, 'edit'])->name('admin.videos.edit');
    Route::put('/videos/{video}', [\App\Http\Controllers\Docente\VideoController::class, 'update'])->name('admin.videos.update');
    Route::delete('/videos/{video}', [\App\Http\Controllers\Docente\VideoController::class, 'destroy'])->name('admin.videos.destroy');
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::post('/users/create-missing', [UserController::class, 'createMissing'])->name('admin.users.createMissing');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    // Materias
    Route::get('/materias', [MateriaController::class, 'index'])->name('admin.materias.index');
    Route::get('/materias/create', [MateriaController::class, 'create'])->name('admin.materias.create');
    Route::post('/materias', [MateriaController::class, 'store'])->name('admin.materias.store');
    Route::get('/materias/{materia}/edit', [MateriaController::class, 'edit'])->name('admin.materias.edit');
    Route::put('/materias/{materia}', [MateriaController::class, 'update'])->name('admin.materias.update');
    Route::delete('/materias/{materia}', [MateriaController::class, 'destroy'])->name('admin.materias.destroy');
    // Módulos
    Route::get('/modulos', [ModuloController::class, 'index'])->name('admin.modulos.index');
    Route::get('/modulos/create', [ModuloController::class, 'create'])->name('admin.modulos.create');
    Route::post('/modulos', [ModuloController::class, 'store'])->name('admin.modulos.store');
    Route::get('/modulos/{modulo}/edit', [ModuloController::class, 'edit'])->name('admin.modulos.edit');
    Route::put('/modulos/{modulo}', [ModuloController::class, 'update'])->name('admin.modulos.update');
    Route::delete('/modulos/{modulo}', [ModuloController::class, 'destroy'])->name('admin.modulos.destroy');
    // Contenidos (CRUD para admin)
    Route::get('/contenidos', [ContenidoController::class, 'index'])->name('admin.contenidos.index');
    Route::get('/contenidos/create', [ContenidoController::class, 'create'])->name('admin.contenidos.create');
    Route::post('/contenidos', [ContenidoController::class, 'store'])->name('admin.contenidos.store');
    Route::get('/contenidos/{contenido}/edit', [ContenidoController::class, 'edit'])->name('admin.contenidos.edit');
    Route::put('/contenidos/{contenido}', [ContenidoController::class, 'update'])->name('admin.contenidos.update');
    Route::patch('/contenidos/{contenido}/estado', [ContenidoController::class, 'updateEstado'])->name('admin.contenidos.updateEstado');
    Route::delete('/contenidos/{contenido}', [ContenidoController::class, 'destroy'])->name('admin.contenidos.destroy');
    // Docentes
    Route::resource('docentes', App\Http\Controllers\Admin\DocenteController::class, ['as' => 'admin']);
    
        // Perfil del usuario (admin)
        Route::get('/profile', [GenericProfileController::class, 'edit'])->name('admin.profile.edit');
        Route::put('/profile', [GenericProfileController::class, 'update'])->name('admin.profile.update');
    });

    // Panel y gestión para docente
    Route::prefix('docente')->group(function() {
        Route::get('/dashboard', function () {
            if (!in_array(auth()->user()->role, ['docente', 'teacher'])) {
                abort(403, 'Acceso no autorizado');
            }
            return view('docente.dashboard');
        })->name('docente.dashboard');
    // Materias
    Route::get('/materias', [MateriaController::class, 'index'])->name('docente.materias.index');
    Route::get('/materias/create', [MateriaController::class, 'create'])->name('docente.materias.create');
    Route::post('/materias', [MateriaController::class, 'store'])->name('docente.materias.store');
    Route::get('/materias/{materia}/edit', [MateriaController::class, 'edit'])->name('docente.materias.edit');
    Route::put('/materias/{materia}', [MateriaController::class, 'update'])->name('docente.materias.update');
    Route::delete('/materias/{materia}', [MateriaController::class, 'destroy'])->name('docente.materias.destroy');
    // Endpoint AJAX: obtener secciones de un grado para el docente autenticado
    Route::get('/grados/{grado}/secciones', [MateriaController::class, 'seccionesPorGrado'])->name('docente.grados.secciones');
    // Módulos
    Route::get('/modulos', [ModuloController::class, 'index'])->name('docente.modulos.index');
    Route::get('/modulos/create', [ModuloController::class, 'create'])->name('docente.modulos.create');
    Route::post('/modulos', [ModuloController::class, 'store'])->name('docente.modulos.store');
    Route::get('/modulos/{modulo}/edit', [ModuloController::class, 'edit'])->name('docente.modulos.edit');
    Route::put('/modulos/{modulo}', [ModuloController::class, 'update'])->name('docente.modulos.update');
    Route::delete('/modulos/{modulo}', [ModuloController::class, 'destroy'])->name('docente.modulos.destroy');
    // Contenidos
    Route::get('/contenidos', [ContenidoController::class, 'index'])->name('docente.contenidos.index');
    Route::get('/contenidos/create', [ContenidoController::class, 'create'])->name('docente.contenidos.create');
    Route::post('/contenidos', [ContenidoController::class, 'store'])->name('docente.contenidos.store');
    Route::post('/contenidos/upload-image', [ContenidoController::class, 'uploadImage'])->name('docente.contenidos.upload_image');
    Route::get('/contenidos/{contenido}/edit', [ContenidoController::class, 'edit'])->name('docente.contenidos.edit');
    Route::put('/contenidos/{contenido}', [ContenidoController::class, 'update'])->name('docente.contenidos.update');
    Route::patch('/contenidos/{contenido}/estado', [ContenidoController::class, 'updateEstado'])->name('docente.contenidos.updateEstado');
    Route::delete('/contenidos/{contenido}', [ContenidoController::class, 'destroy'])->name('docente.contenidos.destroy');
    // Base de datos (recurso compartido de contenidos)
    Route::get('/base-datos', [ContenidoController::class, 'baseDatos'])->name('docente.base_datos.index');
    Route::get('/base-datos/{contenido}', [ContenidoController::class, 'show'])->name('docente.base_datos.show');
    Route::post('/base-datos/asignar', [ContenidoController::class, 'asignar'])->name('docente.base_datos.asignar');
    Route::post('/base-datos/usar', [ContenidoController::class, 'usar'])->name('docente.base_datos.usar');
    // Videos
    Route::get('/videos', [\App\Http\Controllers\Docente\VideoController::class, 'index'])->name('docente.videos.index');
    Route::get('/videos/create', [\App\Http\Controllers\Docente\VideoController::class, 'create'])->name('docente.videos.create');
    Route::post('/videos', [\App\Http\Controllers\Docente\VideoController::class, 'store'])->name('docente.videos.store');
    Route::get('/videos/{video}/edit', [\App\Http\Controllers\Docente\VideoController::class, 'edit'])->name('docente.videos.edit');
    Route::put('/videos/{video}', [\App\Http\Controllers\Docente\VideoController::class, 'update'])->name('docente.videos.update');
    Route::delete('/videos/{video}', [\App\Http\Controllers\Docente\VideoController::class, 'destroy'])->name('docente.videos.destroy');
    // Reportes y Estadística (Docente - vista separada)
    Route::get('/reportes/dashboard', [\App\Http\Controllers\Docente\ReporteController::class, 'dashboard'])->name('docente.reportes.dashboard');
        // Ver resultado individual (abrir en nueva pestaña) - mantiene compatibilidad
        Route::get('/reportes/resultado/{id}', [\App\Http\Controllers\Docente\ReporteController::class, 'showResultado'])->name('docente.reportes.resultado.show');
        // Descargar resultado individual (recibe filtro)
        Route::post('/reportes/resultado/{id}/download', [\App\Http\Controllers\Docente\ReporteController::class, 'downloadResultado'])->name('docente.reportes.resultado.download');
        // Ver examenes (lista de notas por examen)
        Route::get('/reportes/examen/{contenido}', [\App\Http\Controllers\Docente\ReporteController::class, 'showExam'])->name('docente.reportes.examen.show');
        // Descargar CSV del examen (todos los estudiantes / aplica filtro)
        Route::post('/reportes/examen/{contenido}/download', [\App\Http\Controllers\Docente\ReporteController::class, 'downloadExam'])->name('docente.reportes.examen.download');
        // Perfil del usuario (docente)
        Route::get('/profile', [GenericProfileController::class, 'edit'])->name('docente.profile.edit');
        Route::put('/profile', [GenericProfileController::class, 'update'])->name('docente.profile.update');
    });
    
    // Rutas para estudiantes
    Route::prefix('student')->group(function() {
        // Reintentar examen
        Route::get('/examen/reintentar/{id}', [ExamenController::class, 'reintentar'])->name('student.examen.reintentar');
        // Exámenes
        Route::get('/examen/{contenido}', [ExamenController::class, 'show'])->name('student.examen.show');
        Route::post('/examen/{contenido}', [ExamenController::class, 'submit'])->name('student.examen.submit');
        // Nueva ruta para cargar preguntas por AJAX en el mismo segmento
        Route::get('/examen/{contenido}/preguntas', [ExamenController::class, 'getPreguntas'])->name('student.examen.preguntas');

        // Matemáticas
        Route::get('/matematicas', [MatematicasController::class, 'index'])->name('student.matematicas');
        Route::get('/matematicas/material/{id}', [MatematicasController::class, 'material'])->name('student.matematicas.material');
        // Comunicación (antes 'Ciencias')
        Route::get('/comunicacion', [CienciasController::class, 'index'])->name('student.comunicacion');
        Route::get('/comunicacion/material/{id}', [CienciasController::class, 'material'])->name('student.comunicacion.material');
    // Videos
    Route::get('/videos', [VideosController::class, 'index'])->name('student.videos');
        // 'Nosotros' eliminado (ruta removida)
        // Perfil
        Route::get('/profile', [ProfileController::class, 'edit'])->name('student.profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('student.profile.update');
    });
});

// Redirección raíz
Route::redirect('/', '/login');

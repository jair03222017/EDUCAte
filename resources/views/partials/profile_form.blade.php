@csrf
@method(isset($method) ? $method : 'PUT')

@if(session('success'))
    <div class="alert alert-success text-center">
        {{ session('success') }}
    </div>
@endif

<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3 text-center">
        @php
            $profileImage = Auth::user()->profile_image;
        @endphp
        <img src="{{ $profileImage && $profileImage != 'default-profile.png' 
            ? asset(ltrim($profileImage, '/')) 
            : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
             class="rounded-circle shadow" width="150" height="150" alt="Avatar">

        <div class="mt-2">
            <label for="avatar" class="form-label">Cambiar foto de perfil</label>
            <input type="file" name="avatar" id="avatar" class="form-control">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nueva contraseña <small class="text-muted">(opcional)</small></label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Confirmar nueva contraseña</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-primary px-4">Guardar cambios</button>
    </div>
</form>

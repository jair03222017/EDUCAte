@extends('layouts.docente')

@section('title', 'Perfil - Docente')

@section('content')
    <div class="container py-4 mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-0 text-center">
                        <h3 class="mb-1">Mi Perfil</h3>
                    </div>
                    <div class="card-body">
                        @include('partials.profile_form', ['action' => route('docente.profile.update')])
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

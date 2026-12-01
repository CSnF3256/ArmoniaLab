@extends('layouts.app')

@section('title', 'Editar Ejercicio | Admin ArmoníaLab')

@section('content')
<div class="form-container">
    <div class="breadcrumb mb-3"><a href="{{ route('admin.ejercicios.index') }}">← Volver a Ejercicios</a></div>
    <div class="card form-card">
        <div class="form-header mb-4">
            <span class="eyebrow">CRUD Administrativo — Actualizar</span>
            <h1>Editar Ejercicio Interactivo</h1>
            <p class="subtitle">La relación Curso → Lección sigue siendo un dropdown dependiente y el servidor comprueba que las selecciones sean consistentes.</p>
        </div>
        <form method="POST" action="{{ route('admin.ejercicios.update', $ejercicio) }}">
            @csrf
            @method('PUT')
            @include('admin.ejercicios._form', ['ejercicio' => $ejercicio, 'submitLabel' => '💾 Actualizar Ejercicio'])
        </form>
    </div>
</div>
@endsection

@include('admin.ejercicios._form-script', ['leccionSeleccionada' => old('leccion_id', $ejercicio->leccion_id)])

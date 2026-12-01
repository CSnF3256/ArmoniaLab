@extends('layouts.app')

@section('title', 'Crear Ejercicio con Dropdowns en Cascada | Admin ArmoníaLab')

@section('content')
<div class="form-container">
    <div class="breadcrumb mb-3"><a href="{{ route('admin.ejercicios.index') }}">← Volver a Ejercicios</a></div>
    <div class="card form-card">
        <div class="form-header mb-4">
            <span class="eyebrow">Relación en Cascada: Curso → Lección</span>
            <h1>Crear Nuevo Ejercicio Interactivo</h1>
            <p class="subtitle">Al elegir un <strong>Curso</strong>, el dropdown de <strong>Lecciones</strong> se actualiza dinámicamente sin ingresar manualmente la clave foránea.</p>
        </div>
        <form method="POST" action="{{ route('admin.ejercicios.store') }}">
            @csrf
            @include('admin.ejercicios._form', ['ejercicio' => null, 'submitLabel' => '💾 Guardar Ejercicio con Cascada'])
        </form>
    </div>
</div>
@endsection

@include('admin.ejercicios._form-script', ['leccionSeleccionada' => old('leccion_id')])

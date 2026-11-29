@extends('layouts.app')

@section('content')
<div class="contact">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="titlepage text_align_center">
                    <!-- Muestra el nombre del proyecto. Si tu campo se llama distinto a 'nombre', cambialo acá -->
                    <h2>{{ $proyecto->nombre ?? 'Proyecto' }}</h2>
                    <h3><br><strong>Utilizar solo cuando una fuente de validación corresponde para varias actividades</strong></h3><br>
                    
                    <a href="{{ route('simep.main', ['id' => $proyecto->id]) }}" class="btn btn-primary" style="color: white;">
                        Volver al proyecto
                    </a>
                    
                    <a href="{{ route('avances.create', ['id' => $proyecto->id]) }}" class="btn btn-primary" style="color: white;">
                        Cargar una actividad individual
                    </a>
                </div>
            </div>
            
            <div class="col-md-10 offset-md-1 mt-4">
                <form id="request" class="main_form" action="{{ route('avances.guardarMultiple', $proyecto->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-12">
                            
                            <!-- CHECKBOXES DE ACTIVIDADES -->
                            <div class="mb-4">
                                <label class="label" style="font-weight: bold; font-size: 1.1em;">Seleccione las actividades a informar (*)</label>
                                
                                <div class="mb-2 mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnSeleccionarTodo">
                                        Seleccionar / Deseleccionar Todas
                                    </button>
                                </div>

                                <!-- Contenedor con scroll por si hay muchas actividades -->
                                <div style="max-height: 300px; overflow-y: auto; border: 1px solid #ddd; padding: 15px; border-radius: 5px; background-color: #f9f9f9;">
                                    @foreach($actividades as $actividad)
                                        <div class="form-check mb-2" style="display: flex; align-items: center;">
                                            <!-- El name con corchetes "actividades[]" permite enviar un array -->
                                            <input class="form-check-input" type="checkbox" name="actividades[]" value="{{ $actividad->id }}" id="actividad_{{ $actividad->id }}" style="margin-right: 10px; cursor: pointer;">
                                            <label class="form-check-label" style="font-size: 16px; cursor: pointer; margin-bottom: 0;" for="actividad_{{ $actividad->id }}">
                                                {{ $actividad->nombre }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- ESTADO -->
                            <div class="mb-3">
                                <label class="label">Estado de las Actividades (*)</label>
                                <select class='form-control' name="estado" id="estado" required>
                                    <option value="En ejecución">En ejecución</option>
                                    <option value="Finalizada">Finalizada</option>
                                    <option value="Continua">Continua</option>
                                    <option value="No realizada">No realizada</option>
                                </select>
                            </div>

                            <!-- OBSERVACIONES -->
                            <div class="mb-3">
                                <label class="label">Observaciones (opcional)</label>
                                <textarea class="form-control" placeholder="Puede agregar más información sobre el estado de la Actividad" name="obs" id="obs" rows="3"></textarea>
                            </div>

                            <!-- ARCHIVO -->
                            <div class="mb-3">
                                <label class="label">Fuente de verificación (Archivo jpg, pdf, zip o rar) (*)</label>
                                <input type='file' class='form-control' id='fuenteV' name='fuenteV' required>
                            </div>
                            
                        </div>

                        <div class="col-md-12 mt-3">
                            <label class="text-danger">(*) Datos requeridos</label>
                        </div>
                        
                        <div class="col-md-12 mt-3">
                            <button type="submit" class="send_btn">Informar</button><br><br>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT PARA SELECCIONAR TODOS -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('btnSeleccionarTodo').addEventListener('click', function() {
            let checkboxes = document.querySelectorAll('input[name="actividades[]"]');
            // Verificamos si todos están seleccionados ya
            let allChecked = Array.from(checkboxes).every(c => c.checked);
            
            // Si todos estaban seleccionados, los desmarcamos. Si no, los marcamos todos.
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = !allChecked;
            });
        });
    });
</script>
@endsection
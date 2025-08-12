@extends('include.template')
@php
    $rol = Auth::user()->rol ?? null;
@endphp
@section('content')
    <div class="container py-4">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-4 fw-bold">Permisos para los usuarios</h5>
                <form id="formPermisos">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label for="rolSelect" class="form-label">Rol</label>
                            <select id="rolSelect" class="form-select" name="rol" required>
                                <option value="">Selecciona un Rol</option>
                                <option value="administrador">Administrador</option>
                                <option value="asistente">Asistente</option>
                                <option value="invitado">Invitado</option>
                            </select>
                        </div>

                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-start">Módulo</th>
                                    <th>Mostrar</th>
                                    <th>Eliminar</th>
                                    <th>Editar</th>
                                    <th>Registrar</th>
                                    <th>Reporte</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $modulos = [
                                        'Usuarios',
                                        'Clientes',
                                        'Proveedor',
                                        'Productos',
                                        'Control de Insumos',
                                        'Stock',
                                        'Egresos Productos',
                                        'Egresos Otros',
                                        'Ingresos',
                                        'Control Diario',
                                        'Control General',
                                        'Historial',
                                        'Perfil',
                                        'Permisos',
                                       
                                    ];
                                    $acciones = ['mostrar', 'eliminar', 'editar', 'registrar', 'reporte'];
                                @endphp
                                @foreach ($modulos as $modulo)
                                    <tr>
                                        <td class="text-start">{{ $modulo }}</td>
                                        @foreach ($acciones as $accion)
                                            <td>
                                                <div class="form-check form-switch d-flex justify-content-center">
                                                    <input class="form-check-input" type="checkbox"
                                                        data-modulo="{{ $modulo }}" data-accion="{{ $accion }}">
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($rol && tienePermiso($rol, 'Permisos', 'registrar') && tienePermiso($rol, 'Permisos', 'editar'))
                        <div class="mt-3">
                            <button class="btn btn-primary" id="guardarPermisos" type="button">Guardar Cambios</button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $('#guardarPermisos').click(function(e) {
            e.preventDefault();

            let rol = $('#rolSelect').val();
            if (!rol) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atención',
                    text: 'Selecciona un rol antes de continuar.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            // Validar que al menos un permiso esté seleccionado
            let algunPermiso = false;
            $('.form-check-input').each(function() {
                if ($(this).is(':checked')) {
                    algunPermiso = true;
                    return false; // salir del each
                }
            });
            if (!algunPermiso) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atención',
                    text: 'Selecciona al menos un permiso para continuar.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            let permisos = {};

            // Recorre todos los checkboxes y arma el objeto permisos
            $('.form-check-input').each(function() {
                let modulo = $(this).data('modulo');
                let accion = $(this).data('accion');
                if (!permisos[modulo]) permisos[modulo] = {};
                permisos[modulo][accion] = $(this).is(':checked') ? 1 : 0;
            });

            $.ajax({
                url: '{{ route('Permissions.store') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    rol: rol,
                    permisos: permisos
                },
                success: function(response) {
                    Swal.fire({
                        icon: response.success ? 'success' : 'info',
                        title: response.success ? '¡Guardado!' : 'Atención',
                        html: response.message || 'Permisos actualizados correctamente.',
                        showConfirmButton: true,
                        timer: 3500,
                        timerProgressBar: true,
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    });
                },
                error: function(xhr) {
                    let msg = 'Ocurrió un error al guardar.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        html: msg,
                        showConfirmButton: true,
                        timer: 4000,
                        timerProgressBar: true,
                        showClass: {
                            popup: 'animate__animated animate__shakeX'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    });
                }
            });
        });
    </script>

    <script>
        $('#rolSelect').change(function() {
            let rol = $(this).val();
            // Desmarcar todos los checks antes de cargar los permisos
            $('.form-check-input').prop('checked', false);

            if (!rol) return;

            $.ajax({
                url: '{{ route('Permissions.getByRole') }}', // Debes crear esta ruta en tu backend
                method: 'GET',
                data: {
                    rol: rol
                },
                success: function(response) {
                    // response.permisos debe ser un objeto: { modulo: {accion: 1/0, ...}, ... }
                    if (response.permisos) {
                        $.each(response.permisos, function(modulo, acciones) {
                            $.each(acciones, function(accion, valor) {
                                $('.form-check-input[data-modulo="' + modulo +
                                    '"][data-accion="' + accion + '"]').prop(
                                    'checked', valor == 1);
                            });
                        });
                    }
                }
            });
        });
    </script>
@endsection

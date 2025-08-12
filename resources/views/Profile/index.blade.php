@extends('include.template')
@php
    $rol = Auth::user()->rol ?? null;
@endphp
@section('content')
    <div class="container-fluid py-4">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Editar Perfil
            </h3>
            <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">
                        <span></span>Edita <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    <form method="POST" enctype="multipart/form-data" id="editUserForm">
        @csrf
        @method('PATCH')
        <div class="row g-4">
            <!-- Foto de Perfil -->
            <div class="col-12 col-md-4 col-lg-3">
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center d-flex flex-column align-items-center">
                        <div class="mb-3 position-relative" style="width: 120px; height: 120px;">
                            <img id="profileImagePreview" src="{{ asset('images/usuarios/' . $user->photo) }}"
                                alt="Foto de perfil" class="rounded-circle border"
                                style="width: 120px; height: 120px; object-fit: cover;">
                            <button type="button"
                                class="btn btn-light btn-sm rounded-circle position-absolute bottom-0 end-0"
                                style="border: 1px solid #ccc;" title="Cambiar foto"
                                onclick="document.getElementById('profileImageInput').click();">
                                <i class="mdi mdi-camera"></i>
                            </button>
                            <input type="file" name="photo" id="profileImageInput" accept="image/*" class="d-none"
                                onchange="previewProfileImage(event)">
                            <span class="error-message alert-danger mt-2" data-error="photo"></span>
                        </div>
                        <div class="fw-bold mb-1">{{ $user->name ?? 'Usuario' }}</div>
                        <span class="badge bg-secondary mb-2 text-capitalize">{{ $user->rol ?? 'usuario' }}</span>
                        <div class="small text-muted mb-2">Formatos permitidos: JPG, PNG, GIF<br>Tamaño máximo: 5MB</div>
                    </div>
                </div>
                <script>
                    function previewProfileImage(event) {
                        const input = event.target;
                        if (input.files && input.files[0]) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                document.getElementById('profileImagePreview').src = e.target.result;
                            }
                            reader.readAsDataURL(input.files[0]);
                        }
                    }
                </script>
            </div>
            <!-- Información Personal y Seguridad -->
            <div class="col-12 col-md-8 col-lg-9">
                <!-- Información Personal -->
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="mb-3 fw-bold">Información Personal</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nombre Completo</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $user->name ?? '' }}">
                                    <span class="error-message alert-danger mt-2" data-error="name"></span>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ $user->email ?? '' }}">
                                    <span class="error-message alert-danger mt-2" data-error="email"></span>
                                </div>
                                @if ($rol && tienePermiso($rol, 'Perfil', 'mostrar'))
                                    <div class="col-md-6">
                                        <label class="form-label">Rol</label>
                                        <select class="form-select" name="rol">
                                            <option value="administrador"
                                                {{ ($user->rol ?? '') == 'administrador' ? 'selected' : '' }}>Administrador
                                            </option>
                                            <option value="asistente"
                                                {{ ($user->rol ?? '') == 'asistente' ? 'selected' : '' }}>
                                                Asistente</option>
                                            <option value="invitado"
                                                {{ ($user->rol ?? '') == 'invitado' ? 'selected' : '' }}>
                                                Invitado</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" data-error="rol"></span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Configuración de Seguridad -->
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3 fw-bold">Configuración de Seguridad</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nueva Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" name="password" class="form-control"
                                            placeholder="Nueva contraseña">
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePassword('password')">
                                            <i class="mdi mdi-eye-outline"></i>
                                        </button>
                                    </div>
                                    <span class="error-message alert-danger mt-2" data-error="password"></span>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirmar Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="Confirma tu contraseña">
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePassword('password_confirmation')">
                                            <i class="mdi mdi-eye-outline"></i>
                                        </button>
                                    </div>
                                    <span class="error-message alert-danger mt-2"
                                        data-error="password_confirmation"></span>
                                </div>
                            </div>
                            <div class="alert alert-info mt-3 mb-0 small">
                                <i class="mdi mdi-information-outline"></i>
                                <b>Para mayor seguridad de contraseña:</b><br>
                                Mínimo 8 caracteres<br>
                                Al menos una letra mayúscula<br>
                                Al menos un número<br>
                                Al menos un carácter especial
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Botones -->
                <div class="col-12 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-light">Cancelar</button>
                    @if ($rol && tienePermiso($rol, 'Perfil', 'editar'))
                        <button type="submit" class="btn btn-primary" data-id="{{ $user->id }}">
                            <i class="mdi mdi-content-save"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </form>
    <!-- Script para mostrar/ocultar contraseña -->
@endsection

@section('script')
    <script>
        function togglePassword(field) {
            const input = document.getElementsByName(field)[0];
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
    <script>
        $(document).ready(function() {

            // Enviar el formulario de edición
            $('#editUserForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var userId = $(this).find('button[type="submit"]').data('id');

                var password = formData.get('password');
                var passwordConfirmation = formData.get('password_confirmation');

                if (password !== passwordConfirmation) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Las contraseñas no coinciden',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    return;
                }

                Swal.fire({
                    title: 'Guardando...',
                    text: 'Por favor, espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '{{ route('Usuarios.update', '') }}/' +
                    userId, // Asegúrate que esta ruta esté correcta
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Éxito',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $(`[data-error="${key}"]`).html(value[0]);
                        });
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: "Revisa los datos ingresados",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
            });

        });
    </script>
@endsection

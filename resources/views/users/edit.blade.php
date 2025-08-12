<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="usuarioModalLabel-2" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="usuarioModalLabel-2">Editar Usuario</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" enctype="multipart/form-data" id="editUserForm">
                    @csrf
                    @method('PATCH')
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <h4 class="card-title">Editar Usuario</h4>
                        <input type="hidden" id="user_id" name="id">
                        
                        <!-- Campo Nombre -->
                        <div class="form-group pt-2">
                            <label for="editName">Nombre</label>
                            <input type="text" class="form-control" id="editName" name="name" placeholder="Nombre del usuario">
                            <span class="error-message alert-danger mt-2" data-error="name"></span>
                        </div>
                        
                        <!-- Campo Correo -->
                        <div class="form-group">
                            <label for="editEmail">Correo</label>
                            <input type="email" class="form-control" id="editEmail" name="email" placeholder="Correo del usuario">
                            <span class="error-message alert-danger mt-2" data-error="email"></span>
                        </div>
                        
                        <!-- Campo Contraseña -->
                        <div class="form-group">
                            <label for="editPassword">Contraseña</label>
                            <input type="password" class="form-control" id="editPassword" name="password" placeholder="Contraseña del usuario">
                            <span class="error-message alert-danger mt-2" data-error="password"></span>
                        </div>

                        <!-- Campo Rol -->
                        <div class="form-group">
                            <label for="editRol">Rol</label>
                            <select class="form-select form-select-lg" id="editRol" name="rol">
                              <option value="administrador">Administrador</option>
                              <option value="asistente">Asistente</option>
                              <option value="invitado">Invitado</option>
                            </select>
                            <span class="error-message alert-danger mt-2" data-error="rol"></span>
                        </div>

                        <!-- Campo Foto -->
                        <div class="form-group">
                            <label>Foto</label>
                            <input type="file" name="photo" class="file-upload-default" id="editPhoto">
                            <div class="input-group col-xs-12">
                                <input type="text" class="form-control file-upload-info" disabled placeholder="Subir imagen">
                                <span class="input-group-append">
                                    <button class="file-upload-browse btn btn-gradient-primary py-3" type="button">Subir</button>
                                </span>
                            </div>
                            <span class="error-message alert-danger mt-2" data-error="photo"></span>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-info">Actualizar</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Cliente -->
<div class="modal fade" id="modalCreateCustomer" tabindex="-1" role="dialog" aria-labelledby="modalCreateCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCreateCustomerLabel">Clientes</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="createCustomerForm">
                    @csrf
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <h4 class="card-title">Registro de cliente</h4>
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group pt-2">
                                    <label for="dni">DNI o RUC</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="dni" name="dni" placeholder="DNI o RUC">
                                        <button class="btn btn-info" type="button" id="consultDNI">Consultar</button>
                                    </div>
                                    <span class="error-message alert-danger mt-2" data-error="dni"></span>
                                </div>
                                <div class="form-group">
                                    <label for="name">Nombre</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Nombre completo">
                                    <span class="error-message alert-danger mt-2" data-error="name"></span>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Teléfono</label>
                                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Teléfono">
                                    <span class="error-message alert-danger mt-2" data-error="phone"></span>
                                </div>
                                <div class="form-group">
                                    <label for="direccion">Direccion</label>
                                    <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Direccion">
                                    <span class="error-message alert-danger mt-2" data-error="direccion"></span>
                                </div>
                                <div class="form-group">
                                    <label for="estado">Estado</label>
                                    <input type="text" class="form-control" id="estado" name="estado" placeholder="Estado">
                                    <span class="error-message alert-danger mt-2" data-error="estado"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="condicion">Condicion</label>
                                    <input type="text" class="form-control" id="condicion" name="condicion" placeholder="Condicion">
                                    <span class="error-message alert-danger mt-2" data-error="condicion"></span>
                                </div>
                                <div class="form-group">
                                    <label for="departamento">Departamento</label>
                                    <input type="text" class="form-control" id="departamento" name="departamento" placeholder="Departamento">
                                    <span class="error-message alert-danger mt-2" data-error="departamento"></span>
                                </div>
                                <div class="form-group">
                                    <label for="provincia">Provincia</label>
                                    <input type="text" class="form-control" id="provincia" name="provincia" placeholder="Provincia">
                                    <span class="error-message alert-danger mt-2" data-error="provincia"></span>
                                </div>
                                <div class="form-group">
                                    <label for="distrito">Distrito</label>
                                    <input type="text" class="form-control" id="distrito" name="distrito" placeholder="Distrito">
                                    <span class="error-message alert-danger mt-2" data-error="distrito"></span>
                                </div>
                                <div class="form-group">
                                    <label for="tipodocumento">Tipo de Documento</label>
                                    <input type="text" class="form-control" id="tipodocumento" name="tipodocumento" placeholder="" readonly>
                                    <span class="error-message alert-danger mt-2" data-error="tipodocumento"></span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-info">Registrar</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

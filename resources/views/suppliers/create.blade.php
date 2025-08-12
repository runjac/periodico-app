<div class="modal fade" id="exampleModal-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- modal-lg aquí -->
        <div class="modal-content">
            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Proveedores</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="createSupplierForm">
                    @csrf
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <h4 class="card-title">Registro de proveedor</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group pt-2">
                                    <label for="ruc">RUC O DNI</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="ruc" name="ruc" placeholder="RUC O DNI INGRESA">
                                        <button class="btn btn-info" type="button" id="consultRUC">Consultar</button>
                                    </div>
                                    <span class="error-message alert-danger mt-2" data-error="ruc"></span>
                                </div>
                                <div class="form-group">
                                    <label for="razon_social">Razón Social</label>
                                    <input type="text" class="form-control" id="razon_social" name="razon_social" placeholder="Razón Social">
                                    <span class="error-message alert-danger mt-2" data-error="razon_social"></span>
                                </div>
                                <div class="form-group">
                                    <label for="direccion">Dirección</label>
                                    <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Dirección">
                                    <span class="error-message alert-danger mt-2" data-error="direccion"></span>
                                </div>
                                <div class="form-group">
                                    <label for="departamento">Departamento</label>
                                    <input type="text" class="form-control" id="departamento" name="departamento" placeholder="Departamento">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="provincia">Provincia</label>
                                    <input type="text" class="form-control" id="provincia" name="provincia" placeholder="Provincia">
                                </div>
                                <div class="form-group">
                                    <label for="distrito">Distrito</label>
                                    <input type="text" class="form-control" id="distrito" name="distrito" placeholder="Distrito">
                                </div>
                                <div class="form-group">
                                    <label for="estado">Estado</label>
                                    <input type="text" class="form-control" id="estado" name="estado" placeholder="Activo/Inactivo">
                                </div>
                                <div class="form-group">
                                    <label for="condicion">Condición</label>
                                    <input type="text" class="form-control" id="condicion" name="condicion" placeholder="Habido/No habido">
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

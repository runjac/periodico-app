<div class="modal fade" id="editProductModal" tabindex="-1" role="dialog" aria-labelledby="productoModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- modal-lg aquí -->
        <div class="modal-content">
            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Editar Proveedor</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editSupplierForm">
                    @csrf
                    @method('PATCH')
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <h4 class="card-title">Editar proveedor</h4>
                        <input type="hidden" id="editsupplier_id" name="supplier_id">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group pt-2">
                                    <label for="ruc">RUC O DNI</label>
                                    <input type="text" class="form-control" id="editruc" name="ruc" placeholder="RUC" readonly>
                                    <span class="error-message alert-danger mt-2" data-error="ruc"></span>
                                </div>
                                <div class="form-group">
                                    <label for="razon_social">Razón Social</label>
                                    <input type="text" class="form-control" id="editrazon_social" name="razon_social" placeholder="Razón Social">
                                    <span class="error-message alert-danger mt-2" data-error="razon_social"></span>
                                </div>
                                <div class="form-group">
                                    <label for="direccion">Dirección</label>
                                    <input type="text" class="form-control" id="editdireccion" name="direccion" placeholder="Dirección">
                                    <span class="error-message alert-danger mt-2" data-error="direccion"></span>
                                </div>
                                <div class="form-group">
                                    <label for="departamento">Departamento</label>
                                    <input type="text" class="form-control" id="editdepartamento" name="departamento" placeholder="Departamento">
                                    <span class="error-message alert-danger mt-2" data-error="departamento"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="provincia">Provincia</label>
                                    <input type="text" class="form-control" id="editprovincia" name="provincia" placeholder="Provincia">
                                    <span class="error-message alert-danger mt-2" data-error="provincia"></span>
                                </div>
                                <div class="form-group">
                                    <label for="distrito">Distrito</label>
                                    <input type="text" class="form-control" id="editdistrito" name="distrito" placeholder="Distrito">
                                    <span class="error-message alert-danger mt-2" data-error="distrito"></span>
                                </div>
                                <div class="form-group">
                                    <label for="estado">Estado</label>
                                    <input type="text" class="form-control" id="editestado" name="estado" placeholder="Estado">
                                    <span class="error-message alert-danger mt-2" data-error="estado"></span>
                                </div>
                                <div class="form-group">
                                    <label for="condicion">Condición</label>
                                    <input type="text" class="form-control" id="editcondicion" name="condicion" placeholder="Condición">
                                    <span class="error-message alert-danger mt-2" data-error="condicion"></span>
                                </div>
                            </div>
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

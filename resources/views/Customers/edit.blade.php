
<!-- Modal Editar Cliente -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" role="dialog" aria-labelledby="modalEditCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditCustomerLabel">Editar Cliente</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editCustomerForm">
                    @csrf
                    @method('PATCH')
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <h4 class="card-title">Editar cliente</h4>
                        <input type="hidden" id="editcustomer_id" name="customer_id">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group pt-2">
                                    <label for="editdni">DNI</label>
                                    <input type="text" class="form-control" id="editdni" name="dni" placeholder="DNI" readonly>
                                    <span class="error-message alert-danger mt-2" data-error="dni"></span>
                                </div>
                                <div class="form-group">
                                    <label for="editname">Nombre</label>
                                    <input type="text" class="form-control" id="editname" name="name" placeholder="Nombre completo">
                                    <span class="error-message alert-danger mt-2" data-error="name"></span>
                                </div>
                                <div class="form-group">
                                    <label for="editphone">Teléfono</label>
                                    <input type="text" class="form-control" id="editphone" name="phone" placeholder="Teléfono">
                                    <span class="error-message alert-danger mt-2" data-error="phone"></span>
                                </div>
                                <div class="form-group">
                                    <label for="editdireccion">Dirección</label>
                                    <input type="text" class="form-control" id="editdireccion" name="direccion" placeholder="Dirección">
                                    <span class="error-message alert-danger mt-2" data-error="direccion"></span>
                                </div>
                                <div class="form-group">
                                    <label for="editestado">Estado</label>
                                    <input type="text" class="form-control" id="editestado" name="estado" placeholder="Estado">
                                    <span class="error-message alert-danger mt-2" data-error="estado"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group pt-2">
                                    <label for="editcondicion">Condición</label>
                                    <input type="text" class="form-control" id="editcondicion" name="condicion" placeholder="Condición">
                                    <span class="error-message alert-danger mt-2" data-error="condicion"></span>
                                </div>
                                <div class="form-group">
                                    <label for="editdepartamento">Departamento</label>
                                    <input type="text" class="form-control" id="editdepartamento" name="departamento" placeholder="Departamento">
                                    <span class="error-message alert-danger mt-2" data-error="departamento"></span>
                                </div>
                                <div class="form-group">
                                    <label for="editprovincia">Provincia</label>
                                    <input type="text" class="form-control" id="editprovincia" name="provincia" placeholder="Provincia">
                                    <span class="error-message alert-danger mt-2" data-error="provincia"></span>
                                </div>
                                <div class="form-group">
                                    <label for="editdistrito">Distrito</label>
                                    <input type="text" class="form-control" id="editdistrito" name="distrito" placeholder="Distrito">
                                    <span class="error-message alert-danger mt-2" data-error="distrito"></span>
                                </div>
                                <div class="form-group">
                                    <label for="edittipodocumento">Tipo de Documento</label>
                                    <input type="text" class="form-control" id="edittipodocumento" name="tipodocumento" placeholder="Tipo de Documento" readonly>
                                    <span class="error-message alert-danger mt-2" data-error="tipodocumento"></span>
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
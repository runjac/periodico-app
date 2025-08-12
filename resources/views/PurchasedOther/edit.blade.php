<div class="modal fade" id="editProductOtherModal" tabindex="-1" role="dialog" aria-labelledby="productoModalLabel-2"
    aria-hidden="true" style="overflow: hidden">
    <div class="modal-dialog modal-lg" role="document" style="position: relative; margin-top:50px;">
        <div class="modal-content">
            <div class="card" style="overflow-x: scroll; height: 550px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="productoModalLabel-2">Editar egreso de productos</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form enctype="multipart/form-data" id="editProductOtherForm">
                    @csrf
                    @method('PATCH')
                    <div class="card-body" style="padding-top:10px; padding-bottom:10px;">
                        <h4 class="card-title">Editar compra de productos</h4>

                        <div class="card-content">
                            <div class="row">
                                <input type="hidden" id="expense_id" name="expense_id">
                                <div class="col-6 col-md-4">
                                    <div class="form-group">
                                        <label>Elige tu tipo de recibo</label>
                                        <select class="js-example-basic-single" id="edit_receipt_type"
                                            style="width:100%" name="receipt_type">
                                            <option value="Factura">Factura</option>
                                            <option value="Boleta">Boleta</option>
                                            <option value="Sin recibo">Sin recibo</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" id="error-receipt_type"></span>
                                    </div>
                                </div>

                                <div class="col-6 col-md-4">
                                    <div class="form-group">
                                        <label>Número del recibo</label>
                                        <input type="text" class="form-control" id="edit_number" name="number"
                                            placeholder="número">
                                        <span class="error-message alert-danger mt-2" id="error-number"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label for="edit_date">Fecha</label>
                                        <input type="date" id="edit_date" class="form-control" name="date">
                                        <span class="error-message alert-danger mt-2" id="error-date"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Descripción</label>
                                        <input type="text" class="form-control" name="description"
                                            id="edit_description" placeholder="descripción">
                                        <span class="error-message alert-danger mt-2" id="error-description"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6 col-md-6">
                                    <div class="form-group">
                                        <label>Método de pago</label>
                                        <select class="js-example-basic-single" style="width:100%" name="payment_type"
                                            id="edit_payment_type">
                                            <option value="">Seleccione método de pago</option>
                                            <option value="Efectivo">Efectivo</option>
                                            <option value="Tarjeta">Tarjeta</option>
                                            <option value="Yape">Yape</option>
                                            <option value="Plin">Plin</option>
                                            <option value="Otros">Otros</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" id="error-payment_type"></span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-6">
                                    <div class="form-group">
                                        <label>Proveedor</label>
                                        <div class="row mb-2">
                                            <div class="col-12">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="edit_supplier_ruc" 
                                                           placeholder="RUC o DNI del proveedor">
                                                    <button class="btn btn-info" type="button"
                                                            id="edit-btn-buscar-proveedor">Consultar</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <input type="hidden" name="id_supplier" id="edit_supplier_id">
                                                <input type="hidden" name="supplier_ruc" id="edit_supplier_ruc_hidden">
                                                <input type="text" class="form-control" id="edit_supplier_name_display" 
                                                       placeholder="Información del proveedor aparecerá aquí" readonly
                                                       style="background-color: #f8f9fa; color: #6c757d;">
                                            </div>
                                        </div>
                                        <span class="error-message alert-danger mt-2" id="error-id_supplier"></span>
                                    </div>
                                </div>
                            </div>

                            <div id="edit_productos_container" class="productos-container"></div>

                            <div class="row justify-content-end">
                                <div class="col-12 col-md-4">
                                    
                                        <div class="form-group">
                                            <label>Subtotal</label>
                                            <input type="number" class="form-control" name="subtotal"
                                                id="edit_subtotal" placeholder="subtotal" readonly step="0.01">
                                        </div>
                                   
                                   
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input"
                                                    id="edit-igv-checkbox" style="border: 2px solid #6c757d;">
                                                <label class="form-check-label" for="edit-igv-checkbox">
                                                    Incluir IGV (18%)
                                                </label>
                                            </div>
                                        </div>
                                   
                                    
                                    
                                        <div class="form-group">
                                            <label>IGV (18%)</label>
                                            <input type="number" class="form-control" name="igv" id="edit_igv"
                                                placeholder="igv" readonly step="0.01">
                                        </div>
                                   
                                        <div class="form-group">
                                            <label>Total</label>
                                            <input type="number" class="form-control" name="total"
                                                id="edit_total" placeholder="total" readonly step="0.01">
                                        </div>
                                   
                                </div>
                            </div>



                            <button type="button" id="btn-edit-agregar-gasto" class="btn btn-info mt-3">
                                <span class="icon">+</span> Agregar gasto
                            </button>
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

<div class="modal fade" id="exampleModal-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2"
    aria-hidden="true" style="overflow: hidden">
    <div class="modal-dialog modal-lg" role="document" style=" position: relative;margin-top:50px;">
        <div class="modal-content" style="overflow: visible;">
            <div class="card" style="overflow-x: scroll;height: 550px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Compra de productos</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form enctype="multipart/form-data" id="createProductForm">
                    @csrf
                    <div class="card-body" style="padding-top:10px; padding-bottom:10px;">
                        <h4 class="card-title">Compra de productos</h4>

                        <div class="card-content">
                            <div class="row">
                                <div class="col-6 col-md-4">
                                    <div class="form-group">
                                        <label>Eligue tu tipo de recibo</label>
                                        <select class="js-example-basic-single" id="receipt_type_select"
                                            style="width:100%" name="receipt_type">
                                            <option value="">Elige un tipo de recibo</option>
                                            <option value="Factura">Factura</option>
                                            <option value="Boleta">Boleta</option>
                                            <option value="Sin recibo">Sin recibo</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" data-error="receipt_type"></span>
                                    </div>
                                </div>

                                <div class="col-6 col-md-4">
                                    <div class="form-group">
                                        <label>numero del recibo</label>
                                        <input type="text" class="form-control" id="receipt_number_input"
                                            name="number" placeholder="E001-12345">
                                        <span class="error-message alert-danger mt-2" data-error="number"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label for="fecha">Fecha</label>
                                        <input type="date" id="date" class="form-control">
                                        <span class="error-message alert-danger mt-2" data-error="date"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Descripcion</label>
                                        <input type="text" class="form-control" name="description" id="description"
                                            placeholder="descripcion">
                                        <span class="error-message alert-danger mt-2" data-error="description"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6 col-md-6">
                                    <div class="form-group">
                                        <label>Metodo de pago</label>
                                        <select class="js-example-basic-single" style="width:100%" name="payment_type"
                                            id="payment_type">
                                            <option value="">Selecione metodo de pago</option>
                                            <option value="Efectivo">Efectivo</option>
                                            <option value="Tarjeta">Tarjeta</option>
                                            <option value="Yape">Yape</option>
                                            <option value="Plin">Plin</option>
                                            <option value="Otros">Otros</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" data-error="payment_type"></span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-6">
                                    <div class="form-group">
                                        <label>Proveedor</label>
                                        <div class="row mb-2">
                                            <div class="col-12">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="supplier_ruc" 
                                                           placeholder="RUC o DNI del proveedor">
                                                    <button class="btn btn-info" type="button"
                                                            id="btn-buscar-proveedor">Consultar</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <input type="hidden" name="id_supplier" id="supplier_id">
                                                <input type="hidden" name="supplier_ruc" id="supplier_ruc_hidden">
                                                <input type="text" class="form-control" id="supplier_name_display" 
                                                       placeholder="Información del proveedor aparecerá aquí" readonly
                                                       style="background-color: #f8f9fa; color: #6c757d;">
                                            </div>
                                        </div>
                                        <span class="error-message alert-danger mt-2" data-error="id_supplier"></span>
                                    </div>
                                </div>
                            </div>

                            <div id="productos-container" class="productos-container">
                            </div>

                            <div class="row justify-content-end">
                                <div class="col-12 col-md-4">
                                    <div class="form-group mb-3">
                                        <label>Subtotal</label>
                                        <input type="number" class="form-control" name="subtotales" id="subtotales"
                                            placeholder="subtotal" readonly step="0.01">
                                    </div>
                                    <div class="form-group mb-3 d-flex align-items-center">
                                        <input type="checkbox" class="form-check-input me-2" id="igv-checkbox-create" style="border: 2px solid #6c757d;">
                                        <label class="form-check-label mb-0" for="igv-checkbox-create">
                                            Incluir IGV (18%)
                                        </label>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>IGV (18%)</label>
                                        <input type="number" class="form-control" name="igvs" id="igvs"
                                            placeholder="igv" readonly step="0.01">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Total</label>
                                        <input type="number" class="form-control" name="total" id="totales"
                                            placeholder="total" readonly step="0.01">
                                    </div>
                                </div>
                            </div>


                            <button type="button" id="btn-agregar-producto" class="btn btn-info mt-3">
                                <span class="icon">+</span> Agregar gasto
                            </button>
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

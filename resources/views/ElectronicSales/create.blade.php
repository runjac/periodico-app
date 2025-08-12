<!-- Modal Crear Venta Manual -->
<div class="modal fade" id="exampleModal-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2"
    aria-hidden="true" style="overflow: hidden">
    <div class="modal-dialog modal-lg" role="document" style="position: relative;margin-top:50px;">
        <div class="modal-content" style="overflow: visible;">
            <div class="card" style="overflow-x: scroll;height: 550px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Venta manual</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form enctype="multipart/form-data" id="createManualSalesForm">
                    @csrf
                    <div class="card-body" style="padding-top:10px; padding-bottom:10px;">
                        <h4 class="card-title">Venta manual</h4>
                        <div class="card-content">
                            <div class="row">
                                <div class="col-6 col-md-4">
                                    <div class="form-group">
                                        <label>Elige tu tipo de recibo</label>
                                        <select class="js-example-basic-single" id="receipt_type_select"
                                            style="width:100%" name="receipt_type">
                                            <option value="Factura">Factura</option>
                                            <option value="Boleta">Boleta</option>
                                            <option value="Sin recibo">Sin recibo</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" data-error="receipt_type"></span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-group">
                                        <label>Número del recibo</label>
                                        <input type="number" class="form-control" id="receipt_number_input"
                                            name="number" placeholder="número">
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
                                        <label>Descripción</label>
                                        <input type="text" class="form-control" name="description" id="description"
                                            placeholder="descripción">
                                        <span class="error-message alert-danger mt-2" data-error="description"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label>Método de pago</label>
                                        <select class="js-example-basic-single" style="width:100%" name="payment_type"
                                            id="payment_type">
                                            <option value="">Seleccione método de pago</option>
                                            <option value="Efectivo">Efectivo</option>
                                            <option value="Tarjeta">Tarjeta</option>
                                            <option value="Yape">Yape</option>
                                            <option value="Plin">Plin</option>
                                            <option value="Otros">Otros</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" data-error="payment_type"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label>Cliente</label>
                                        <div class="row">
                                            <div class="col-8">
                                                <select class="js-example-basic-single" style="width:100%"
                                                    name="id_customer" id="id_customer">
                                                    <option value="">Seleccione un cliente</option>
                                                    @foreach ($customers as $customer)
                                                        <option value="{{ $customer->id }}">{{ $customer->name }}
                                                            ({{ $customer->dni }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-4 d-flex align-items-end">
                                                <!-- Botón para abrir el modal de cliente -->
                                                <button type="button" class="btn btn-info btn-sm w-100"
                                                    onclick="abrirModalCliente()">
                                                    Nuevo <i class="mdi mdi-play-circle ms-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <span class="error-message alert-danger mt-2" data-error="id_customer"></span>
                                    </div>
                                </div>
                            </div>
                            <div id="productos-container" class="productos-container"></div>
                            <div class="row">
                                <div class="col-9  d-flex justify-content-end">
                                    <label class="pt-3">Total</label>
                                </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <input type="number" class="form-control" name="total" id="total"
                                            placeholder="total" readonly step="0.01">
                                    </div>
                                </div>
                                <div class="col-1"></div>
                            </div>
                            <button type="button" id="btn-agregar-producto" class="btn btn-info mt-3">
                                <span class="icon">+</span> Agregar producto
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

<!-- Modal Crear Cliente -->
<div class="modal fade" id="modalCreateCustomerManualSales" tabindex="-1" role="dialog"
    aria-labelledby="modalCreateCustomerManualSalesLabel" aria-hidden="true"
    style="z-index: 1080; background-color: rgba(0, 0, 0, 0.5);"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCreateCustomerManualSalesLabel">Registrar nuevo cliente</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="createCustomerForm">
                    @csrf
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <h4 class="card-title">Registro de cliente</h4>

                        <div class="form-group pt-2">
                            <label for="dni">DNI</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="dni" name="dni"
                                    placeholder="DNI">
                                <button class="btn btn-info" type="button" id="consultDNI">Consultar</button>
                            </div>
                            <span class="error-message alert-danger mt-2" data-error="dni"></span>
                        </div>

                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Nombre completo">
                            <span class="error-message alert-danger mt-2" data-error="name"></span>
                        </div>

                        <div class="form-group">
                            <label for="phone">Teléfono</label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                placeholder="Teléfono">
                            <span class="error-message alert-danger mt-2" data-error="phone"></span>
                        </div>

                        <!-- Contenedor para mostrar establecimientos anexos -->
                        <div id="establecimientos-container" style="display: none;"></div>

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

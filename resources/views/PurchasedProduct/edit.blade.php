<div class="modal fade"  id="editProductModal" tabindex="-1" role="dialog" aria-labelledby="productoModalLabel-2" aria-hidden="true" style="overflow: hidden">
    <div class="modal-dialog modal-lg" role="document" style="position: relative; margin-top:50px;">
        <div class="modal-content">
            <div class="card" style="overflow-x: scroll; height: 550px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="productoModalLabel-2">Editar Egreso de productos</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" enctype="multipart/form-data" id="editProductForm">
                    @csrf
                    @method('PATCH')
                    <div class="card-body" style="padding-top:10px; padding-bottom:10px;">
                        <h4 class="card-title">Compra de productos</h4>

                        <div class="card-content">
                            <div class="row">
                                <div class="col-6 col-md-4">
                                    <div class="form-group">
                                        <label>Elige tu tipo de recibo</label>
                                        <input type="hidden" id="expense_id" name="expense_id">
                                        <select class="js-example-basic-single " id="receipt_type" style="width:100%" name="receipt_type">
                                            <option value="Factura">Factura</option>
                                            <option value="Boleta">Boleta</option>
                                            <option value="Sin recibo">Sin recibo</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" data-error="error-receipt_type"></span>
                                    </div>
                                </div>

                                <div class="col-6 col-md-4">
                                    <div class="form-group">
                                        <label>Número del recibo</label>
                                        <input type="text" class="form-control" id="number_input" name="number" placeholder="número">
                                        <span class="error-message alert-danger mt-2" data-error="error-number"></span>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label for="fecha">Fecha</label>
                                        <input type="date" id="date" class="form-control" name="date">
                                        <span class="error-message alert-danger mt-2" data-error="error-date"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Descripción</label>
                                        <input type="text" class="form-control" name="description" id="description" placeholder="descripción">
                                        <span class="error-message alert-danger mt-2" data-error="error-description"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6 col-md-6">
                                    <div class="form-group">
                                        <label>Método de pago</label>
                                        <select class="js-example-basic-single" style="width:100%" name="payment_type" id="edit_payment_type">
                                            <option value="">Seleccione método de pago</option>
                                            <option value="Efectivo">Efectivo</option>
                                            <option value="Tarjeta">Tarjeta</option>
                                            <option value="Yape">Yape</option>
                                            <option value="Plin">Plin</option>
                                            <option value="Otros">Otros</option>
                                        </select>
                                        <span class="error-message alert-danger mt-2" data-error="error-payment_type"></span>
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
                                                            id="btn-buscar-proveedor-edit">Consultar</button>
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
                                        <span class="error-message alert-danger mt-2" data-error="error-id_supplier"></span>
                                    </div>
                                </div>
                            </div>

                            <div id="edit-productos-container" class="productos-container"></div>

                            <div class="row">
                                <div class="col-9 d-flex justify-content-end">
                                    <label class="pt-3">Subtotal</label>
                                </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <input type="number" class="form-control" name="subtotal" id="subtotal" placeholder="subtotal" readonly step="0.01">
                                        <span class="error-message alert-danger mt-2" data-error="error-subtotal"></span>
                                    </div>
                                </div>
                                <div class="col-1"></div>
                            </div>

                            <div class="row">
                                <div class="col-9 d-flex justify-content-end">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" checked> IGV
                                        </label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <input type="number" class="form-control" name="igv" id="igv" placeholder="igv" readonly step="0.01">
                                        <span class="error-message alert-danger mt-2" data-error="error-igv"></span>
                                    </div>
                                </div>
                                <div class="col-1"></div>
                            </div>

                            <div class="row">
                                <div class="col-9 d-flex justify-content-end">
                                    <label class="pt-3">Total</label>
                                </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <input type="number" class="form-control" id="total" name="total" placeholder="total" readonly step="0.01">
                                        <span class="error-message alert-danger mt-2" data-error="error-total"></span>
                                    </div>
                                </div>
                                <div class="col-1"></div>
                            </div>

                            <button type="button" id="btn-editar-producto" class="btn btn-info mt-3">
                                <span class="icon">+</span> Agregar Producto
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

<!-- Script para búsqueda de proveedor por RUC/DNI en modal de edición -->
<script>
    $(document).ready(function() {
        // Buscar proveedor al hacer clic en el botón
        $('#btn-buscar-proveedor-edit').on('click', function() {
            buscarProveedorEdit();
        });

        // Buscar proveedor al presionar Enter en el campo
        $('#edit_supplier_ruc').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                buscarProveedorEdit();
            }
        });

        // Limpiar información cuando se modifica el campo
        $('#edit_supplier_ruc').on('input', function() {
            $('#edit_supplier_id').val('');
            $('#edit_supplier_ruc_hidden').val('');
            $('#edit_supplier_name_display').val('').css({
                'background-color': '#f8f9fa',
                'color': '#6c757d'
            });
        });

        function buscarProveedorEdit() {
            const ruc = $('#edit_supplier_ruc').val().trim();

            if (!ruc) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo requerido',
                    text: 'Por favor, ingrese un RUC o DNI.',
                });
                return;
            }

            if (ruc.length < 8) {
                Swal.fire({
                    icon: 'warning',
                    title: 'RUC/DNI inválido',
                    text: 'El DNI debe tener 8 dígitos y el RUC 11 dígitos.',
                });
                return;
            }

            // Mostrar loading
            Swal.fire({
                title: 'Buscando proveedor...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('Supplier.searchByRuc') }}", // Ruta que crearemos
                type: "GET",
                data: {
                    ruc: ruc
                },
                success: function(response) {
                    Swal.close();

                    if (response.success && response.supplier) {
                        // Proveedor encontrado en BD
                        $('#edit_supplier_id').val(response.supplier.id);
                        $('#edit_supplier_ruc_hidden').val(''); // No necesario cuando ya existe
                        $('#edit_supplier_name_display').val(`✓ ${response.supplier.ruc || response.supplier.dni} - ${response.supplier.razon_social}`).css({
                            'background-color': '#d4edda',
                            'color': '#155724',
                            'border-color': '#c3e6cb'
                        });
                    } else if (response.external_data) {
                        // Proveedor no en BD, pero encontrado en API externa
                        $('#edit_supplier_id').val(''); // No hay ID aún
                        $('#edit_supplier_ruc_hidden').val(ruc); // Guardar RUC para crear automáticamente
                        const supplierName = response.external_data.razon_social || response.external_data.nombre_o_razon_social || 
                                           (response.external_data.nombres ? 
                                            `${response.external_data.nombres} ${response.external_data.apellido_paterno || ''} ${response.external_data.apellido_materno || ''}`.trim() : 
                                            'Sin nombre');
                        $('#edit_supplier_name_display').val(
                            `⚠ ${ruc} - ${supplierName} (Se creará automáticamente)`).css({
                            'background-color': '#fff3cd',
                            'color': '#856404',
                            'border-color': '#ffeaa7'
                        });
                    } else {
                        // No encontrado en ningún lado
                        $('#edit_supplier_id').val('');
                        $('#edit_supplier_ruc_hidden').val('');
                        $('#edit_supplier_name_display').val('✗ Proveedor no encontrado').css({
                            'background-color': '#f8d7da',
                            'color': '#721c24',
                            'border-color': '#f5c6cb'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    $('#edit_supplier_id').val('');
                    $('#edit_supplier_ruc_hidden').val('');
                    $('#edit_supplier_name_display').val('✗ Error al buscar proveedor').css({
                        'background-color': '#f8d7da',
                        'color': '#721c24',
                        'border-color': '#f5c6cb'
                    });

                    if (xhr.status === 404) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No encontrado',
                            text: 'Proveedor no encontrado con ese RUC/DNI.',
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Ocurrió un error al buscar el proveedor.',
                        });
                    }
                }
            });
        }
    });
</script>

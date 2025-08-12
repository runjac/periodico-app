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
                                        <input type="date" id="dates" name="date" class="form-control">
                                        <span class="error-message alert-danger mt-2" data-error="date"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Descripcion</label>
                                        <input type="text" class="form-control" name="description" id="descriptions"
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

                            <div class="item-row">

                                <div class="row">
                                    <div class="col-9 d-flex justify-content-end">
                                        <label class="pt-3">Subtotal</label>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group">
                                            <input type="number" class="form-control" name="subtotales"
                                                id="subtotales" placeholder="subtotal" readonly step="0.01">
                                            <span class="error-message alert-danger mt-2"
                                                data-error="error-subtotal"></span>
                                        </div>
                                    </div>
                                    <div class="col-1"></div>
                                </div>

                                <div class="row">
                                    <div class="col-9 d-flex justify-content-end">
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input type="checkbox" class="form-check-input-create"> IGV
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group">
                                            <input type="number" class="form-control" name="igvs" id="igvs"
                                                placeholder="igv" readonly step="0.01">
                                            <span class="error-message alert-danger mt-2"
                                                data-error="error-igv"></span>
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
                                            <input type="number" class="form-control" id="totales" name="totales"
                                                placeholder="total" readonly step="0.01">
                                            <span class="error-message alert-danger mt-2"
                                                data-error="error-total"></span>
                                        </div>
                                    </div>
                                    <div class="col-1"></div>
                                </div>

                            </div>



                            <button type="button" id="btn-agregar-producto" class="btn btn-info mt-3">
                                <span class="icon">+</span> Agregar Producto
                            </button>
                            <!-- filepath: c:\xampp8.1\htdocs\periodico-app\resources\views\PurchasedProduct\create.blade.php -->
                            <button type="button" class="btn btn-info mt-3" id="btn-registrar-producto">
                                <span class="icon">+</span> Registrar Producto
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


<div class="modal fade" id="exampleModal-3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-3"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-3">Productos</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form enctype="multipart/form-data" id="createProductosForm">
                    @csrf
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <h4 class="card-title">Registro de producto</h4>
                        <div class="form-group pt-2">
                            <label for="code">Codigo</label>
                            <input type="text" class="form-control" id="code" name="code"
                                placeholder="codigo" readonly>
                            <span class="error-message alert-danger mt-2" data-error="code"></span>
                        </div>
                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="nombre">
                            <span class="error-message alert-danger mt-2" data-error="name"></span>
                        </div>
                        <div class="form-group">
                            <label for="description">Descripcion</label>
                            <input type="text" class="form-control" id="description" name="description"
                                placeholder="descripcion">
                            <span class="error-message alert-danger mt-2" data-error="description"></span>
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

<!-- Script para búsqueda de proveedor por RUC/DNI -->
<script>
    $(document).ready(function() {
        // Buscar proveedor al hacer clic en el botón
        $('#btn-buscar-proveedor').on('click', function() {
            buscarProveedor();
        });

        // Buscar proveedor al presionar Enter en el campo
        $('#supplier_ruc').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                buscarProveedor();
            }
        });

        // Limpiar información cuando se modifica el campo
        $('#supplier_ruc').on('input', function() {
            $('#supplier_id').val('');
            $('#supplier_ruc_hidden').val('');
            $('#supplier_name_display').val('').css({
                'background-color': '#f8f9fa',
                'color': '#6c757d'
            });
        });

        function buscarProveedor() {
            const ruc = $('#supplier_ruc').val().trim();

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
                        $('#supplier_id').val(response.supplier.id);
                        $('#supplier_ruc_hidden').val(''); // No necesario cuando ya existe
                        $('#supplier_name_display').val(`✓ ${response.supplier.ruc || response.supplier.dni} - ${response.supplier.razon_social}`).css({
                            'background-color': '#d4edda',
                            'color': '#155724',
                            'border-color': '#c3e6cb'
                        });
                    } else if (response.external_data) {
                        // Proveedor no en BD, pero encontrado en API externa
                        $('#supplier_id').val(''); // No hay ID aún
                        $('#supplier_ruc_hidden').val(ruc); // Guardar RUC para crear automáticamente
                        const supplierName = response.external_data.razon_social || response.external_data.nombre_o_razon_social || 
                                           (response.external_data.nombres ? 
                                            `${response.external_data.nombres} ${response.external_data.apellido_paterno || ''} ${response.external_data.apellido_materno || ''}`.trim() : 
                                            'Sin nombre');
                        $('#supplier_name_display').val(
                            `⚠ ${ruc} - ${supplierName} (Se creará automáticamente)`).css({
                            'background-color': '#fff3cd',
                            'color': '#856404',
                            'border-color': '#ffeaa7'
                        });
                    } else {
                        // No encontrado en ningún lado
                        $('#supplier_id').val('');
                        $('#supplier_ruc_hidden').val('');
                        $('#supplier_name_display').val('✗ Proveedor no encontrado').css({
                            'background-color': '#f8d7da',
                            'color': '#721c24',
                            'border-color': '#f5c6cb'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    $('#supplier_id').val('');
                    $('#supplier_ruc_hidden').val('');
                    $('#supplier_name_display').val('✗ Error al buscar proveedor').css({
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

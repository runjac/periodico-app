<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">

<!-- Modal Crear Venta Manual -->
<div class="modal fade" id="exampleModal-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2"
    aria-hidden="true" style="overflow: hidden">
    <div class="modal-dialog modal-lg" role="document" style="position: relative;margin-top:50px;">
        <div class="modal-content" style="overflow: visible;">
            <div class="card" style="overflow-x: scroll;height: 90vh;">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Venta Electrónica</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form enctype="multipart/form-data" id="createManualSalesForm">
                    @csrf
                    <div class="card-body" style="padding-top:10px; padding-bottom:10px;">
                        <h4 class="card-title">Venta manual</h4>
                        <div class="card-content">

                            <!-- SECCIÓN 1: INFORMACIÓN DEL COMPROBANTE -->
                            <div class="card mb-4 border-primary">
                                <div class="card-header bg-primary text-white py-2">
                                    <h6 class="mb-0"><i class="mdi mdi-file-document-outline"></i> Información del
                                        Comprobante</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 col-md-4">
                                            <div class="form-group">
                                                <label>Elige tu tipo de recibo</label>
                                                <select class="js-example-basic-single" id="receipt_type_select"
                                                    style="width:100%" name="receipt_type">
                                                    <option value="">Elige un tipo de recibo</option>
                                                    <option value="Factura">Factura</option>
                                                    <option value="Boleta">Boleta</option>
                                                    {{-- <option value="Sin recibo">Sin recibo</option> --}}
                                                </select>
                                                <span class="error-message alert-danger mt-2"
                                                    data-error="receipt_type"></span>
                                            </div>
                                        </div>
                                        <div class="col-3 col-md-2">
                                            <div class="form-group">
                                                <label>Serie</label>
                                                <input type="text" class="form-control" id="serie" name="serie"
                                                    placeholder="número" readonly>
                                                <span class="error-message alert-danger mt-2" data-error="serie"></span>
                                            </div>
                                        </div>
                                        <div class="col-3 col-md-2">
                                            <div class="form-group">
                                                <label>Correlativo</label>
                                                <input type="number" class="form-control" id="receipt_number_input"
                                                    name="number" placeholder="número">
                                                <span class="error-message alert-danger mt-2"
                                                    data-error="number"></span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label for="fecha">Verificar</label><br>
                                                <span class="text-muted small"> Si el numero Correlativo no es correcto
                                                    solo cambialo por el que sigue</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label for="date">Fecha de Venta</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="mdi mdi-calendar"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" id="date" name="date"
                                                        class="form-control flatpickr-input"
                                                        placeholder="Seleccionar fecha" readonly>
                                                </div>
                                                <span class="error-message alert-danger mt-2" data-error="date"></span>
                                            </div>
                                        </div>
                                        <div class="col-8">
                                            <div class="form-group">
                                                <label>Observación</label>
                                                <input type="text" class="form-control" name="description"
                                                    id="description" placeholder="descripción"
                                                    value="SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA">
                                                <span class="error-message alert-danger mt-2"
                                                    data-error="description"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 2: INFORMACIÓN DEL CLIENTE -->
                            <div class="card mb-4 border-success">
                                <div class="card-header bg-success text-white py-2">
                                    <h6 class="mb-0"><i class="mdi mdi-account-outline"></i> Información del Cliente
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label>Cliente</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="customer_dni"
                                                        name="customer_dni" placeholder="Ingrese RUC o DNI"
                                                        maxlength="11">
                                                    <button type="button" class="btn btn-success"
                                                        id="btn-buscar-cliente">
                                                        <i class="mdi mdi-magnify"></i> Buscar
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="input-group" style="display: flex; flex-wrap: nowrap;">
                                                <input class="form-check-input m-2" type="checkbox" value=""
                                                    id="check_direccion"
                                                    style="border: 2px solid #007bff; border-radius: 4px;">
                                                <label class="form-check-label" for="check_direccion">Consigne la
                                                    dirección donde entregue el bien o preste el servicio </label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label>Resultado</label>
                                                <input type="text" class="form-control" id="customer_name_display"
                                                    placeholder="Nombre del cliente aparecerá aquí" readonly
                                                    style="background-color: #f8f9fa; border-color: #e9ecef;">
                                                <input type="hidden" id="customer_id" name="customer_id"
                                                    value="">
                                                <span class="error-message alert-danger mt-2"
                                                    data-error="customer_dni"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-12" id="direccion-container"
                                            style="max-height: 200px; overflow-y: auto;">


                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 4: PRODUCTOS/SERVICIOS -->
                            <div class="card mb-4 border-secondary">
                                <div
                                    class="card-header bg-primary text-white py-2 d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="mdi mdi-package-variant"></i> Productos/Servicios
                                    </h6>
                                    <button type="button" id="btn-agregar-producto" class="btn btn-light btn-sm">
                                        <i class="mdi mdi-plus"></i> Agregar Item
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div id="productos-container" class="productos-container">
                                        <!-- Los productos se agregarán dinámicamente aquí -->
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN 3: CONFIGURACIÓN DE VENTA -->
                            <div class="card mb-4 border-info">
                                <div class="card-header bg-info text-white py-2">
                                    <h6 class="mb-0"><i class="mdi mdi-cog-outline"></i> Configuración de Venta</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label>
                                                    Tipo de Venta
                                                    <small class="text-muted" id="sale_type_hint">
                                                        (Seleccione primero el tipo de recibo)
                                                    </small>
                                                </label>
                                                <select class="js-example-basic-single" style="width:100%"
                                                    name="sale_type" id="sale_type">
                                                    <option value="">Seleccione tipo de venta</option>
                                                    <option value="contado">Al Contado</option>
                                                    <option value="credito">Al Crédito</option>
                                                </select>
                                                <span class="error-message alert-danger mt-2"
                                                    data-error="sale_type"></span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label>Método de pago</label>
                                                <select class="js-example-basic-single" style="width:100%"
                                                    name="payment_type" id="payment_type">
                                                    <option value="">Seleccione método de pago</option>
                                                    <option value="Efectivo">Efectivo</option>
                                                    <option value="Tarjeta">Transferencia</option>
                                                    <option value="Yape">Yape</option>
                                                    <option value="Plin">Plin</option>
                                                    <option value="Otros">Otros</option>
                                                </select>
                                                <span class="error-message alert-danger mt-2"
                                                    data-error="payment_type"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sección de Cuotas (visible solo cuando se selecciona "Al Crédito") -->
                            <div id="cuotas-section" style="display: none;">
                                <div class="card mb-4 border-warning">
                                    <div class="card-header bg-warning text-dark py-2">
                                        <h6 class="mb-0"><i class="mdi mdi-calendar-multiple"></i> Configuración de
                                            Cuotas</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="cuotas-container">
                                            <!-- Las cuotas se agregarán dinámicamente aquí -->
                                        </div>
                                        <button type="button" id="btn-agregar-cuota"
                                            class="btn btn-warning btn-sm mt-2">
                                            <i class="mdi mdi-plus"></i> Agregar Cuota
                                        </button>
                                    </div>
                                </div>
                            </div>



                            <!-- SECCIÓN 5: TOTAL -->
                            <div class="card border-dark">
                                <div class="card-header bg-dark text-white py-2">
                                    <h6 class="mb-0"><i class="mdi mdi-calculator"></i> Resumen Total</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-8 col-md-9">
                                            <h5 class="mb-0 text-right font-weight-bold">Total de la Venta:</h5>
                                        </div>
                                        <div class="col-4 col-md-3">
                                            <div class="form-group mb-0">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">S/.</span>
                                                    </div>
                                                    <input type="number"
                                                        class="form-control form-control-lg text-center font-weight-bold"
                                                        name="total" id="total" placeholder="0.00" readonly
                                                        step="0.01" style="font-size: 1.2rem;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top py-3">
                            <div class="d-flex justify-content-between w-100">
                                <button type="button" class="btn btn-outline-success btn-lg"
                                    data-bs-dismiss="modal">
                                    <i class="mdi mdi-close"></i> Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="mdi mdi-content-save"></i> Registrar Venta
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="factura-respuesta"></div>
                </form>




            </div>
        </div>
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        let cuotaCounter = 0;

        // Manejar cambio en tipo de venta
        const saleTypeSelect = document.getElementById('sale_type');
        const cuotasSection = document.getElementById('cuotas-section');
        const receiptTypeSelect = document.getElementById('receipt_type_select');

        // Función para controlar las opciones de tipo de venta según el tipo de recibo
        function updateSaleTypeOptions() {
            const receiptType = $('#receipt_type_select').val();
            const currentSaleType = $('#sale_type').val();
            const hintElement = document.getElementById('sale_type_hint');

            // Limpiar y recrear las opciones del tipo de venta
            $('#sale_type').empty();
            $('#sale_type').append('<option value="">Seleccione tipo de venta</option>');

            if (receiptType === 'Boleta') {
                // Para boletas, solo permitir al contado
                $('#sale_type').append('<option value="contado">Al Contado</option>');
                hintElement.textContent = '(Solo al contado para boletas)';
                hintElement.className = 'text-warning';

                // Si tenía crédito seleccionado, cambiar a contado y ocultar cuotas
                if (currentSaleType === 'credito') {
                    $('#sale_type').val('contado').trigger('change');
                    cuotasSection.style.display = 'none';
                    document.getElementById('cuotas-container').innerHTML = '';
                    cuotaCounter = 0;

                    Swal.fire({
                        icon: 'info',
                        title: 'Cambio automático',
                        text: 'Las boletas solo pueden ser al contado. Se ha cambiado automáticamente el tipo de venta.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
            } else if (receiptType === 'Factura') {
                // Para facturas, permitir ambos tipos
                $('#sale_type').append('<option value="contado">Al Contado</option>');
                $('#sale_type').append('<option value="credito">Al Crédito</option>');
                hintElement.textContent = '(Contado o crédito disponible para facturas)';
                hintElement.className = 'text-success';

                // Restaurar la selección anterior si era válida
                if (currentSaleType) {
                    $('#sale_type').val(currentSaleType);
                }
            } else {
                // Si no hay tipo de recibo seleccionado, permitir ambos pero mostrar advertencia
                $('#sale_type').append('<option value="contado">Al Contado</option>');
                $('#sale_type').append('<option value="credito">Al Crédito</option>');
                hintElement.textContent = '(Seleccione primero el tipo de recibo)';
                hintElement.className = 'text-muted';
            }

            // Refrescar Select2
            $('#sale_type').trigger('change');
        }

        // Escuchar cambios en el tipo de recibo
        $('#receipt_type_select').on('change', function() {
            updateSaleTypeOptions();
        });

        // Función para manejar el cambio de tipo de venta
        function handleSaleTypeChange() {
            const selectedValue = $('#sale_type').val();
            const receiptType = $('#receipt_type_select').val();

            console.log('Tipo de venta seleccionado:', selectedValue); // Para debugging
            console.log('Tipo de recibo:', receiptType); // Para debugging

            // Validar que no se pueda seleccionar crédito con boletas
            if (selectedValue === 'credito' && receiptType === 'Boleta') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Opción no válida',
                    text: 'Las boletas no pueden ser al crédito. Solo las facturas permiten ventas al crédito.',
                    confirmButtonText: 'Entendido'
                });

                // Resetear a contado
                $('#sale_type').val('contado').trigger('change');
                return;
            }

            // Validar que se haya seleccionado un tipo de recibo
            if (selectedValue === 'credito' && !receiptType) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Seleccione tipo de recibo',
                    text: 'Debe seleccionar primero el tipo de recibo antes de elegir venta al crédito.',
                    confirmButtonText: 'Entendido'
                });

                // Resetear el select a vacío
                $('#sale_type').val('').trigger('change');
                return;
            }

            if (selectedValue === 'credito') {
                // Verificar si hay al menos un producto agregado
                const productosExistentes = document.querySelectorAll('.fila-producto');

                if (productosExistentes.length === 0) {
                    // No hay productos, mostrar mensaje y no mostrar cuotas
                    Swal.fire({
                        icon: 'warning',
                        title: 'Agregar productos primero',
                        text: 'Debe agregar al menos un producto antes de configurar las cuotas de crédito.',
                        confirmButtonText: 'Entendido'
                    });

                    // Resetear el select a vacío
                    $('#sale_type').val('').trigger('change');
                    return;
                }

                cuotasSection.style.display = 'block';
                // Agregar primera cuota automáticamente
                if (cuotaCounter === 0) {
                    agregarCuota();
                }
            } else {
                cuotasSection.style.display = 'none';
                // Limpiar cuotas
                document.getElementById('cuotas-container').innerHTML = '';
                cuotaCounter = 0;
            }
        }

        // Escuchar eventos tanto en el select nativo como en Select2
        saleTypeSelect.addEventListener('change', handleSaleTypeChange);

        // Para Select2, usar jQuery
        $(document).ready(function() {
            $('#sale_type').on('change', handleSaleTypeChange);

            // También intentar después de un delay para asegurar que Select2 esté completamente cargado
            setTimeout(function() {
                $('#sale_type').on('change', handleSaleTypeChange);
            }, 1000);

            // Método alternativo: revisar cada segundo si se ha seleccionado "credito"
            setInterval(function() {
                const currentValue = $('#sale_type').val();
                if (currentValue === 'credito' && cuotasSection.style.display === 'none') {
                    console.log('Detectado crédito mediante intervalo');
                    handleSaleTypeChange();
                } else if (currentValue !== 'credito' && cuotasSection.style.display ===
                    'block') {
                    console.log('Detectado no-crédito mediante intervalo');
                    handleSaleTypeChange();
                }
            }, 1000);
        });

        // Botón para agregar cuotas
        $(document).on('click', '#btn-agregar-cuota', function() {
            agregarCuota();
        });

        function agregarCuota() {
            cuotaCounter++;
            console.log('Agregando cuota número:', cuotaCounter); // Para debugging
            const cuotasContainer = document.getElementById('cuotas-container');

            const cuotaDiv = document.createElement('div');
            cuotaDiv.className = 'cuota-item mb-3 p-3 border rounded';
            cuotaDiv.setAttribute('data-cuota', cuotaCounter);

            cuotaDiv.innerHTML = `
            <div class="row align-items-center">
                <div class="col-1">
                    <label class="form-label"><strong>Cuota ${cuotaCounter}</strong></label>
                    <input type="hidden" class="form-control" 
                           name="numero_cuota[]" 
                           value="${cuotaCounter}">
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="cuota_monto_${cuotaCounter}">Monto</label>
                        <input type="number" class="form-control cuota-monto" 
                               id="cuota_monto_${cuotaCounter}" 
                               name="monto[]" 
                               placeholder="0.00" 
                               step="0.01" 
                               min="0">
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="cuota_fecha_${cuotaCounter}">Fecha de Vencimiento</label>
                        <input type="date" class="form-control" 
                               id="cuota_fecha_${cuotaCounter}" 
                               name="fecha_vencimiento[]">
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="cuota_estado_${cuotaCounter}">Estado</label>
                        <select class="form-control" 
                                id="cuota_estado_${cuotaCounter}" 
                                name="estado[]">
                            <option value="pendiente" selected>Pendiente</option>
                            <option value="pagado">Pagado</option>
                        </select>
                    </div>
                </div>
                <div class="col-1">
                    <button type="button" class="btn btn-danger btn-sm mt-4" 
                            onclick="eliminarCuota(${cuotaCounter})" 
                            ${cuotaCounter === 1 ? 'style="display:none"' : ''}>
                        <i class="mdi mdi-delete"></i>
                    </button>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <small class="text-muted">
                        <i class="mdi mdi-information-outline"></i> 
                        Ingrese el monto, fecha de vencimiento y estado para esta cuota
                    </small>
                </div>
            </div>
        `;

            cuotasContainer.appendChild(cuotaDiv);

            // Establecer fecha mínima y valor por defecto como mañana
            const fechaInput = document.getElementById(`cuota_fecha_${cuotaCounter}`);
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(today.getDate() + 1);
            const tomorrowStr = tomorrow.toISOString().split('T')[0];
            fechaInput.setAttribute('min', tomorrowStr);
            fechaInput.value = tomorrowStr;

            console.log('Cuota agregada exitosamente'); // Para debugging
        }

        // Función para eliminar cuota
        window.eliminarCuota = function(cuotaId) {
            const cuotaElement = document.querySelector(`[data-cuota="${cuotaId}"]`);
            if (cuotaElement) {
                cuotaElement.remove();

                // Renumerar cuotas restantes
                const cuotasRestantes = document.querySelectorAll('.cuota-item');
                cuotaCounter = 0;

                cuotasRestantes.forEach((cuota, index) => {
                    cuotaCounter = index + 1;
                    cuota.setAttribute('data-cuota', cuotaCounter);

                    // Actualizar etiquetas y nombres
                    const label = cuota.querySelector('label strong');
                    if (label) label.textContent = `Cuota ${cuotaCounter}`;

                    // Actualizar IDs y names de inputs
                    const inputs = cuota.querySelectorAll('input');
                    inputs.forEach(input => {
                        const oldId = input.id;
                        const newId = oldId.replace(/\d+$/, cuotaCounter);
                        input.id = newId;

                        const oldName = input.name;
                        const newName = oldName.replace(/\[\d+\]/, `[${cuotaCounter}]`);
                        input.name = newName;
                    });

                    // Actualizar botón eliminar
                    const deleteBtn = cuota.querySelector('.btn-danger');
                    if (deleteBtn) {
                        deleteBtn.setAttribute('onclick', `eliminarCuota(${cuotaCounter})`);
                        // Ocultar botón si es la primera cuota
                        deleteBtn.style.display = cuotaCounter === 1 ? 'none' : 'inline-block';
                    }
                });
            }
        };

        // Validar total de cuotas vs total de venta
        document.addEventListener('input', function(e) {
            if (e.target.name === 'monto[]' || e.target.id === 'total') {
                validarTotalCuotas();
            }
        });

        function validarTotalCuotas() {
            const totalVenta = parseFloat(document.getElementById('total').value) || 0;
            const cuotaMontos = document.querySelectorAll('input[name="monto[]"]');
            let totalCuotas = 0;

            cuotaMontos.forEach(input => {
                totalCuotas += parseFloat(input.value) || 0;
            });

            // Mostrar advertencia si no coinciden los totales
            const existingWarning = document.getElementById('cuotas-warning');
            if (existingWarning) {
                existingWarning.remove();
            }

            // Si el total de cuotas excede el total de la venta
            if (totalCuotas > totalVenta && totalVenta > 0) {
                // Mostrar SweetAlert y limpiar el campo que causó el exceso
                Swal.fire({
                    icon: 'warning',
                    title: 'Total excedido',
                    text: `El total de cuotas (S/. ${totalCuotas.toFixed(2)}) excede el total de la venta (S/. ${totalVenta.toFixed(2)}). Se ha limpiado el campo que excedió el total.`,
                    confirmButtonText: 'Entendido'
                });

                // Buscar el campo que tiene el valor mayor que el restante permitido
                let exceso = totalCuotas - totalVenta;
                let campoLimpiado = false;
                cuotaMontos.forEach(input => {
                    const valor = parseFloat(input.value) || 0;
                    // Si este campo es el último modificado y su valor es mayor que el exceso, lo limpiamos
                    if (!campoLimpiado && valor > exceso) {
                        input.value = '';
                        input.focus();
                        campoLimpiado = true;
                    }
                });
                return;
            }

            // Mostrar advertencia si hay diferencia (pero no exceso)
            if (totalCuotas > 0 && totalVenta > 0 && Math.abs(totalVenta - totalCuotas) > 0.01) {
                const warning = document.createElement('div');
                warning.id = 'cuotas-warning';
                warning.className = 'alert alert-warning mt-2';
                warning.innerHTML = `
                <i class="mdi mdi-alert-circle"></i>
                <strong>Advertencia:</strong> El total de cuotas (S/. ${totalCuotas.toFixed(2)}) 
                no coincide con el total de la venta (S/. ${totalVenta.toFixed(2)})
            `;

                document.getElementById('cuotas-container').appendChild(warning);
            }
        }

        // Función para verificar productos y ocultar cuotas si es necesario
        window.verificarProductosParaCuotas = function() {
            const productosExistentes = document.querySelectorAll('.fila-producto');
            const saleType = $('#sale_type').val();

            // Si no hay productos y está en modo crédito, ocultar cuotas y resetear tipo de venta
            if (productosExistentes.length === 0 && saleType === 'credito') {
                cuotasSection.style.display = 'none';
                // Limpiar cuotas
                document.getElementById('cuotas-container').innerHTML = '';
                cuotaCounter = 0;

                // Mostrar mensaje informativo
                Swal.fire({
                    icon: 'info',
                    title: 'Cuotas ocultadas',
                    text: 'Se han ocultado las cuotas porque no hay productos en la venta.',
                    timer: 3000,
                    showConfirmButton: false
                });

                // Resetear el tipo de venta
                $('#sale_type').val('').trigger('change');
            }
        };
    });
</script>

<script>
    $(document).ready(function() {
        // Buscar cliente al hacer clic en el botón
        $('#btn-buscar-cliente').on('click', function() {
            buscarCliente();
        });

        // Buscar cliente al presionar Enter en el campo
        $('#customer_dni').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                buscarCliente();
            }
        });

        // Limpiar información cuando se modifica el campo
        $('#customer_dni').on('input', function() {
            $('#customer_id').val('');
            $('#customer_name_display').val('').css({
                'background-color': '#f8f9fa',
                'color': '#6c757d'
            });
        });

        function buscarCliente() {
            const dni = $('#customer_dni').val().trim();

            if (!dni) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo requerido',
                    text: 'Por favor, ingrese un RUC o DNI.',
                });
                return;
            }

            if (dni.length < 8) {
                Swal.fire({
                    icon: 'warning',
                    title: 'DNI/RUC inválido',
                    text: 'El DNI debe tener 8 dígitos y el RUC 11 dígitos.',
                });
                return;
            }

            // Mostrar loading
            Swal.fire({
                title: 'Buscando cliente...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('consultar.dni') }}",
                type: "GET",
                data: {
                    dni: dni
                },
                success: function(response) {
                    Swal.close();

                    if (response.dniData) {
                        // DNI encontrado
                        const nombres = response.dniData.nombres || '';
                        const apellidoPaterno = response.dniData.apellidoPaterno || '';
                        const apellidoMaterno = response.dniData.apellidoMaterno || '';
                        const apellidos = `${apellidoPaterno} ${apellidoMaterno}`.trim();
                        const nombreCompleto = `${nombres} ${apellidos}`.trim();

                        $('#customer_id').val('');
                        $('#customer_name_display').val(`✓ ${nombreCompleto}`).css({
                            'background-color': '#d4edda',
                            'color': '#155724',
                            'border-color': '#c3e6cb'
                        });

                        // Mostrar mensaje de éxito
                        Swal.fire({
                            icon: 'success',
                            title: 'DNI encontrado',
                            text: `Cliente: ${nombreCompleto}`,
                            timer: 2000,
                            showConfirmButton: false
                        });

                    } else if (response.rucData) {
                        // RUC encontrado
                        const razonSocial = response.rucData.razonSocial || 'Sin razón social';

                        $('#customer_id').val('');
                        $('#customer_name_display').val(`✓ ${razonSocial}`).css({
                            'background-color': '#d4edda',
                            'color': '#155724',
                            'border-color': '#c3e6cb'
                        });

                        // Mostrar mensaje de éxito
                        Swal.fire({
                            icon: 'success',
                            title: 'RUC encontrado',
                            text: `Empresa: ${razonSocial}`,
                            timer: 2000,
                            showConfirmButton: false
                        });

                    } else {
                        // Respuesta inesperada
                        $('#customer_name_display').val('✗ Respuesta inesperada').css({
                            'background-color': '#f8d7da',
                            'color': '#721c24',
                            'border-color': '#f5c6cb'
                        });

                        Swal.fire({
                            icon: 'warning',
                            title: 'Respuesta inesperada',
                            text: 'La consulta no devolvió datos válidos.',
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    $('#customer_id').val('');

                    let errorMessage = 'Ocurrió un error al buscar el cliente.';

                    if (xhr.status === 404) {
                        errorMessage = 'DNI/RUC no encontrado en RENIEC/SUNAT.';
                    } else if (xhr.status === 400) {
                        // Obtener mensaje específico del servidor
                        try {
                            const response = JSON.parse(xhr.responseText);
                            errorMessage = response.error || errorMessage;
                        } catch (e) {
                            errorMessage = 'DNI/RUC inválido.';
                        }
                    } else if (xhr.status === 500) {
                        errorMessage = 'Error en el servidor. Intente nuevamente.';
                    }

                    $('#customer_name_display').val('✗ ' + errorMessage).css({
                        'background-color': '#f8d7da',
                        'color': '#721c24',
                        'border-color': '#f5c6cb'
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Error en la búsqueda',
                        text: errorMessage,
                    });
                }
            });

            //si esta maracdo el checkboz y el numero comienza con 10 y contienen 11 digitos

            if ($('#check_direccion').is(':checked') && dni.startsWith('10') && dni.length === 11) {
                $.ajax({
                    url: "{{ route('consultar.fiscal') }}",
                    type: "GET",
                    data: {
                        dni: dni
                    },
                    success: function(response) {
                        Swal.close();
                        $('#direccion-container').empty();
                        if (response.data && Array.isArray(response.data) && response.data.length > 0) {
                            response.data.forEach(function(item, idx) {
                                const row = $(`
                                    <div class="input-group mb-2">
                                        <input class="form-check-input direccion-radio" type="radio" data-direccion="${item.direccion_completa || item.direccion || ''}" name="direccion_seleccionada" value="${idx}" id="direccionRadio${idx}" style="border: 1px solid #000;">
                                        <label class="form-check-label" for="direccionRadio${idx}">
                                            <strong>${item.direccion_completa || item.direccion || ''}</strong>
                                            <br>
                                            <small>${item.tipo_establecimiento || ''}</small>
                                        </label><br><br>
                                        <div class="direccion-info mt-2" style="display:none; background:#f8f9fa; border-radius:6px; padding:8px;">
                                            <strong>Estado:</strong> ${item.estado || ''}<br>
                                            <strong>Tipo de contribuyente:</strong> ${item.tipo_contribuyente || ''}<br>
                                            <strong>Ubigeo SUNAT:</strong> ${item.ubigeo_sunat || ''}<br>
                                            <strong>Dirección:</strong> ${item.direccion || ''}<br>
                                        </div>
                                    </div>
                                `);
                                $('#direccion-container').append(row);
                            });
                            $('.direccion-radio').on('change', function() {
                                $('.direccion-info').hide();
                                if ($(this).is(':checked')) {
                                    $(this).closest('.input-group').find('.direccion-info').show();
                                }
                            });
                        } else if (response.data && typeof response.data === 'object') {
                            // Si es un solo objeto, mostrarlo igual
                            const item = response.data;
                            const row = $(`
                                <div class="input-group mb-2">
                                    <input class="form-check-input direccion-radio" type="radio" data-direccion="${item.direccion_completa || item.direccion || ''}" name="direccion_seleccionada" value="0" id="direccionRadio0" style="border: 1px solid #000;">
                                    <label class="form-check-label" for="direccionRadio0">
                                        <strong>${item.direccion_completa || item.direccion || ''}</strong>
                                        <br>
                                        <small>${item.tipo_establecimiento || ''}</small>
                                    </label><br><br>
                                    <div class="direccion-info mt-2" style="display:none; background:#f8f9fa; border-radius:6px; padding:8px;">
                                        <strong>Estado:</strong> ${item.estado || ''}<br>
                                            <strong>Tipo de contribuyente:</strong> ${item.tipo_contribuyente || ''}<br>
                                            <strong>Ubigeo SUNAT:</strong> ${item.ubigeo_sunat || ''}<br>
                                            <strong>Dirección:</strong> ${item.direccion || ''}<br>
                                    </div>
                                </div>
                            `);
                            $('#direccion-container').append(row);
                            $('.direccion-radio').on('change', function() {
                                $('.direccion-info').hide();
                                if ($(this).is(':checked')) {
                                    $(this).closest('.input-group').find('.direccion-info').show();
                                }
                            });
                        } else {
                            $('#direccion-container').html('<div class="alert alert-warning">No se encontraron direcciones anexas.</div>');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        let errorMessage = 'Ocurrió un error al buscar el cliente.';
                        try {
                            const response = JSON.parse(xhr.responseText);
                            errorMessage = response.message || errorMessage;
                        } catch (e) {
                            errorMessage = xhr.responseText || errorMessage;
                        }
                        Swal.fire({
                            icon: 'warning',
                            title: 'Respuesta inesperada',
                            text: errorMessage,
                        });
                    }
                });
            } else if ($('#check_direccion').is(':checked')) {
                $.ajax({
                    url: "{{ route('consultar.anexo') }}",
                    type: "GET",
                    data: {
                        dni: dni
                    },
                    success: function(response) {
                      



                        $('#direccion-container').empty();
                        if (response.data && Array.isArray(response.data) && response.data.length > 0) {
                            response.data.forEach(function(item, idx) {
                                const row = $(`
                                    <div class="input-group mb-2">
                                        <input class="form-check-input direccion-radio" type="radio" data-direccion="${item.direccion_completa || item.direccion || ''}" name="direccion_seleccionada" value="${idx}" id="direccionRadio${idx}" style="border: 1px solid #000;">
                                        <label class="form-check-label" for="direccionRadio${idx}">
                                            <strong>${item.direccion_completa || item.direccion || ''}</strong>
                                            <br>
                                            <small>${item.tipo_establecimiento || ''} | ${item.departamento || ''} - ${item.provincia || ''} - ${item.distrito || ''}</small>
                                        </label><br><br>
                                        <div class="direccion-info mt-2" style="display:none; background:#f8f9fa; border-radius:6px; padding:8px;">
                                            <strong>Código:</strong> ${item.codigo || ''}<br>
                                            <strong>Tipo de establecimiento:</strong> ${item.tipo_establecimiento || ''}<br>
                                            <strong>Ubigeo SUNAT:</strong> ${item.ubigeo_sunat || ''}<br>
                                            <strong>Dirección:</strong> ${item.direccion || ''}<br>
                                        </div>
                                    </div>
                                `);
                                $('#direccion-container').append(row);
                            });
                            $('.direccion-radio').on('change', function() {
                                $('.direccion-info').hide();
                                if ($(this).is(':checked')) {
                                    $(this).closest('.input-group').find('.direccion-info').show();
                                }
                            });
                        } else if (response.data && typeof response.data === 'object') {
                            // Si es un solo objeto, mostrarlo igual
                            const item = response.data;
                            const row = $(`
                                <div class="input-group mb-2">
                                    <input class="form-check-input direccion-radio" type="radio" data-direccion="${item.direccion_completa || item.direccion || ''}" name="direccion_seleccionada" value="0" id="direccionRadio0" style="border: 1px solid #000;">
                                    <label class="form-check-label" for="direccionRadio0">
                                        <strong>${item.direccion_completa || item.direccion || ''}</strong>
                                        <br>
                                        <small>${item.tipo_establecimiento || ''} | ${item.departamento || ''} - ${item.provincia || ''} - ${item.distrito || ''}</small>
                                    </label><br><br>
                                    <div class="direccion-info mt-2" style="display:none; background:#f8f9fa; border-radius:6px; padding:8px;">
                                        <strong>Código:</strong> ${item.codigo || ''}<br>
                                        <strong>Tipo de establecimiento:</strong> ${item.tipo_establecimiento || ''}<br>
                                        <strong>Ubigeo SUNAT:</strong> ${item.ubigeo_sunat || ''}<br>
                                        <strong>Dirección:</strong> ${item.direccion || ''}<br>
                                    </div>
                                </div>
                            `);
                            $('#direccion-container').append(row);
                            $('.direccion-radio').on('change', function() {
                                $('.direccion-info').hide();
                                if ($(this).is(':checked')) {
                                    $(this).closest('.input-group').find('.direccion-info').show();
                                }
                            });
                        } else {
                            $('#direccion-container').html('<div class="alert alert-warning">No se encontraron direcciones anexas.</div>');
                        }
                         Swal.close();
                    },
                    error: function(xhr) {
                        Swal.close();
                        let errorMessage = 'Ocurrió un error al buscar el cliente.';
                        try {
                            const response = JSON.parse(xhr.responseText);
                            errorMessage = response.message || errorMessage;
                        } catch (e) {
                            errorMessage = xhr.responseText || errorMessage;
                        }
                        Swal.fire({
                            icon: 'warning',
                            title: 'Respuesta inesperada',
                            text: errorMessage,
                        });
                    }
                });
            }




        }
    });
</script>



<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/es.js"></script>

<!-- Script para inicializar el date picker -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Configurar Flatpickr con diseño mejorado
        flatpickr("#date", {
            locale: "es", // Idioma español
            dateFormat: "Y-m-d", // Formato de fecha
            defaultDate: "today", // Fecha actual por defecto
            allowInput: true, // Permitir entrada manual
            clickOpens: true, // Abrir al hacer clic
            theme: "material_blue", // Tema visual
            monthSelectorType: "dropdown", // Selector de mes como dropdown
            yearSelectorType: "dropdown", // Selector de año como dropdown
            minDate: "2020-01-01", // Fecha mínima
            maxDate: new Date().fp_incr(365), // Máximo un año en el futuro
            onReady: function(selectedDates, dateStr, instance) {
                // Personalizar el aspecto cuando esté listo
                instance.calendarContainer.classList.add('custom-calendar');

                // Establecer fecha actual si no hay fecha seleccionada
                if (!dateStr) {
                    const today = new Date();
                    const todayString = today.getFullYear() + '-' +
                        String(today.getMonth() + 1).padStart(2, '0') + '-' +
                        String(today.getDate()).padStart(2, '0');
                    instance.setDate(todayString);
                }
            },
            onChange: function(selectedDates, dateStr, instance) {
                // Validar la fecha seleccionada
                console.log('Fecha seleccionada:', dateStr);
            }
        });

        // Establecer la fecha actual al cargar la página
        setTimeout(function() {
            const dateInput = document.getElementById('date');
            if (!dateInput.value) {
                const today = new Date();
                const todayString = today.getFullYear() + '-' +
                    String(today.getMonth() + 1).padStart(2, '0') + '-' +
                    String(today.getDate()).padStart(2, '0');
                dateInput.value = todayString;
            }
        }, 100);

        // Agregar estilos personalizados
        const style = document.createElement('style');
        style.textContent = `
            .custom-calendar {
                box-shadow: 0 4px 25px rgba(0, 0, 0, 0.15);
                border-radius: 8px;
                border: none;
                z-index: 9999;
            }
            
            .flatpickr-input {
                background-color: #fff;
                border: 1px solid #e3e6f0;
                border-radius: 0.35rem;
                padding: 0.375rem 0.75rem;
                font-size: 0.875rem;
                line-height: 1.5;
                color: #6e707e;
                transition: all 0.15s ease-in-out;
                cursor: pointer;
            }
            
            .flatpickr-input:focus {
                border-color: #bac8f3;
                box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
                outline: none;
            }
            
            .input-group .flatpickr-input {
                border-left: none;
                border-top-left-radius: 0;
                border-bottom-left-radius: 0;
            }
            
            .input-group-text {
                background-color: #f8f9fc;
                border-color: #e3e6f0;
                color: #5a5c69;
                cursor: pointer;
            }
            
            .input-group-text:hover {
                background-color: #eaecf4;
                border-color: #d1d3e2;
            }
            
            /* Mejorar el tema material_blue */
            .flatpickr-calendar.material_blue {
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 6px 30px rgba(0, 0, 0, 0.12);
            }
            
            .flatpickr-calendar.material_blue .flatpickr-months {
                background: #4e73df;
                border-radius: 8px 8px 0 0;
            }
            
            .flatpickr-calendar.material_blue .flatpickr-current-month {
                color: #fff;
            }
            
            .flatpickr-calendar.material_blue .flatpickr-weekday {
                color: #858796;
                font-weight: 600;
            }
            
            .flatpickr-calendar.material_blue .flatpickr-day:hover {
                background: #5a5c69;
                color: #fff;
            }
            
            .flatpickr-calendar.material_blue .flatpickr-day.selected {
                background: #4e73df;
                color: #fff;
            }
            
            .flatpickr-calendar.material_blue .flatpickr-day.today {
                background: #e74a3b;
                color: #fff;
                border: none;
            }
        `;
        document.head.appendChild(style);

        // Hacer que el ícono también abra el calendar
        document.querySelector('.input-group-text').addEventListener('click', function() {
            document.getElementById('date')._flatpickr.open();
        });
    });
</script>

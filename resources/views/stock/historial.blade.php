<div class="modal fade" id="exampleModal-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        
        <div class="card">
            <div class="modal-header" style="background: white;">
                <h5 class="modal-title product-name" id="exampleModalLabel-2">Productos</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="card" bis_skin_checked="1">
                <div class="card-body" bis_skin_checked="1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Lista de Stock</h4>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-success btn-sm" onclick="exportHistorialToExcel()">
                            <i class="mdi mdi-file-excel"></i> Excel
                        </button>
                        <button type="button" class="btn btn-info btn-sm" onclick="exportHistorialToCSV()">
                            <i class="mdi mdi-file-delimited"></i> CSV
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="exportHistorialToPDF()">
                            <i class="mdi mdi-file-pdf"></i> PDF
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="captureHistorialTable()">
                            <i class="mdi mdi-camera"></i> Captura
                        </button>
                    </div>
                </div>
                <div class="row" bis_skin_checked="1">
                    <div class="col-12" bis_skin_checked="1">
                        <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer" bis_skin_checked="1"><div class="row" bis_skin_checked="1">
                        </div>
                        <div class="row" bis_skin_checked="1">
                            <div class="col-sm-12" bis_skin_checked="1">
                                <div class="table-responsive">
                                    <table id="order-listing-2" class="table dataTable no-footer" aria-describedby="order-listing_info">
                                      
                                        <thead>
                                            <tr>
                                                <th class="sorting sorting_asc" tabindex="0" aria-controls="order-listing" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Order #: activate to sort column descending" style="width: 118.125px; background:#f5f5f5;">Orden #</th>
                                                <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1" colspan="1" aria-label="Purchased On: activate to sort column ascending" style="width: 184.828px; background:#f5f5f5;">Fecha</th>
                                                <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1" colspan="1" aria-label="Customer: activate to sort column ascending" style="width: 138.5px; background:#f5f5f5;">Cantidad</th>
                                                <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1" colspan="1" aria-label="Ship to: activate to sort column ascending" style="width: 115.641px; background:#f5f5f5;">Stock</th>
                                                <th class="sorting" tabindex="0" aria-controls="order-listing" rowspan="1" colspan="1" aria-label="Icon to: activate to sort column ascending" style="width: 115.641px; background:#f5f5f5;">Movimiento</th>
                                            </tr>
                                        </thead>
                                        <tbody id="historialstock">
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                        </div>
            
                    </div>
                    </div>
                </div>
                </div>
            </div>

            
            
      </div>
    </div>
  </div>


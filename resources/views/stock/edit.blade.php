<!-- Modal Editar Stock -->
<div class="modal fade" id="modalEditStock" tabindex="-1" role="dialog" aria-labelledby="modalEditStockLabel"
    aria-hidden="true">
    <div class="modal-dialog " role="document">
        <div class="modal-content">
            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditStockLabel">Editar stock</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editStockForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <input type="hidden" id="editstock_id" name="stock_id">
                                <div class="form-group">
                                    <label for="editstock">Stock</label>
                                    <input type="text" class="form-control" id="editstock" name="stock"
                                        placeholder="">
                                    <span class="error-message text-danger mt-2" data-error="stock"></span>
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

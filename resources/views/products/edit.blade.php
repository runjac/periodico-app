<div class="modal fade" id="editProductModal" tabindex="-1" role="dialog" aria-labelledby="productoModalLabel-2" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="card">
                <div class="modal-header">
                    <h5 class="modal-title" id="productoModalLabel-2">Productos</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" enctype="multipart/form-data" id="editProductForm">
                    @csrf
                    @method('PATCH')
                    <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                        <h4 class="card-title">Editar producto</h4>
                        <input type="hidden" id="product_id" name="id">
                        
                        <div class="form-group pt-2">
                            <label for="editCode">Código</label>
                            <input type="text" class="form-control" id="editCode" name="code" placeholder="codigo" readonly>
                            <span class="error-message alert-danger mt-2" data-error="code"></span>
                        </div>
                        <div class="form-group">
                            <label for="editName">Nombre</label>
                            <input type="text" class="form-control" id="editName" name="name" placeholder="nombre">
                            <span class="error-message alert-danger mt-2" data-error="name"></span>
                        </div>
                        <div class="form-group">
                            <label for="editDescription">Descripción</label>
                            <input type="text" class="form-control" id="editDescription" name="description" placeholder="descripcion">
                            <span class="error-message alert-danger mt-2" data-error="description"></span>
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
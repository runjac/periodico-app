<div class="modal fade" id="exampleModal-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2" aria-hidden="true" style="overflow: hidden">
    <div class="modal-dialog modal-lg" role="document"  style="margin-top:50px;">
      <div class="modal-content">
        <div class="card" style="overflow-x: scroll;height: 550px;">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel-2">Control de Insumos</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form enctype="multipart/form-data" id="createProductForm">
                @csrf
                <div class="card-body" style="padding-top:10px; padding-bottom:10px;">
                    <h4 class="card-title">Registro de insumos</h4>

                    <div class="card-content">
                        <div class="form-group">
                            <label >Fecha</label>
                            <input type="date" id="date" class="form-control">
                            <span class="error-message alert-danger mt-2" data-error="date"></span>
                        </div>

                        <div id="productos-container" class="row productos-container g-3"></div>

                        <button type="button" id="btn-agregar-producto" class="btn btn-info mt-3">
                            <span class="icon">+</span> Agregar Producto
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

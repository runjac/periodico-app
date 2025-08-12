<div class="modal fade" id="exampleModal-2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        
        <div class="card">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel-2">Productos</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form enctype="multipart/form-data" id="createProductForm">
                @csrf
                <div class="card-body" style="padding-top:10px !important;padding-bottom:10px !important;">
                    <h4 class="card-title">Registro de producto</h4>
                    <div class="form-group pt-2">
                        <label for="code">Codigo</label>
                        <input type="text" class="form-control" id="code" name="code" placeholder="codigo" readonly>
                        <span class="error-message alert-danger mt-2" data-error="code"></span>
                    </div>
                    <div class="form-group">
                        <label for="name">Nombre</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="nombre">
                        <span class="error-message alert-danger mt-2" data-error="name"></span>
                    </div>
                    <div class="form-group">
                        <label for="description">Descripcion</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="descripcion">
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

<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purple Admin</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{asset('vendors/mdi/css/materialdesignicons.min.css')}}">
    <link rel="stylesheet" href="{{asset('vendors/ti-icons/css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{asset('vendors/css/vendor.bundle.base.css')}}">
    <link rel="stylesheet" href="{{asset('vendors/font-awesome/css/font-awesome.min.css')}}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{asset('css/vertical-light/style.css')}}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('images/favicon.png')}}" />
  </head>
  <body>
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-stretch auth auth-img-bg">
          <div class="row flex-grow">
            <div class="col-lg-6 d-flex align-items-center justify-content-center" style="background: white;">
              <div class="auth-form-transparent text-left p-3">
                <div class="brand-logo" style="width:100px;">
                  <img src="{{asset('images/logo.jfif')}}" alt="logo" style="width:100%; height:100px; border-radius:50%; object-fit:cover;">
                </div>
                <h4>Bienvenido otra vez!</h4>
                <h6 class="font-weight-light">Ingresa tu correo y contraseña!</h6>
                <form class="pt-3" action="{{route('auth.check')}}" method="POST">
                    @csrf
                  <div class="form-group">
                    <label for="exampleInputEmail">Usuario</label>
                    <div class="input-group">
                      <div class="input-group-prepend bg-transparent">
                        <span class="input-group-text bg-transparent border-right-0">
                          <i class="mdi mdi-account-outline text-info"></i>
                        </span>
                      </div>
                      <input type="email" class="form-control form-control-sm border-left-0" id="email" name="email" placeholder="Username" >
                    </div>
                    @error('email')
                        <div class="alert alert-danger mt-2">
                            {{$message}}
                        </div>
                    @enderror
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword">Contraseña</label>
                    <div class="input-group">
                      <div class="input-group-prepend bg-transparent">
                        <span class="input-group-text bg-transparent border-right-0">
                          <i class="mdi mdi-lock-outline text-info"></i>
                        </span>
                      </div>
                      <input type="password" name="password" id="password" class="form-control form-control-sm border-left-0"  placeholder="Password">
                    </div>
                        @error('password')
                            <div class="alert alert-danger mt-2">
                                {{$message}}
                            </div>
                        @enderror
                  </div>
                  <div class="my-2 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                      <label class="form-check-label text-muted">
                        <input type="checkbox" class="form-check-input"> Recordar</label>
                    </div>
                    {{-- <a href="#" class="auth-link text-primary">Forgot password?</a> --}}
                  </div>
                  <div class="my-3 d-grid gap-2">
                    <button type="submit"
                        class="btn btn-block btn-lg font-weight-medium auth-form-btn"
                        style="background: linear-gradient(90deg, #001137 0%, #002954 100%); color: white; border: none;">
                        Ingresar
                    </button>                  
                  </div>
                  {{-- <div class="mb-2 d-flex">
                    <button type="button" class="btn btn-facebook auth-form-btn flex-grow me-1">
                      <i class="mdi mdi-facebook me-2"></i>Facebook </button>
                    <button type="button" class="btn btn-google auth-form-btn flex-grow ms-1">
                      <i class="mdi mdi-google me-2"></i>Google </button>
                  </div> --}}
                  {{-- <div class="text-center mt-4 font-weight-light"> Don't have an account? <a href="register-2.html" class="text-primary">Create</a>
                  </div> --}}
                </form>
              </div>
            </div>
            <div class="col-lg-6 login-half-bg d-flex flex-row">
              {{-- <p class="text-white font-weight-medium text-center flex-grow align-self-end">Copyright &copy; 2021 All rights reserved.</p> --}}
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{asset('vendors/js/vendor.bundle.base.js')}}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{asset('js/off-canvas.js')}}"></script>
    <script src="{{asset('js/hoverable-collapse.js')}}"></script>
    <script src="{{asset('js/misc.js')}}"></script>
    <script src="{{asset('js/settings.js')}}"></script>
    <script src="{{asset('js/todolist.js')}}"></script>
    <script src="{{asset('js/jquery.cookie.js')}}"></script>
    <!-- endinject -->
  </body>
</html>
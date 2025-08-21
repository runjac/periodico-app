@php
    $rol = Auth::user()->rol;
@endphp
<style>
    .nav-link {
        padding-left: 10px !important;
        padding-right: 10px !important;
        border-radius: 8px;
    }

    .nav-link:hover {
        background: #daecfa;
    }

    .sidebar .nav .nav-item {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
</style>
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="nav-profile-image">
                    <img src="{{ Auth::check() && Auth::user()->photo ? asset('images/usuarios/' . Auth::user()->photo) : asset('images/faces/face1.jpg') }}"
                        alt="profile" />
                    <span class="login-status online"></span>
                    <!--change to offline or busy as needed-->
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">{{ Auth::check() ? Auth::user()->name : 'user' }}</span>
                    <span class="text-secondary text-small">{{ Auth::check() ? Auth::user()->rol : 'usuario' }}</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.index') }}">
                <span class="menu-title">Inicio</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        {{-- <li class="nav-item sidebar-actions" style="margin-top: 0px !important;">
        <span class="nav-link">
          {{-- <div class="border-bottom" bis_skin_checked="1">
            <h6 class="font-weight-normal mb-3">Projects</h6>
          </div> 
          <div class="" bis_skin_checked="1">
            <div class="border-bottom" bis_skin_checked="1">
              <p class="text-secondary">Registros</p>
            </div>
           
          </div>
        </span>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.html">
          <span class="menu-title" style="color: #3e4b5b;">Productos</span>
          <i class="mdi mdi-package-variant menu-icon" style="color: rgba(187, 168, 191, 0.9607843137);"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.html">
          <span class="menu-title" style="color: #3e4b5b;">Usuarios</span>
          <i class="mdi mdi-account-circle menu-icon" style="color: rgba(187, 168, 191, 0.9607843137);"></i>
        </a>
      </li>

      
      <li class="nav-item sidebar-actions" style="margin-top: 0px !important;">
        <span class="nav-link">
          {{-- <div class="border-bottom" bis_skin_checked="1">
            <h6 class="font-weight-normal mb-3">Projects</h6>
          </div>
          <div class="" bis_skin_checked="1">
            <div class="border-bottom" bis_skin_checked="1">
              <p class="text-secondary">Consumo</p>
            </div>
           
          </div>
        </span>
      </li> --}}
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#products" aria-expanded="false"
                aria-controls="products">
                <span class="menu-title">Registros</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi mdi-border-color menu-icon"></i>
            </a>
            <div class="collapse" id="products" style="padding-right: 20px;">
                <ul class="nav flex-column sub-menu">
                    @if ($rol && tienePermiso($rol, 'Productos', 'mostrar'))
                        <li class="nav-item d-flex align-items-center justify-content-between">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Productos.index') }}">
                                <span>Productos</span>
                                <i class="mdi mdi-cube bg-i"
                                    style="color:rgba(187, 168, 191, 0.96); margin-left: 12px;"></i>
                            </a>
                        </li>
                    @endif
                    @if ($rol && tienePermiso($rol, 'Usuarios', 'mostrar'))
                        <li class="nav-item  d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Usuarios.index') }}">Usuarios <i class="mdi mdi-account-circle"
                                    style="color:rgba(187, 168, 191, 0.9607843137);"></i></a>
                        </li>
                    @endif
                    @if ($rol && tienePermiso($rol, 'Proveedor', 'mostrar'))
                        <li class="nav-item  d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Proveedores.index') }}">Proveedores <i class="mdi mdi-account-multiple"
                                    style="color:rgba(187, 168, 191, 0.9607843137);"></i></a>
                        </li>
                    @endif
                    @if ($rol && tienePermiso($rol, 'Clientes', 'mostrar'))
                        <li class="nav-item  d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Customer.index') }}">Clientes <i class="mdi mdi-account-group"
                                    style="color:rgba(187, 168, 191, 0.9607843137);"></i></a>
                        </li>
                    @endif
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
                <span class="menu-title">Control de Insumos</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-cart-arrow-down menu-icon"></i>
            </a>
            <div class="collapse" id="auth">
                <ul class="nav flex-column sub-menu">
                    @if ($rol && tienePermiso($rol, 'Control de Insumos', 'mostrar'))
                        <li class="nav-item  d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Controls.index') }}">
                                Insumo <i class="mdi mdi-package-variant"
                                    style="color:rgba(187, 168, 191, 0.9607843137);"></i>
                            </a>
                        </li>
                    @endif
                    @if ($rol && tienePermiso($rol, 'Stock', 'mostrar'))
                        <li class="nav-item  d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Stock.index') }}">Stock <i class="mdi mdi-server"
                                    style="color:rgba(187, 168, 191, 0.9607843137);"></i></a>
                        </li>
                    @endif


                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#egresos" aria-expanded="false" aria-controls="egresos">
                <span class="menu-title">Egresos</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-cash-plus menu-icon"></i>
            </a>
            <div class="collapse" id="egresos">
                <ul class="nav flex-column sub-menu">
                    @if ($rol && tienePermiso($rol, 'Egresos Productos', 'mostrar'))
                        <li class="nav-item  d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('PurchasedProduct.index') }}">Productos <i
                                    class="mdi mdi-package-variant"
                                    style="color:rgba(187, 168, 191, 0.9607843137);"></i></a>
                        </li>
                    @endif
                    @if ($rol && tienePermiso($rol, 'Egresos Otros', 'mostrar'))
                        <li class="nav-item  d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('PurchasedOther.index') }}">Otros <i class="mdi mdi-server"
                                    style="color:rgba(187, 168, 191, 0.9607843137);"></i></a>
                        </li>
                    @endif
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#ingresos" aria-expanded="false"
                aria-controls="ingresos">
                <span class="menu-title">Ingresos</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-cash-minus menu-icon"></i>
            </a>
            <div class="collapse" id="ingresos">
                <ul class="nav flex-column sub-menu">
                    {{-- <li class="nav-item d-flex align-items-center">
                        <a class="nav-link d-flex justify-content-between align-items-center w-100"
                            href="{{ route('ElectronicSales.index') }}">
                            Factura Electrónica <i class="mdi mdi-file-document-outline"
                                style="color:rgba(187, 168, 191, 0.96);"></i>
                        </a>
                    </li> --}}
                    @if ($rol && tienePermiso($rol, 'Ingresos', 'mostrar'))
                        <li class="nav-item d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('ManualSales.index') }}">
                                Venta Electrónica <i class="mdi mdi-file-document-outline"
                                    style="color:rgba(187, 168, 191, 0.96);"></i>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#reportes" aria-expanded="false"
                aria-controls="reportes">
                <span class="menu-title">Reportes</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-chart-areaspline menu-icon"></i>
            </a>
            <div class="collapse" id="reportes">
                <ul class="nav flex-column sub-menu">
                    @if ($rol && tienePermiso($rol, 'Control Diario', 'mostrar'))
                        <li class="nav-item d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Reports.diary') }}">
                                Control Diario
                                <i class="mdi mdi-calendar-multiselect" style="color:rgba(187, 168, 191, 0.96);"></i>
                            </a>
                        </li>
                    @endif
                    @if ($rol && tienePermiso($rol, 'Control General', 'mostrar'))
                        <li class="nav-item d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Reports.general') }}">
                                Control General
                                <i class="mdi mdi-chart-bar-stacked" style="color:rgba(187, 168, 191, 0.96);"></i>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#configuraciones" aria-expanded="false"
                aria-controls="configuraciones">
                <span class="menu-title">Configuraciones</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-cog menu-icon"></i>
            </a>
            <div class="collapse" id="configuraciones">
                <ul class="nav flex-column sub-menu">
                    @if ($rol && tienePermiso($rol, 'Perfil', 'mostrar'))
                        <li class="nav-item d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Profile.index') }}">
                                Perfil
                                <i class="mdi mdi-account-circle" style="color:rgba(187, 168, 191, 0.96);"></i>
                            </a>
                        </li>
                    @endif
                    @if ($rol && tienePermiso($rol, 'Permisos', 'mostrar'))
                        <li class="nav-item d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Permissions.index') }}">
                                Permisos de usuarios
                                <i class="mdi mdi-account-key" style="color:rgba(187, 168, 191, 0.96);"></i>
                            </a>
                        </li>
                    @endif
                    @if ($rol && tienePermiso($rol, 'Historial', 'mostrar'))
                        <li class="nav-item d-flex align-items-center">
                            <a class="nav-link d-flex justify-content-between align-items-center w-100"
                                href="{{ route('Processes.index') }}">
                                Historial de procesos
                                <i class="mdi mdi-history" style="color:rgba(187, 168, 191, 0.96);"></i>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </li>

    </ul>
</nav>

@php
    $rol = Auth::user()->rol ?? 'invitado';
@endphp

{{-- Ejemplo para mostrar solo a administradores --}}
@if ($rol === 'administrador')
    {{-- Menú de usuarios, configuraciones, permisos --}}
@endif

{{-- Ejemplo para asistentes y administradores --}}
@if (in_array($rol, ['administrador', 'asistente']))
    {{-- Menú de productos, proveedores, clientes, insumos, stock, egresos, ingresos, reportes --}}
@endif

{{-- Ejemplo para invitados --}}
@if ($rol === 'invitado')
    {{-- Solo menú básico, solo lectura --}}
@endif

<script>
$(document).ready(function() {
    // Abrir/cerrar submenús al hacer clic
    $('.nav-link[data-bs-toggle="collapse"]').on('click', function(e) {
        var target = $(this).attr('href');
        $(target).collapse('toggle');
    });

    // Opcional: abrir submenú al pasar el mouse (hover)
    $('.nav-link[data-bs-toggle="collapse"]').hover(function() {
        var target = $(this).attr('href');
        $(target).collapse('show');
    }, function() {
        var target = $(this).attr('href');
        $(target).collapse('hide');
    });
});
</script>
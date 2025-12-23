<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">
    
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu" data-widget="tree">
     
      <li>
        <a href="{{ url('Inicio') }}">
          <i class="fa fa-home"></i>
          <span>Inicio</span>
        </a>
      </li>

      @if(auth()->user()->rol == 'Administrador')

        <li>
          <a href="{{ url('Usuarios') }}">
            <i class="fa fa-users"></i>
            <span>Usuarios</span>
          </a>
        </li>

        <li>
          <a href="{{ url('Sucursales') }}">
            <i class="fa fa-building"></i>
            <span>Sucursales</span>
          </a>
        </li>

      @endif

      <li>
        <a href="{{ url('Categorias') }}">
          <i class="fa fa-th"></i>
          <span>Categorías</span>
        </a>
      </li>

      <li>
        <a href="{{ url('Productos') }}">
          <i class="fa fa-cubes"></i>
          <span>Productos</span>
        </a>
      </li>

      <li>
        <a href="{{ url('Clientes') }}">
          <i class="fa fa-user-plus"></i>
          <span>Clientes</span>
        </a>
      </li>

      <li>
        <a href="{{ url('Ventas') }}">
          <i class="fa fa-shopping-cart"></i>
          <span>Administrar Ventas</span>
        </a>
      </li>

      @if(auth()->user()->rol != 'Vendedor')
        <li>
          <a href="{{ url('Reportes') }}">
            <i class="fa fa-bar-chart"></i>
            <span>Reportes de Ventas</span>
          </a>
        </li>
      @endif

    </ul>
  </section>
  <!-- /.sidebar -->
</aside>
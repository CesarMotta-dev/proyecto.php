<?php
// inicio.php – Vista principal del CRUD
?>
<div class="container crud-inicio">

  <!-- Título principal -->
  <div class="card mb-4 text-center card-intro">
    <h2>Gestión de Usuarios — Abi Euroclean</h2>
    <p>
      Administra los clientes registrados en la lavandería:
      agrega nuevos usuarios, consulta la lista completa, búscalos por código
      o elimínalos cuando ya no sean necesarios.
    </p>
  </div>

  <!-- GRID de opciones -->
  <div class="row g-4">

    <!-- AGREGAR -->
    <div class="col-md-6">
      <div class="card p-4 shadow-sm card-opcion">
        <div class="card-opcion-icon icon-agregar">
          <i class="fa-solid fa-user-plus"></i>
        </div>
        <h4>Agregar Usuario</h4>
        <p>Registra un nuevo cliente con su código y nombre.</p>
        <button type="button"
                class="btn btn-primary w-100"
                onclick="cargarVista(event, 'agregar.php')">
          Ir al formulario
        </button>
      </div>
    </div>

    <!-- LISTAR -->
    <div class="col-md-6">
      <div class="card p-4 shadow-sm card-opcion">
        <div class="card-opcion-icon icon-listar">
          <i class="fa-solid fa-list"></i>
        </div>
        <h4>Lista de Usuarios</h4>
        <p>Muestra todos los clientes registrados en el sistema.</p>
        <button type="button"
                class="btn btn-outline-primary w-100"
                onclick="cargarVista(event, 'lista.php')">
          Ver listado
        </button>
      </div>
    </div>

    <!-- BUSCAR -->
    <div class="col-md-6">
      <div class="card p-4 shadow-sm card-opcion">
        <div class="card-opcion-icon icon-buscar">
          <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <h4>Buscar Usuario</h4>
        <p>Encuentra un cliente ingresando su código o nombre.</p>
        <button type="button"
                class="btn btn-outline-secondary w-100"
                onclick="cargarVista(event, 'buscar.php')">
          Buscar usuario
        </button>
      </div>
    </div>

    <!-- ELIMINAR -->
    <div class="col-md-6">
      <div class="card p-4 shadow-sm card-opcion">
        <div class="card-opcion-icon icon-eliminar">
          <i class="fa-solid fa-trash"></i>
        </div>
        <h4>Eliminar Usuario</h4>
        <p>Elimina un cliente del sistema usando su código.</p>
        <button type="button"
                class="btn btn-danger w-100"
                onclick="cargarVista(event, 'eliminar.php')">
          Eliminar cliente
        </button>
      </div>
    </div>

  </div><!-- row -->

</div><!-- container -->

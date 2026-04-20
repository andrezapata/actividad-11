<?php
session_start();
// Si la variable de sesión no existe (el usuario no se ha logueado)
if (!isset($_SESSION['usuario'])) {
    // Lo mandamos de patitas a la calle (al login)
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel ABC - Matrícula OnLine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles-dashboard.css">
</head>
<body>

<div class="containers">
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-graduation-cap"></i>
            <h2>SISTEMA DE MATRÍCULA</h2>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#" id="btnVerDashboard"><i class="fa-solid fa-house"></i> Dashboard</a></li>
                <li class="active"><a href="#" id="btnVerEstudiantes"><i class="fa-solid fa-user-graduate"></i> Estudiantes</a></li>
                <li><a href="#" id="btnVerAulas"><i class="fa-solid fa-chalkboard-user"></i> Aulas</a></li>
                <li><a href="#" id="btnVerCursos"><i class="fa-solid fa-book"></i> Cursos</a></li>
                <li><a href="#" id="btnVerMatriculas"><i class="fa-solid fa-file-contract"></i> Matrículas</a></li>
                <li><a href="#" id="btnVerPagos"><i class="fa-solid fa-money-bill-wave"></i> Pagos</a></li>
                <li><a href="#" id="btnConfig"><i class="fa-solid fa-gear"></i> Configuración</a></li>
                <li class="logout-container">
        <a href="php/logout.php" id="btnCerrarSesion" class="logout-link">
            <i class="fa-solid fa-right-from-bracket"></i> 
            <span>Cerrar Sesión</span>
        </a>
    </li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <h2>Panel de Administración</h2>
        </header>

        <div class="content-body">

            <!-- MÓDULO ESTUDIANTES -->
            <div id="moduloEstudiantes" class="modulo-seccion" style="display:none;">
                <div class="card table-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2>Estudiantes</h2>
                        <button id="btnNuevoRegistro" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Registrar Nuevo</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead id="cabeceraAlumnos">
                                <tr>
                                    <th>ID</th>
                                    <th>DNI</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Edad</th>
                                    <th>Género</th>
                                    <th>Dirección</th>
                                    <th>Correo</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody id="tablaAlumnos"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MÓDULO DASHBOARD -->
            <div id="moduloDashboard" class="modulo-seccion">
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background:#eff6ff;">
                            <i class="fas fa-users" style="color:#3b82f6;"></i>
                        </div>
                        <div class="kpi-info">
                            <label>Total alumnos</label>
                            <h2 id="totalEstudiantes">0</h2>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background:#f0fdf4;">
                            <i class="fas fa-school" style="color:#22c55e;"></i>
                        </div>
                        <div class="kpi-info">
                            <label>Aulas activas</label>
                            <h2 id="totalAulas">0</h2>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background:#fff7ed;">
                            <i class="fas fa-ticket" style="color:#f97316;"></i>
                        </div>
                        <div class="kpi-info">
                            <label>Vacantes disp.</label>
                            <h2 id="totalCursos">0</h2>
                        </div>
                    </div>
                </div>
                <div class="charts-grid mt-4">
                    <div class="card chart-card">
                        <div class="card-header"><h2>Alumnos por género</h2></div>
                        <div class="card-body"><canvas id="graficoGenero"></canvas></div>
                    </div>
                    <div class="card chart-card">
                        <div class="card-header"><h2>Vacantes por nivel educativo</h2></div>
                        <div class="card-body"><canvas id="graficoNiveles"></canvas></div>
                    </div>
                </div>
            </div>

            <!-- MÓDULO AULAS -->
            <div id="moduloAulas" class="modulo-seccion" style="display:none;">
                <div class="card table-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2>Gestión de Aulas</h2>
                        <button id="btnNuevaAula" class="btn btn-info text-white"><i class="fa-solid fa-plus"></i> Nueva Aula</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th><th>Nivel</th><th>Grado/Sección</th><th>Capacidad</th><th>Disponibles</th><th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaAulas"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        
            <!-- MÓDULO MATRÍCULA -->
<div id="moduloMatriculas" class="modulo-seccion" style="display:none;">
    <div class="card table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2>Matrículas</h2>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-5">
                    <label>Alumno</label>
                    <select id="selectAlumno" class="form-select"></select>
                </div>

                <div class="col-md-5">
                    <label>Curso</label>
                    <select id="selectCurso" class="form-select"></select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-success w-100" id="btnMatricular">
                        <i class="fa fa-save"></i> Matricular
                    </button>
                </div>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Alumno</th>
                        <th>Curso</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="tablaMatriculas"></tbody>
            </table>

        </div>
    </div>
</div>

            <!-- MÓDULO CURSOS -->
            <div id="moduloCursos" class="modulo-seccion" style="display:none;">
                <div class="card table-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2>Listado de Cursos</h2>
                        <button id="btnNuevoCurso" class="btn btn-warning text-white"><i class="fa-solid fa-book"></i> Agregar Curso</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th><th>Código</th><th>Nombre del Curso</th><th>Créditos</th><th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaCursos"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        <!-- MODULO PAGOS -->
<div id="seccionPagos" class="modulo-seccion" style="display:none;">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="fa fa-credit-card"></i> Gestión de Pagos</h4>
            <button class="btn btn-primary" onclick="abrirModalPago()">
                <i class="fa fa-plus"></i> Nuevo Pago
            </button>
        </div>
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Alumno</th>
                            <th>Monto</th>
                            <th>Concepto</th>
                            <th>Método</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaPagos">
                        <tr><td colspan="7" class="text-center">Cargando...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

        <div id="moduloConfiguracion" class="modulo-seccion" style="display:none;">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold"><i class="fa-solid fa-gears me-2 text-primary"></i>Configuración del Sistema</h2>
                <p class="text-muted">Administra tu cuenta y los parámetros generales de la institución.</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-primary fw-bold"><i class="fa-solid fa-user-shield me-2"></i>Mi Cuenta</h5>
                    </div>
                    <div class="card-body">
                        <form id="formMiCuenta">
                            <input type="hidden" name="opcion" value="10"> <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase">Usuario</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa fa-user"></i></span>
                                    <input type="text" class="form-control bg-light" value="admin" readonly>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase">Nueva Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                    <input type="password" name="new_pass" id="new_pass" class="form-control" placeholder="Dejar en blanco para no cambiar">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mt-2">
                                <i class="fa-solid fa-rotate me-2"></i>Actualizar Contraseña
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-7 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-success fw-bold"><i class="fa-solid fa-school me-2"></i>Datos Institucionales</h5>
                    </div>
                    <div class="card-body">
                        <form id="formParametros">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small text-uppercase">Año Académico</label>
                                    <input type="number" class="form-control" value="2026">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small text-uppercase">Estado Sistema</label>
                                    <select class="form-select">
                                        <option value="1">Matrículas Abiertas</option>
                                        <option value="0">Cerrado / Mantenimiento</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase">Nombre de la Institución</label>
                                <input type="text" class="form-control" value="Institución Educativa SENATI">
                            </div>
                            <button type="button" class="btn btn-success" onclick="Swal.fire('Guardado', 'Parámetros actualizados', 'success')">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar Ajustes
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
            
        </div>
    </main>
</div>

<!-- ===== MODAL ALUMNO ===== -->
<div id="modalAlumno" class="modal-overlay" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h5 id="tituloModal">Registrar Nuevo Estudiante</h5>
            <i class="fa-solid fa-xmark" id="cerrarModal" style="cursor:pointer;"></i>
        </div>
        <form id="formAlumno">
            <input type="hidden" id="id_alumno" name="id_alumno">
            <input type="hidden" id="opcion" name="opcion" value="1">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">DNI</label>
                    <input type="text" name="dni" id="dni" class="form-control" maxlength="8" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombres</label>
                    <input type="text" name="nombres" id="nombres" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control" required>
                </div>
            </div>

            <!--  CAMPOS NUEVOS -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Edad</label>
                    <input type="number" name="edad" id="edad" class="form-control" min="1" max="99" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Género</label>
                    <select name="genero" id="genero" class="form-select" required>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" id="direccion" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Celular</label>
                    <input type="text" name="celular" id="celular" class="form-control" maxlength="9" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre del Apoderado</label>
                    <input type="text" name="nombre_apoderado" id="nombre_apoderado" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Celular del Apoderado</label>
                    <input type="text" name="celular_apoderado" id="celular_apoderado" class="form-control" maxlength="9" required>
                </div>
            </div>
            <!-- FIN CAMPOS NUEVOS -->

            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" id="estado" class="form-select">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                    <option value="En Proceso">En Proceso</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnCancelar">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Estudiante</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL AULA ===== -->
<div id="modalAula" class="modal-overlay" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h5 id="tituloModalAula">Registrar Nueva Aula</h5>
            <i class="fa-solid fa-xmark" id="cerrarModalAula" style="cursor:pointer;"></i>
        </div>
        <form id="formAula">
            <input type="hidden" id="id_aula" name="id_aula">
            <input type="hidden" id="opcion_aula" name="opcion" value="1">
            <div class="mb-3">
                <label class="form-label">Nivel Académico</label>
                <select name="nivel" id="nivel" class="form-select" required>
                    <option value="Primaria">Primaria</option>
                    <option value="Secundaria">Secundaria</option>
                </select>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Grado</label>
                    <input type="number" name="grado" id="grado" class="form-control" placeholder="Ej: 1" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Sección</label>
                    <input type="text" name="seccion" id="seccion" class="form-control" placeholder="Ej: A" maxlength="1" required>
                </div>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Vacantes Totales</label>
                    <input type="number" name="vacantes_totales" id="vacantes_totales" class="form-control" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Vacantes Disponibles</label>
                    <input type="number" name="vacantes_disponibles" id="vacantes_disponibles" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnCancelarAula">Cancelar</button>
                <button type="submit" class="btn btn-info text-white">Guardar Aula</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL CURSO ===== -->
<div id="modalCurso" class="modal-overlay" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h5 id="tituloModalCurso">Registrar Nuevo Curso</h5>
            <i class="fa-solid fa-xmark" id="cerrarModalCurso" style="cursor:pointer;"></i>
        </div>
        <form id="formCurso">
            <input type="hidden" id="id_curso" name="id_curso">
            <input type="hidden" id="opcion_curso" name="opcion" value="1">
            <div class="mb-3">
                <label class="form-label">Asignar Aula (Grado/Sección)</label>
                <select name="id_aula" id="id_aula_select" class="form-select" required>
                    <option value="">Cargando aulas...</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Código del Curso</label>
                <input type="text" name="codigo_curso" id="codigo_curso" class="form-control" placeholder="Ej: MAT101" maxlength="6" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nombre del Curso</label>
                <input type="text" name="nom_curso" id="nom_curso" class="form-control" placeholder="Ej: Matemática I" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Créditos</label>
                <input type="number" name="credito" id="credito" class="form-control" min="1" max="10" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnCancelarCurso">Cancelar</button>
                <button type="submit" class="btn btn-warning text-white">Guardar Curso</button>
            </div>
        </form>
    </div>
</div>
<!-- ===== MODAL PAGO===== -->
<div id="modalPago" class="modal" style="display:none; position:fixed; top:0; left:0; 
     width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999;">
    <div class="modal-dialog" style="margin: 80px auto; max-width:500px;">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Registrar Pago</h5>
                <button type="button" class="btn-close btn-close-white" onclick="cerrarModalPago()"></button>
            </div>
            <div class="modal-body">
                <form id="formPago">
                    <div class="mb-3">
                        <label>Alumno</label>
                        <select id="selectAlumnoPago" name="ID_ALUMNO" class="form-control" required>
                            <option value="">Seleccione Alumno</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Monto (S/)</label>
                        <input type="number" name="MONTO" class="form-control" 
                               step="0.01" min="0" placeholder="0.00" required>
                    </div>
                    <div class="mb-3">
                        <label>Concepto</label>
                        <input type="text" name="CONCEPTO" class="form-control" 
                               placeholder="Ej: Pensión Abril" required>
                    </div>
                    <div class="mb-3">
                        <label>Método de Pago</label>
                        <select name="METODO_PAGO" class="form-control" required>
                            <option value="Efectivo">Efectivo</option>
                            <option value="Transferencia">Transferencia</option>
                            <option value="Tarjeta">Tarjeta</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" 
                                onclick="cerrarModalPago()">Cancelar</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/dashboard.js"></script>

</body>
</html>
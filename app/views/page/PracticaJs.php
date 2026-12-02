<?php
/**
 * Vista del módulo Práctica Personas.
 * Ejecuta la lógica del controlador antes de renderizar.
 */
require_once 'app/controllers/PracticaController.php';

$controller = new PracticaController();
$data       = $controller->handle();

$personas = $data['personas'];
$total    = $data['total'];
$errores  = $data['errores'];
$exito    = $data['exito'];
?>

<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>REGISTRO DE PERSONAS</h2>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errores as $e): ?>
                    <div><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($exito)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($exito) ?></div>
        <?php endif; ?>

        <!-- Formulario -->
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            Datos de la Persona
                            <small>Complete los campos y presione Agregar</small>
                        </h2>
                    </div>
                    <div class="body">
                        <form id="formPersona" method="POST" action="index.php?action=practica">
                            <input type="hidden" name="accion" value="agregar">
                            <div class="row clearfix">
                                <div class="col-md-4">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" name="cedula" class="form-control" required>
                                            <label class="form-label">Cédula</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" name="nombre" class="form-control" required>
                                            <label class="form-label">Nombre</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" name="apellido" class="form-control" required>
                                            <label class="form-label">Apellido</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="material-icons">add</i>
                                <span>AGREGAR</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            Listado de Personas
                            <small>Total: <?= $total ?></small>
                        </h2>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Cédula</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th style="width: 100px;">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($personas)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            <i>No hay personas registradas</i>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($personas as $i => $p): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= htmlspecialchars($p['cedula']) ?></td>
                                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                                            <td><?= htmlspecialchars($p['apellido']) ?></td>
                                            <td>
                                                <form method="POST"
                                                      action="index.php?action=practica&eliminar=<?= $i ?>"
                                                      style="display:inline;">
                                                    <button type="submit"
                                                            class="btn btn-danger btn-xs waves-effect"
                                                            onclick="return confirm('¿Eliminar este registro?');">
                                                        <i class="material-icons" style="font-size:16px;">delete</i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
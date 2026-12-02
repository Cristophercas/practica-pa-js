<?php
require_once 'app/core/BaseController.php';
require_once 'app/models/Practicamodel.php';

class PracticaController extends BaseController {

    private $model;

    public function __construct() {
        $this->model = new PracticaModel();
    }

    /**
     * Procesa POST (agregar) y GET (eliminar) antes de renderizar la vista.
     * Retorna los datos que la vista necesita mostrar.
     */
    public function handle() {
        $this->startSession();
        $errores = [];
        $exito   = '';

        // --- AGREGAR (POST) ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'agregar') {
            $cedula   = trim($_POST['cedula']   ?? '');
            $nombre   = trim($_POST['nombre']   ?? '');
            $apellido = trim($_POST['apellido'] ?? '');

            if ($cedula === '' || $nombre === '' || $apellido === '') {
                $errores[] = 'Todos los campos son obligatorios.';
            } else {
                $ok = $this->model->agregar(new Persona($cedula, $nombre, $apellido));
                if ($ok) {
                    // Patrón PRG: redirige para evitar reenvío del form al recargar
                    $this->redirect('index.php?action=practica&msg=ok');
                } else {
                    $errores[] = 'Ya existe una persona con esa cédula.';
                }
            }
        }

        // --- ELIMINAR (GET) ---
        if (isset($_GET['eliminar'])) {
            $this->model->eliminar((int)$_GET['eliminar']);
            $this->redirect('index.php?action=practica&msg=del');
        }

        // Mensajes flash desde la URL
        if (($_GET['msg'] ?? '') === 'ok')  $exito = 'Persona agregada correctamente.';
        if (($_GET['msg'] ?? '') === 'del') $exito = 'Persona eliminada correctamente.';

        return [
            'personas' => $this->model->obtenerTodas(),
            'total'    => $this->model->total(),
            'errores'  => $errores,
            'exito'    => $exito
        ];
    }

    // Compatibilidad (por si algo llama a index())
    public function index() {
        return $this->handle();
    }
}
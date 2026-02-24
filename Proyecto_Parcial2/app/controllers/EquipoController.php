<?php
require_once __DIR__ . '/../models/Equipo.php';

class EquipoController {
    public function index() {
        $equipoModel = new Equipo();
        $stmt = $equipoModel->leerTodos();
        $equipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../views/index.php';
    }

    public function guardar() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Validación Backend (PHP)
            if (!empty($_POST['marca']) && !empty($_POST['modelo']) && isset($_POST['precio']) && isset($_POST['stock'])) {
                
                $marca = trim($_POST['marca']);
                $modelo = trim($_POST['modelo']);
                $precio = floatval($_POST['precio']);
                $stock = intval($_POST['stock']);

                if ($precio >= 0 && $stock >= 0) {
                    $equipoModel = new Equipo();
                    $equipoModel->crear($marca, $modelo, $precio, $stock);
                }
            }
            header("Location: index.php");
        }
    }

    public function eliminar() {
        if (isset($_GET['id'])) {
            $equipoModel = new Equipo();
            $equipoModel->eliminar($_GET['id']);
        }
        header("Location: index.php");
    }

    // Cargar la vista de edición con los datos actuales
    public function editar() {
        if (isset($_GET['id'])) {
            $equipoModel = new Equipo();
            $equipo = $equipoModel->leerUno($_GET['id']);
            if ($equipo) {
                require_once __DIR__ . '/../views/editar.php';
                return;
            }
        }
        header("Location: index.php");
    }

    // Procesar el formulario de actualización
    public function actualizar() {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
            $id = $_POST['id'];
            $marca = trim($_POST['marca']);
            $modelo = trim($_POST['modelo']);
            $precio = floatval($_POST['precio']);
            $stock = intval($_POST['stock']);

            if (!empty($marca) && !empty($modelo) && $precio >= 0 && $stock >= 0) {
                $equipoModel = new Equipo();
                $equipoModel->actualizar($id, $marca, $modelo, $precio, $stock);
            }
        }
        header("Location: index.php");
    }
}
?>
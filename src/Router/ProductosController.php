<?php
namespace App\Router;

use App\Modelo\mod_db;
use App\Modelo\FormValidator;
use App\Modelo\ObjProductos;

class ProductosController {

    private $db;
    private $conn;
    private $misDatos;
    private $myProducto;

    public function __construct() {
        $this->db = new mod_db();
        $this->conn = $this->db->getConexion();
        $this->misDatos = new FormValidator();
        $this->myProducto = new ObjProductos($this->db);
    }

    // [GET] Listar productos
    public function index() {
        $resultados = $this->myProducto->AllProducts();
        
        if (count($resultados) > 0) {
            $product_arr = [];
            
            foreach ($resultados as $row) {
                $product_arr[] = [
                    "id"       => $row["id"],
                    "producto" => $row["producto"],
                    "precio"   => (float)$row["precio"],
                    "cantidad" => (int)$row["cantidad"],
                    "codigo"   => $row["codigo"]
                ];
            }
            
            http_response_code(200);
            echo json_encode([
                "total" => count($product_arr),
                "data"  => $product_arr
            ]);
        } else {
            http_response_code(200);
            echo json_encode([
                "total" => 0,
                "message" => "No se encontraron registros de productos.",
                "data" => []
            ]);
        }
    }

    // [POST] Crear producto
    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (is_null($data)) {
            http_response_code(400);
            echo json_encode(["message" => "Cuerpo de solicitud JSON vacío o inválido."]);
            exit;
        }

        $this->misDatos->enviarDatos($data);
        $this->misDatos->setRequiredFields(['codigo', 'producto', 'precio', 'cantidad']);
        $this->misDatos->validate();

        if ($this->misDatos->getError()) {
            http_response_code(400);
            echo json_encode([
                "message" => "Los datos contienen errores de validación", 
                "errores" => $this->misDatos->getErrorArray()
            ]);
        } else {
            $this->myProducto->DatosRequeridos($data);

            if ($this->myProducto->registrarProductos()) {
                http_response_code(201); 
                echo json_encode(["message" => "Producto creado exitosamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Error interno. No se pudo registrar el producto."]);
            }
        }
    }

    // [PUT] Actualizar producto
    public function update() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(["message" => "Falta especificar el ID del producto en los parámetros (?id=X)."]);
            exit;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (is_null($data)) {
            http_response_code(400);
            echo json_encode(["message" => "Cuerpo de solicitud JSON inválido."]);
            exit;
        }

        $this->misDatos->enviarDatos($data);
        $this->misDatos->setRequiredFields(['codigo', 'producto', 'precio', 'cantidad']);
        $this->misDatos->validate();

        if ($this->misDatos->getError()) {
            http_response_code(400);
            echo json_encode([
                "message" => "Los datos de actualización contienen errores", 
                "errores" => $this->misDatos->getErrorArray()
            ]);
        } else {
            $this->myProducto->setId($id);
            $this->myProducto->DatosRequeridos($data);

            if ($this->myProducto->actualizarProducto()) {
                http_response_code(200);
                echo json_encode(["message" => "Producto modificado exitosamente."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "No se pudo actualizar el producto. Verifique el ID."]);
            }
        }
    }

    // [DELETE] Eliminar producto
    public function destroy() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(["message" => "Falta especificar el ID del producto a eliminar."]);
            exit;
        }

        $this->myProducto->setId($id);

        if ($this->myProducto->eliminarProducto()) {
            http_response_code(200);
            echo json_encode(["message" => "Producto eliminado exitosamente."]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Error al intentar eliminar el producto."]);
        }
    }
}
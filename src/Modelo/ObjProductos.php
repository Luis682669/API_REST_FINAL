<?php
namespace App\Modelo;

class ObjProductos { 
    
    private $idp; 
    private $Codigo;
    private $Producto;
    private $Precio;
    private $Cantidad;
    private $pdo; 

    public function __construct($pdo) { 
        $this->pdo = $pdo;
    }

    public function setId($id) {
        $this->idp = $id;
    }

    public function DatosRequeridos(array $datos) {
        $this->Codigo = SanitizarEntrada::limpiarXSS($datos["codigo"] ?? '');
        $productoLimpio = SanitizarEntrada::limpiarXSS($datos["producto"] ?? '');
        $this->Producto = SanitizarEntrada::TipoTitulo($productoLimpio);
        $this->Precio = $datos["precio"] ?? 0.00;
        $this->Cantidad = $datos["cantidad"] ?? 0;
    }

    public function registrarProductos() { 
        $data = [
            "codigo" => $this->Codigo,
            "producto" => $this->Producto,
            "precio" => $this->Precio,
            "cantidad" => $this->Cantidad
        ];
        return $this->pdo->insertSeguro("productos", $data);
    }

    public function AllProducts() { 
        return $this->pdo->Arreglos("SELECT * FROM productos");
    }

    public function actualizarProducto() {
        $dataActualizar = [
            "codigo" => $this->Codigo,
            "producto" => $this->Producto,
            "precio" => $this->Precio,
            "cantidad" => $this->Cantidad
        ];
        return $this->pdo->updateSeguro("productos", $dataActualizar, ["id" => $this->idp]);
    }

    public function eliminarProducto() {
        $sql = "DELETE FROM productos WHERE id = :id";
        try {
            $conexionReal = $this->pdo->getConexion();
            $stmt = $conexionReal->prepare($sql);
            $stmt->bindValue(':id', $this->idp, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            return false;
        }
    }
}
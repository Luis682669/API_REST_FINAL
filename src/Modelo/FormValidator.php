<?php
namespace App\Modelo;

class FormValidator {
    private $data = [];
    private $requiredFields = [];
    private $arrayErrores = [];
    private $banderaError = false;

    public function enviarDatos($postData) {
        $this->data = $postData ?? [];
    }

    public function setRequiredFields(array $fields) {
        $this->requiredFields = $fields;
    }

    public function validate() {
        $this->validateRequiredFields();
        $this->validateNumerics(['precio', 'cantidad']);
    }

    private function validateRequiredFields() {
        foreach ($this->requiredFields as $field) {
            if (!isset($this->data[$field]) || is_null($this->data[$field]) || $this->data[$field] === "") {
                $this->arrayErrores[$field] = "El campo '{$field}' es obligatorio.";
                $this->banderaError = true;
            }
        }
    }

    private function validateNumerics(array $fields) {
        foreach ($fields as $field) {
            if (isset($this->data[$field]) && $this->data[$field] !== "") {
                if (!is_numeric($this->data[$field]) || $this->data[$field] < 0) {
                    $this->arrayErrores[$field] = "El campo '{$field}' debe ser un valor numérico positivo.";
                    $this->banderaError = true;
                }
            }
        }
    }

    public function getError(): bool {
        return $this->banderaError;
    }

    public function getErrorArray(): array {
        return $this->arrayErrores;
    }
}
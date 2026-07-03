<?php

require_once "Empleado.php";

/**
 * clase que representa a un empleado del tipo Comercial.
 *
 * @author Arabela
 */
class Comercial extends Empleado {

    /**
     * comisión del comercial.
     *
     * @var float
     */
    private float $comision;

    /**
     * constructor del comercial.
     *
     * @param string $nombre
     * @param int $edad
     * @param float $salario
     * @param float $comision
     */
    public function __construct(string $nombre, int $edad, float $salario, float $comision) {
        parent::__construct($nombre, $edad, $salario);
        $this->comision = $comision;
    }

    /**
     * aplica el plus si cumple las condiciones:
     * - Edad mayor a 30
     * - Comisión mayor a 200
     *
     * @return void
     */
    public function plus(): void {
        if ($this->edad > 30 && $this->comision > 200) {
            $this->salario += self::PLUS;
        }
    }

    /**
     * muestra los datos del comercial.
     *
     * @return void
     */
    public function mostrarDatos(): void {
        parent::mostrarDatos();
        echo "Comisión: $this->comision<br><br>";
    }
}

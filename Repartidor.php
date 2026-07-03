<?php

require_once "Empleado.php";

/**
 * clase que representa a un empleado del tipo Repartidor.
 *
 * @author Arabela
 */
class Repartidor extends Empleado {

    /**
     * Zona donde reparte el empleado.
     *
     * @var string
     */
    private string $zona;

    /**
     * constructor del repartidor.
     *
     * @param string $nombre
     * @param int $edad
     * @param float $salario
     * @param string $zona
     */
    public function __construct(string $nombre, int $edad, float $salario, string $zona) {
        parent::__construct($nombre, $edad, $salario);
        $this->zona = $zona;
    }

    /**
     * aplica el PLUS si cumple las condiciones:
     * - Edad menor a 25
     * - Zona igual a "zona 3"
     *
     * @return void
     */
    public function plus(): void {
        if ($this->edad < 25 && $this->zona === "zona 3") {
            $this->salario += self::PLUS;
        }
    }

    /**
     * muestra los datos del repartidor.
     *
     * @return void
     */
    public function mostrarDatos(): void {
        parent::mostrarDatos();
        echo "Zona: $this->zona<br><br>";
    }
}

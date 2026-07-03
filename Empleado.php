<?php
/**
 * clase abstracta empleado general
 * no puede generar un objeto directamente
 * 
 * @author Anka
 */
abstract class Empleado {

    /**
     * nombre del empleado
     * @var string
     */
    protected string $nombre;

    /**
     * edad del empleado
     * @var int
     */
    protected int $edad;

    /**
     * salario del empleado 
     * @var float
     */
    protected float $salario;

    /** cantidad del plus salarial
     * 
     * @var int
     */
    public const PLUS = 300;

    /**
     * constructor del empleado
     * 
     * @param string $nombre
     * @param int $edad
     * @param float $salario
     */
    public function __construct(string $nombre, int $edad, float $salario) {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->salario = $salario;
    }

    /**
     * obtener el nombre del empleado
     * @return string
     */
    public function getNombre(): string {
        return $this->nombre;
    }

    
    /**
     * obtener la edad del empleado
     * @return int
     */
    public function getEdad(): int {
        return $this->edad;
    }
    /**
     * obtener el salario del empleado
     * @return float
     */
    public function getSalario(): float {
        return $this->salario;
    }

    /**
     * obtener el nuevo salario
     * @param float $salario
     * @return void
     */
    public function setSalario(float $salario): void {
        $this->salario = $salario;
    }
/**
     * mostrar los datos del empleado
     * @return void
     */
    public function mostrarDatos(): void {
        echo "Nombre: $this->nombre<br>";
        echo "Edad: $this->edad<br>";
        echo "Salario: $this->salario<br>";
    }

    /**
     * método abstracto que aplica el plus según el tipo de empleado
     * @return void
     */
    abstract public function plus(): void;
}

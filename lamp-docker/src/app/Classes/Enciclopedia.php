<?php
declare(strict_types=1);

namespace App\Classes;

class Enciclopedia extends MaterialBiblioteca
{
    private int $tomo;
    private string $nombre;

    //Supongamos que hay funciones get y set

    public function tipoMaterial(): string
    {
        return 'Enciclopedia';
    }

    public function mostrarFicha(): string
    {
        return parent::mostrarFicha() . ', tomo: ' . $this->tomo . ', nombre: ' . $this->nombre;
    }

    public function resumen(): string
    {
        return parent::resumen();
    }

    public function __construct(
        string $titulo,
        string $autor,
        ?int $anio,
        int $tomo,
        string $nombre,
        bool $disponible = false,
        int $id = 0,
    ) {
        parent::__construct($titulo, $autor, $anio, $disponible, $id);
        $this->tomo = $tomo;
        $this->nombre = $nombre;
    }
}

?>
<?php 
namespace Model;

class Paquete extends activeRecord {
    protected static $tabla = 'paquetes';
    protected static $columnasDB = ['id', 'nombre'];

    public $id;
    public $nombre;
}
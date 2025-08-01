<?php

namespace Controllers;

use Classes\Paginacion;
use Model\Ponente;
use MVC\Router;
use Intervention\Image\ImageManager as Image;
use Intervention\Image\Drivers\Gd\Driver;

class PonentesController {
    
    public static function index(Router $router) {
        
        if(!is_admin()){
            header('location: /login');
        }

        $pagina_actual = $_GET['page'];
        $pagina_actual = filter_var($pagina_actual, FILTER_VALIDATE_INT);

        if (!$pagina_actual || $pagina_actual < 1) {
            header('location: /admin/ponentes?page=1');
        }
        $registros_por_pagina = 10;
        $total = Ponente::total();
        $paginacion = new Paginacion($pagina_actual, $registros_por_pagina, $total);

        if($paginacion->total_paginas() < $pagina_actual) {
            header('Location: /admin/ponentes?page=1');
        }

        $ponentes = Ponente::paginar($registros_por_pagina, $paginacion->offset());

        $router->render('admin/ponentes/index' , [
            'titulo' => 'Ponentes / Conferencias',
            'ponentes' => $ponentes,
            'paginacion' => $paginacion->paginacion()
        ]);
    }

public static function crear(Router $router) {
        if(!is_admin()){
            header('location: /login');
        }

    $alertas = [];
    $ponente = new Ponente;


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         if(!is_admin()){
            header('location: /login');
        }

        // validar que exista una imagen
        if (!empty($_FILES['imagen']['tmp_name'])) {

            $carpeta_imagenes = __DIR__ . '/../public/img/speakers';

            if (!is_dir($carpeta_imagenes)) {
                mkdir($carpeta_imagenes, 0755, true);
            }

            $manager = new Image(new Driver());
            $imagen_png = $manager->read($_FILES['imagen']['tmp_name'])
                                  ->contain(800, 800)
                                  ->encodeByExtension('png', 80);

            $imagen_webp = $manager->read($_FILES['imagen']['tmp_name'])
                                   ->contain(800, 800)
                                   ->encodeByExtension('webp', 80);

            $nombre_imagen = md5(uniqid(rand(), true));

            // Guardar el nombre en el POST
            $_POST['imagen'] = $nombre_imagen;

            // Guardar las imágenes físicamente
            $imagen_png->save($carpeta_imagenes . '/' . $nombre_imagen . '.png');
            $imagen_webp->save($carpeta_imagenes . '/' . $nombre_imagen . '.webp');
        } else {
            $alertas['imagen'][] = 'La imagen es obligatoria.';
        }

        $_POST['redes'] = json_encode($_POST['redes'], JSON_UNESCAPED_SLASHES);        
        $ponente->sincronizar($_POST);

        $alertas = $ponente->validar();

        if (empty($alertas)) {
            $resultado = $ponente->guardar();

            if ($resultado) {
                header('location: /admin/ponentes');
                exit;
            }
        }
    }

    $router->render('admin/ponentes/crear' , [
        'titulo' => 'Registrar Ponente',
        'alertas' => $alertas,
        'ponente' => $ponente,
        'redes' => json_decode($ponente->redes)

    ]);
}

public static function editar(Router $router) {
        if(!is_admin()){
            header('location: /login');
        }
    $alertas = [];

    // Validar el ID
    $id = $_GET['id'] ?? null;
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if(!$id) {
        header('Location: /admin/ponentes');
        exit;
    }

    // Obtener ponente a Editar
    $ponente = Ponente::find($id);

    if(!$ponente) {
        header('Location: /admin/ponentes');
        exit;
    }

    $ponente->imagen_actual = $ponente->imagen;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_admin()){
            header('location: /login');
            }
        if (!empty($_FILES['imagen']['tmp_name'])) {
            $carpeta_imagenes = __DIR__ . '/../public/img/speakers';

            if (!is_dir($carpeta_imagenes)) {
                mkdir($carpeta_imagenes, 0755, true);
            }

            $manager = new Image(new Driver());
            $imagen_png = $manager->read($_FILES['imagen']['tmp_name'])
                                  ->contain(800, 800)
                                  ->encodeByExtension('png', 80);

            $imagen_webp = $manager->read($_FILES['imagen']['tmp_name'])
                                   ->contain(800, 800)
                                   ->encodeByExtension('webp', 80);

            $nombre_imagen = md5(uniqid(rand(), true));
            $_POST['imagen'] = $nombre_imagen;
        } else {
            $_POST['imagen'] = $ponente->imagen_actual;
        }

        $_POST['redes'] = json_encode($_POST['redes'], JSON_UNESCAPED_SLASHES);        
        $ponente->sincronizar($_POST);

        $alertas = $ponente->validar();

        if (empty($alertas)) {
            if (isset($nombre_imagen)) {
                $imagen_png->save($carpeta_imagenes . '/' . $nombre_imagen . '.png');
                $imagen_webp->save($carpeta_imagenes . '/' . $nombre_imagen . '.webp');
            }

            $resultado = $ponente->guardar();

            if ($resultado) {
                header('location:/admin/ponentes');
                exit;
            }
        }
    }


    // 🔁 SIEMPRE RENDERIZA LA VISTA AL FINAL
    $router->render('admin/ponentes/editar' , [
        'titulo' => 'Actualizar Ponente',
        'alertas' => $alertas,
        'ponente' => $ponente ?? null,
        'redes' => json_decode($ponente->redes)
    ]);
}
    public static function eliminar() {
 
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_admin()){
            header('location: /login');
            }
            $id = $_POST['id'];
            $ponente = Ponente::find($id);
            if(!isset($ponente) ) {
                header('Location: /admin/ponentes');
            }
            $resultado = $ponente->eliminar();
            if($resultado) {
                header('Location: /admin/ponentes');
            }
        }

    }
}
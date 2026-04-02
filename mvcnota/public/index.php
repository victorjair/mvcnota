<?php
/**
 * Front Controller — Punto de entrada único de la aplicación.
 * Todas las peticiones pasan por aquí gracias al .htaccess.
 */

define('ROOT', dirname(__DIR__));

require ROOT . '/core/Router.php';
require ROOT . '/core/Controller.php';
require ROOT . '/config/app.php';

$router = new Router();

// ── Rutas ────────────────────────────────────────────────
$router->get('/',                       'HomeController@index');

// Nota Técnica
$router->get('/nota',                   'NotaController@form');
$router->post('/nota/generar',          'NotaController@generar');

// Exportar
$router->get('/exportar/nota-cp',       'ExportarController@formNotaCP');
$router->post('/exportar/nota-cp',      'ExportarController@exportarNotaCP');

$router->get('/exportar/nota-sp',       'ExportarController@formNotaSP');
$router->post('/exportar/nota-sp',      'ExportarController@exportarNotaSP');

$router->get('/exportar/origen',        'ExportarController@formOrigen');
$router->post('/exportar/origen',       'ExportarController@exportarOrigen');

$router->get('/exportar/netos',         'ExportarController@formNetos');
$router->post('/exportar/netos',        'ExportarController@exportarNetos');

$router->get('/exportar/plantilla',     'ExportarController@formPlantilla');
$router->post('/exportar/plantilla',    'ExportarController@exportarPlantilla');

$router->get('/exportar/plantilla-per', 'ExportarController@formPlantillaPer');
$router->post('/exportar/plantilla-per','ExportarController@exportarPlantillaPer');

$router->get('/exportar/caratula',      'ExportarController@formCaratula');
$router->post('/exportar/caratula',     'ExportarController@exportarCaratula');

$router->get('/exportar/validacion',    'ExportarController@formValidacion');
$router->post('/exportar/validacion',   'ExportarController@exportarValidacion');

$router->get('/exportar/issste',        'ExportarController@formIssste');
$router->post('/exportar/issste',       'ExportarController@exportarIssste');

$router->get('/exportar/isr',           'ExportarController@formIsr');
$router->post('/exportar/isr',          'ExportarController@exportarIsr');

// Importar
$router->get('/importar',               'ImportarController@form');
$router->post('/importar/procesar',     'ImportarController@procesar');

// ── Despacho ─────────────────────────────────────────────
$router->dispatch();

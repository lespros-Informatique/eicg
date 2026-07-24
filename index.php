<?php
// if (session_status() === PHP_SESSION_NONE) {
    session_name("APP178674846_SESSION");
    session_start();

// }
// Charger le fichier de configuration une fois en ligne

// declare(strict_types=1);
// include 'config-production.php';
// include 'config-production-user.php';

// Activer le rapport d'erreurs (en développement uniquement)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

require __DIR__ . '/vendor/autoload.php';

use App\Controllers\Controller;
use App\Controllers\ControllerException;
use App\Controllers\ControllerMailer;
use App\Controllers\ControllerPrinter;
use App\Core\Router;
use Phroute\Phroute\Dispatcher;




$path = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);

$title = "";

$router = new Router();

/**
 * ************************************************
 * SECTION FILTER ROUTES 
 * ************************************************
 */

/* filter  for all routes*/
// $router->filter('auth', [RouteMiddleWare::class, 'requireAuth']);


/**
 * ************************************************
 * FIN SECTION FILTER ROUTES 
 * ************************************************
 */


// MAIN GROUP A NE PAS TOUCHE
// $router->group(['before' => '','prefix' => ''], function($router){ //online
$router->group(['before' => '','prefix' => 'eicg'], function($router){ //local

/**
 * ************************************************
 * SECTION ROUTE MAIL 
 * ************************************************
 */


$router->group(['before' => '','prefix' => '/email'], function($router){
    
    // $router->get('/',[ControllerMailer::class, 'acueil'],['before' => 'auth']);
});

/**
 * ************************************************
 * FIN SECTION ROUTE MAIL 
 * ************************************************
 */



/**²
 * ************************************************
 * SECTION ROUTE PRINTER 
 * ************************************************
 */

 $router->group(['before' => '','prefix' => '/print'], function($router){
    
    // $router->get('/{file}',[ControllerPrinter::class, 'print']);
    // $router->get('/download',[ControllerPrinter::class, 'download']);
    // $router->get('/save',[ControllerPrinter::class, 'acueil']);
});


    // $router->get('print/facture/{code}',[ControllerPrinter::class, 'printFacture']);

    // $router->get('print/liste-client/{periode}',[ControllerPrinter::class, 'printListeClient']);

    

/**
 * ************************************************
 * FIN SECTION ROUTE PRINTER
 * ************************************************
 */



/**
  * ************************************************
  * Routes D'ACTIVES
  * ************************************************
  */
  
$router->get('/',[Controller::class, 'index']);
    $router->get('/about',[Controller::class, 'about']);
    $router->get('/contact',[Controller::class, 'contact']);
    $router->get('/inscription',[Controller::class, 'inscription']);
    $router->get('/espace',[Controller::class, 'espace']);
    $router->get('/espace/dashboard',[Controller::class, 'espaceDashboard']);
    $router->get('/cabinet',[Controller::class, 'cabinet']);
    $router->get('/galerie',[Controller::class, 'galerie']);
    $router->get('/galerie/{code}',[Controller::class, 'galerieDetail']);
    $router->post('/espace/search',[Controller::class, 'searchEspace']);


  /**
  * ************************************************
  * Routes D'ACTIVES FIN
  * ************************************************
  */






/**
 * Page for test
 */
    $router->get('test',function(){
        echo "test";
    });



/**
 * Page not found
 */
$router->get('page-not-found',[ControllerException::class, 'notFound']);

  /**
 * ************************************************
 *  FIN Routes SECTION  AUTRES
 * ************************************************
 */

});



$dispatcher = new Dispatcher($router->getData());
$response = $dispatcher->dispatch($_SERVER['REQUEST_METHOD'],$path);

echo $response;

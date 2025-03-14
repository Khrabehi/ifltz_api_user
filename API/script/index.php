<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Authorization, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Allow-Origin");
header("Access-Control-Allow-Methods: GET, POST");

use Config\DatabaseScript;
use ExceptionHandle\HttpNotFoundError;
use ExceptionHandle\PDOError;
use ExceptionHandle\TypeErrorParameters;
use Gateway\GatewayUser;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require './Config/vendor/autoload.php';

/**
 * Instantiate App
 */
$app = AppFactory::create();

// Add Routing Middleware
$app->addRoutingMiddleware();

/**
 * Add Error Handling Middleware
 *
 * @param bool $displayErrorDetails -> Should be set to false in production
 * @param bool $logErrors -> Parameter is passed to the default ErrorHandler
 * @param bool $logErrorDetails -> Display error details in error log
 */
$errorMiddleware = $app->addErrorMiddleware(true, true, true);

/**
 * Add a route for the API
 */
$app->get('/', function (Request $request) {
    throw new HttpNotFoundError($request);
});


$app->get('/getAllUsers', function(Request $request, Response $response){
    try{
        $response->getBody()->write(json_encode((new GatewayUser)->getAllUsers(), JSON_UNESCAPED_UNICODE));
    }catch (PDOException $e){
        throw new PDOError($request,$e->getMessage(),$e);
    }
    return $response->withHeader('Access-Control-Allow-Origin','*')
                    ->withHeader('Content-type', 'application/json')
                    ->withStatus(200);

});

$app->post('/userForId', function(Request $request, Response $response) {
    $args = json_decode($request->getBody(), true);
    if (empty($args['id']) || empty($args['pseudo']) || empty($args['idComputer'])) {
        throw new TypeErrorParameters($request);
    }

    try {
        $response->getBody()->write(json_encode((new GatewayUser)->getUserById($args['id'], $args['pseudo'], $args['idComputer']), JSON_UNESCAPED_UNICODE));
    } catch (PDOException $e) {
        throw new PDOError($request, $e->getMessage(), $e);
    }

    return $response->withHeader('Access-Control-Allow-Origin', '*')
        ->withHeader('Content-type', 'application/json')
        ->withStatus(200);
});

$app->post('/userConnection', function(Request $request, Response $response){
    $args = json_decode($request->getBody(), true);
    if (empty($args['pseudo']) || empty($args['password']) || empty($args['idComputer'])){
        throw new TypeErrorParameters($request);
    }
    try{
        $response->getBody()->write(json_encode((new GatewayUser)->getUserPassword($args['pseudo'],$args['password'],$args['idComputer']),JSON_UNESCAPED_UNICODE));
    }catch (PDOException $e){
        throw new PDOError($request,$e->getMessage(),$e);
    }
    return $response->withHeader('Access-Control-Allow-Origin','*')
                    ->withHeader('Content-type', 'application/json')
                    ->withStatus(200);
});

$app->post('/addUser', function(Request $request, Response $response) {
    $args = json_decode($request->getBody(), true);
    if (empty($args['email']) || empty($args['pseudo']) || empty($args['password'])) {
        throw new TypeErrorParameters($request);
    }
    try {
        $tmp = (new GatewayUser)->addUser($args['email'], $args['pseudo'], $args['password']);
        if ($tmp == 475) {
            $response->getBody()->write("pseudo already use");
        } else if ($tmp == 476) {
            $response->getBody()->write("email already use");
        } else {
            $response->getBody()->write("OK");
        }
    } catch (PDOException $e) {
        throw new PDOError($request, $e->getMessage(), $e);
    }
    return $response->withHeader('Access-Control-Allow-Origin','*')
                    ->withStatus(200);
});

$app->post('/disconnected',function(Request $request, Response $response){
    $args = json_decode($request->getBody(), true);
    if (empty($args['pseudo'])){
        throw new TypeErrorParameters($request);
    }
    try{
        $response->getBody()->write((new GatewayUser)->disconnected($args['pseudo']));
    }catch (PDOException $e){
        throw new PDOError($request,$e->getMessage(),$e);
    }
    return $response->withHeader('Access-Control-Allow-Origin','*')
                    ->withStatus(200);
});
/*
$app->get('/database',function(Request $request, Response $response){
    try{
        (new DatabaseScript())->executeScript();
        $response->getBody()->write("Database script executed successfully");
    }catch (PDOException $e){
        throw new PDOError($request,$e->getMessage(),$e);
    }
    return $response->withHeader('Access-Control-Allow-Origin','*')
        ->withStatus(200);
});
 */

// Run app
$app->run();

<?php

/* ------------------------------------------------------------------------------------------------------------------ */

class Router
{
  public array $routes = [
    'GET' => [],
    'POST' => []
    /* - $THIS->ROUTES['GET']['PRODUCTS'] = 'PRODUCTCONTROLLER@INDEX' - */
    /* - $THIS->ROUTES['GET']['PRODUCTS/CREATE'] = 'PRODUCTCONTROLLER@CREATE' - */
    /* - $THIS->ROUTES['POST']['PRODUCTS/STORE'] = 'PRODUCTCONTROLLER@STORE' - */
  ];
  public static function load($file): static
  {
    $router = new static;
    /* - CREATES ROUTER OBJECT WITHIN ROUTER CLASS - */
    require $file;
    /* - IMPORTS 'ROUTES/WEB.PHP' - */
    return $router;
    /* - RETURNS ROUTER OBJECT TO INDEX.PHP - */
  }
  public function get($uri, $controller): void
  {
    $this->routes['GET'][$uri] = $controller;
    /* - STORES ALL GET-REQUEST CONTROLLER-ACTIONS - */
    /* - CONTROLLER@INDEX, CONTROLLER@CREATE, CONTROLLER@EDIT - */
  }
  public function post($uri, $controller): void
  {
    $this->routes['POST'][$uri] = $controller;
    /* - STORES ALL POST-REQUEST CONTROLLER-ACTIONS - */
    /* - CONTROLLER@STORE, CONTROLLER@UPDATE, CONTROLLER@DESTROY - */
  }
  public function direct($uri, $requestType)
  {
    if (array_key_exists($uri, $this->routes[$requestType])) {
      return $this->callAction(...explode('@', $this->routes[$requestType][$uri]));
    } else {
      die("No route defined for this URI.");
    }
    /* - ARRAY_KEY_EXISTS() - */
    /* - - CHECKS IF $URI EXISTS IN EITHER $ROUTES[GET] OR $ROUTES[POST] - - */
    /* - ...EXPLODE() - */
    /* - - FROM CALL-ACTION() $CONTROLLER BECOMES 'CONTROLLER-NAME' - - */
    /* - - SEPARATOR: '@' - - */
    /* - - FROM CALL-ACTION() $ACTION BECOMES 'ACTION' - - */
  }
  protected function callAction($controller, $action)
  {
    $controller = new $controller;

    if (!method_exists($controller, $action)) {
      die("$controller does not respond to the $action action.");
    }
    return $controller->$action();
  }
}

/* ------------------------------------------------------------------------------------------------------------------ */

<?php

/* ------------------------------------------------------------------------------------------------------------------ */

if (!empty($router)) {
  $router->get('', 'ProductController@index');
  $router->get('products', 'ProductController@index');
  $router->get('products/create', 'ProductController@create');
  $router->post('products/store', 'ProductController@store');
}

/* ------------------------------------------------------------------------------------------------------------------ */

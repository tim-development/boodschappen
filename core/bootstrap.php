<?php

/* ------------------------------------------------------------------------------------------------------------------ */

require $_SERVER['DOCUMENT_ROOT'] . '/core/database/Connection.php';
require $_SERVER['DOCUMENT_ROOT'] . '/core/database/QueryBuilder.php';
require $_SERVER['DOCUMENT_ROOT'] . '/core/functions.php';
require $_SERVER['DOCUMENT_ROOT'] . '/core/Registry.php';
require $_SERVER['DOCUMENT_ROOT'] . '/core/Request.php';
require $_SERVER['DOCUMENT_ROOT'] . '/core/Router.php';
require $_SERVER['DOCUMENT_ROOT'] . '/app/models/Product.php';
require $_SERVER['DOCUMENT_ROOT'] . '/app/controllers/ProductController.php';

/* - REGISTRY::BIND(PARAM1, PARAM2) - */
/* - USED TO STORE DATABASE-CONFIGURATIONS IN REGISTRY CLASS - */
/* - USED TO STORE DATABASE-CONNECTION TO PERFORM SQL QUERIES ON IN REGISTRY CLASS - */

/* - STORED AS STATIC $REGISTRY[$KEY] = $VALUE - */
/* - CALLED AS REGISTRY::GET('KEY') - */
/* - PARAM1 = $KEY - */
/* - PARAM2 = $VALUE - */

/* - STATIC $REGISTRY['CONFIG'] = REQUIRE ... - */
/* - STATIC $REGISTRY['DATABASE'] = NEW QUERY-BUILDER(...) - */
/* - REGISTRY::GET('CONFIG') - */
/* - REGISTRY::GET('DATABASE') - */

Registry::bind('config', require $_SERVER['DOCUMENT_ROOT'] . '/config.php');
Registry::bind('database', new QueryBuilder(Connection::make(Registry::get('config')['database'])));

/* ------------------------------------------------------------------------------------------------------------------ */

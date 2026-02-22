<?php

/* ------------------------------------------------------------------------------------------------------------------ */

$database = require $_SERVER['DOCUMENT_ROOT'] . '/core/bootstrap.php';
/* - IMPORTS ALL CLASSES NEEDED TO RUN THIS APP - */
/* - STORES DATABASE-CONFIGURATIONS IN REGISTRY CLASS - */
/* - STORES DATABASE-CONNECTION TO PERFORM SQL QUERIES ON IN REGISTRY CLASS - */

$uri = Request::uri();
/* - REQUEST::URI() - */
/* - - FETCHES REQUEST-URI (PATH) OF URL - - */

$requestType = Request::method();
/* - REQUEST::METHOD() - */
/* - - FETCHES REQUEST-METHOD (GET/POST) OF URL - - */

Router::load($_SERVER['DOCUMENT_ROOT'] . '/app/routes/web.php')->direct($uri, $requestType);

/* ------------------------------------------------------------------------------------------------------------------ */

<?php

/* ------------------------------------------------------------------------------------------------------------------ */

function redirect($path): void
{
  header("Location: /$path");
}
function view($name, $data = [])
{
  extract($data);
  return require $_SERVER['DOCUMENT_ROOT'] . "/app/views/$name.view.php";
}

/* ------------------------------------------------------------------------------------------------------------------ */

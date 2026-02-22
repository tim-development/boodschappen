<?php

/* ------------------------------------------------------------------------------------------------------------------ */

class Connection
{
  public static function make($config)		
  {
    try {
      return new PDO(
        $config['connection'] . ';dbname=' . $config['name'],
        $config['username'],
        $config['password'],
        $config['options']
      );
    } catch (Exception) {
      die("Could not make a connection to a database.");
    }
  }
}

/* ------------------------------------------------------------------------------------------------------------------ */

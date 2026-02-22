<?php

/* ------------------------------------------------------------------------------------------------------------------ */

class Registry
{
  protected static array $registry = [];

  public static function bind($key, $value): void
  {
    static::$registry[$key] = $value;
  }
  public static function get($key)
  {
    if (!array_key_exists($key, static::$registry)) {
      die("No $key is bound in the container");
    }
    return static::$registry[$key];
  }
}

/* ------------------------------------------------------------------------------------------------------------------ */

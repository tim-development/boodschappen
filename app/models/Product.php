<?php

/* ------------------------------------------------------------------------------------------------------------------ */

class Product {

  protected string $name;
  protected string $price;

  public function __construct($name, $price)
  {
    $this->name = $name;
    $this->price = $price;
  }
  public function get_name(): string
  {
    return $this->name;
  }
  public function get_price(): string
  {
    return $this->price;
  }
}

/* ------------------------------------------------------------------------------------------------------------------ */

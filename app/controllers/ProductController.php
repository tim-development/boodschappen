<?php

/* ------------------------------------------------------------------------------------------------------------------ */

class ProductController
{
  public function index()
  {
    $productsDB = Registry::get('database')->selectAll('products');
    $tableRows = "";

    $products = array_map(function ($productDB) {
      return new Product($productDB["name"], $productDB["price"]);
    }, $productsDB);

    foreach ($products as $product) {
      $tableRows .=
      "<tr>
         <td><span class='productName'>".$product->get_name()."</span></td>
         <td>€<span class='productPrice'>".$product->get_price()."</span></td>
         <td><input class='productQuantity' type='number' min='0' value='0'></td>
         <td>€<span class='subtotalCosts'>0.00</span></td>
       </tr>";
    }
    return view('index', compact('tableRows'));
  }
  public function create()
  {
    return view('create');
  }
  public function store(): void
  {
    Registry::get('database')->insert('products', ['name' => $_POST['name'], 'price' => $_POST['price']]);
    redirect('');
  }
}

/* ------------------------------------------------------------------------------------------------------------------ */

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/public/css/styles.css">
  <title>Boodschappenlijst</title>
</head>
<body>
  <main>
    <table id='table'>
      <thead>
        <tr>
          <th>Product</th>
          <th>Prijs</th>
          <th>Aantal</th>
          <th>Subtotaal</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($tableRows)) {
          echo $tableRows;
        } ?>
      </tbody>
      <tfoot>
        <tr>
          <td><button id='button'>Bereken totale prijs</button></td>
          <td>€<span id='totalCosts'>0.00</span></td>
        </tr>
      </tfoot>
    </table>
  </main>
</body>
<script type="text/javascript" src="/public/js/main.js"></script>
</html>

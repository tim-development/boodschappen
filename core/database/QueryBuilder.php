<?php

/* ------------------------------------------------------------------------------------------------------------------ */

class QueryBuilder
{
  protected PDO $pdo;
  /* - MUST CONTAIN DATABASE-CONNECTION TO PERFORM SQL QUERIES ON - */
  /* - CAN ONLY BE ACCESSED INSIDE THIS CLASS - */

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }
  public function selectAll($table)
  {
    try {
      $statement = $this->pdo->prepare("SELECT * FROM $table");
      /* - PREPARE SQL QUERY - */
      $statement->execute();
      /* - EXECUTE PREPARED SQL QUERY - */
      return $statement->fetchAll();
      /* - RETURN FETCHED ROWS AS AN ARRAY - */
    } catch (Exception) {
      die("Could not fetch rows from database table.");
    }
  }
  public function insert($table, $parameters): void
  {
    try {
      $sql = sprintf(
        'INSERT INTO %s (%s) VALUES (%s)', $table,
        ' ' . implode(', ', array_keys($parameters)),
        ':' . implode(', :', array_keys($parameters))
      );
      /* - 1ST %S: PARAM2 - */
      /* - 2ND %S: PARAM3 - */
      /* - 3RD %S: PARAM4 - */
      $statement = $this->pdo->prepare($sql);
      /* - PREPARE SQL QUERY - */
      $statement->execute($parameters);
      /* - EXECUTE PREPARED SQL QUERY - */
    } catch (Exception) {
      die("Could not insert new row into database table.");
    }
  }
}

/* ------------------------------------------------------------------------------------------------------------------ */

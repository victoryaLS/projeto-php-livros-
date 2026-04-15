<?php

class DB {

  private $db;

  public function __construct()
  {

    $this->db = new PDO('sqlite:database.sqlite');
  }


  /**
   * retorna todos os livros do banco de dados 
   * 
   * 
   * @return array['Livro']
   * 
   */

  public function livros($pesquisa = null)
  {
    $sql = "
  
    select *
    from livros 
    where 
        usuario_id = 1

  and(       titulo like '%$pesquisa%'
          or autor like '%$pesquisa%'
          or descricao like '%$pesquisa%' 
      )    
    ";


    echo $sql . "<br>";
    $query = $this->db->query($sql);
    $items = $query->fetchAll();
    $retorno = [];


    return array_map(fn($item) => Livro::make($item), $items);
  }

  public function livro($id)
  {
    $stmt = $this->db->prepare("SELECT * FROM livros WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $items = $stmt->fetchAll();

    return array_map(fn($item) => Livro::make($item), $items);
  }
}

<?php

    namespace Zakolak\Notatnik\Controller;

    use PDO;

        class NoteController{
            private PDO $conn;
            public function __construct(){
                $this -> conn = new PDO("mysql:host=localhost;dbname=notatnik;charset=utf8mb4", "root", "");
            }

            public function list()
            {
                if(!empty($_POST))
                {
                    $this ->conn;
                    $insertSql='INSERT INTO notes (title, content, created) VALUES (:title, :content, :created)';
                    $stmt = $this->conn -> prepare($insertSql);
                    $stmt->execute([
                        ':title'=>$_POST['tytul'],
                        ':content'=>$_POST['tresc'],
                        ':created'=>date('Y-m-d H:i:s')
                    ]);
                    header("Location: /");
                    exit;
                }
                $sql ='SELECT * FROM notes';
                $statement = $this->conn->query($sql);
                $notatki = $statement->fetchAll(PDO::FETCH_ASSOC);
                require_once __DIR__ . '/../../templates/home.php';
            }

            public function delete()
            {
                $this->conn;
                $deleteSql = 'DELETE FROM notes WHERE id=:id';
                $stmt = $this ->conn ->prepare($deleteSql);
                $stmt->execute([
                    ':id'=>$_GET['id']
                ]);
                header("Location: /");
                exit;
            }

            public function edit(){
                if(!empty($_POST))
                {
                    $sql = 'UPDATE notes SET title =:title, content =:content WHERE id=:id';
                    $stmt = $this->conn ->prepare($sql);
                    $stmt ->execute([
                        ':title'=>$_POST['tytul'],
                        ':content' => $_POST['tresc'],
                        ':id'=>$_GET['id']
                    ]);
                    header("Location: /");
                    exit;
                }
                $sql = 'SELECT * FROM notes WHERE id =:id';
                $stmt =$this->conn->prepare($sql);
                $stmt ->execute([
                    ':id'=>$_GET['id']
                ]);
                $note =$stmt ->fetch(PDO::FETCH_ASSOC);
                require_once __DIR__ .'/../../templates/edit.php';
            }
        }


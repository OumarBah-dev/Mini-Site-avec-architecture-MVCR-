<?php

class AnimalStorageMySQL implements AnimalStorage {
    private PDO $pdo;

    public function  __construct($pdo) {
        $this->pdo = $pdo;
    } 

    /** retourne la liste de tous les animaux */
    public function readAll(){
        $stmt =  $this->pdo->query('SELECT * FROM animals ORDER BY id DESC');
        $animalsStmt = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $animals = [];
        foreach ($animalsStmt as $animal) {
            $id = $animal['id'];
            $name = $animal['name'];
            $species = $animal['species'];
            $age = $animal['age'];
            $imagePath = $animal['image'] ?? null;
            $animals[$id] = new Animal($name, $species, $age, $imagePath);
        }
        return $animals;
    }
  
  

    /** renvoie l'animal passé en entré */
    public function read(string $id) {
        $stmt =  $this->pdo->prepare('SELECT * FROM animals WHERE id = ?');
        $stmt->execute([$id]);
        $animals = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($animals) {
            $animal = new Animal($animals['name'], $animals['species'], $animals['age'], $animals['image']);
            return $animal;
        }
    }

    /** Ajoute un animal et renvoie son ID */
    public function create(Animal $animal)  {
        $stmt = $this->pdo->prepare('INSERT INTO animals (name, species, age, image) VALUES (?, ?, ?, ?)');
        $stmt->execute([$animal->getName(), $animal->getSpecies(), $animal->getAge(), $animal->getImage()]);
        return $this->pdo->lastInsertId();
    }

    /** Met a jour un animal existant */
    public function update(string $id , Animal $a) {
        throw new Exception("not yet implemented");        
    }

    /** supprime un animal */
    public function delete(string $id) {
        throw new Exception("not yet implemented");        
    }
}
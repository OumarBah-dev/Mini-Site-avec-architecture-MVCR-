<?php

class  AnimalStorageStub implements AnimalStorage{ 
    private array $animals;

    public function __construct() {
        $this->animals = [
            'medor' => new Animal('Médor', 'chien', 5),
            'felix' => new Animal('Félix', 'chat', 3),
            'denver' => new Animal('Denver', 'dinosaure', 100),
            'nemo' => new Animal('Nemo', 'poisson', 1),
            'babar' => new Animal('Babar', 'éléphant', 25)
        ];
    }

    public function read(string $id): ?Animal{
        // Normaliser l'ID pour ignorer la casse et les accents
        $id = $this->normalizeString(strtolower($id));
        foreach ($this->animals as $key => $animal) {
            if (strtolower($key) === $id) {
                return $animal; 
            }
        }

        return null;
    }

    public function readAll(): array {
        return $this->animals;
    }

    private function normalizeString(string $string): string{
        // Convertir les accents et caractères spéciaux en caractères sans accent
        $normalize = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
        return strtolower($normalize);  // Transformer également en minuscule
    }

    public function create(Animal $a) : string  {
        throw new Exception("Methode create () non supportee");
    }

    public function update(string $id ,Animal $a) : bool{
        throw new Exception("Methode update() non supportee");
    }
    
    public function delete (string $id) : bool {
        throw new Exception("Methode delete () non supportee");
    }


}

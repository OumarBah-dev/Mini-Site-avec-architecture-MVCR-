<?php

class ViewJSON {
    private array $data;

    public function __construct() {
        $this->data = [];
    }

    /**
     * Prépare la liste des animaux pour JSON
     */
    public function prepareListPage(array $animals): void {
        $this->data = [];
        foreach ($animals as $id => $animal) {
            $this->data[] = [
                'id' => (int)$id,
                'nom' => $animal->getName()
            ];
        }
    }

    /**
     * Prépare la page d'un animal pour JSON
     */
    public function prepareAnimalPage(Animal $animal): void {
        $this->data = [
            'nom' => $animal->getName(),
            'espece' => $animal->getSpecies(),
            'age' => (int)$animal->getAge()
        ];
    }

    /**
     * Prépare une page d'erreur pour JSON
     */
    public function prepareUnknownAnimalPage(string $id): void {
        $this->data = [
            'error' => 'Animal inconnu',
            'id' => $id
        ];
    }

    /**
     * Renvoie le JSON avec le bon content-type
     */
    public function render(): void {
        // En-têtes CORS pour autoriser les requêtes cross-origin
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        header('Content-Type: application/json; charset=utf-8');
        
        echo json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // Méthodes vides pour compatibilité avec le Controller
    public function prepareHomePage(): void {
        $this->data = ['message' => 'API des animaux'];
    }

    public function prepareDebugPage($variable): void {
        $this->data = ['debug' => $variable];
    }

    public function setMenu(array $menu, ?string $currentAction): void {
        // Pas de menu en JSON
    }

    public function prepareAnimalCreationPage($animalBuilder): void {
        $this->data = ['error' => 'Création non disponible via API'];
    }
}
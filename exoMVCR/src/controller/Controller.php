<?php 

class Controller {
  private AnimalStorage $storage;
  private $view;
  private  $router; 
    
  public function __construct($view , AnimalStorage $storage , $router){
    $this->view =  $view;
    $this->storage = $storage;
    $this->router = $router;
  }

  public function showInformation($id) : void {
    $animal = $this->storage->read($id);
    if($animal !== null){
      $this->view->prepareAnimalPage($animal);
    } else {
      $this->view->prepareUnknownAnimalPage($id);
    }
  }

  public function showHomePage() : void {
    $this->view->prepareHomePage();
  }


  public function showList() : void {
      $animals = $this->storage->readAll();
      
      $itemsPerPage = 8;
      $totalAnimals = count($animals);
      $totalPages = ceil($totalAnimals / $itemsPerPage);

      // Récupérer le numéro de page actuel depuis l'URL
      $currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
      $currentPage = max(1, min($currentPage, $totalPages));
      
      $startIndex = ($currentPage - 1) * $itemsPerPage;
      $animalsForPage = array_slice($animals, $startIndex, $itemsPerPage, true);

      // Envoyer la liste filtrée et les variables de pagination à la vue
      $this->view->prepareListPage($animalsForPage, $currentPage, $totalPages); 
  }

  /**
   * Prepare la page de creation d'un noouvel animal 
  */
  public function createNewAnimal() : void {
    $animalBuilder = new AnimalBuilder([]);
    $this->view->prepareAnimalCreationPage($animalBuilder);
  }

  /**
   * Sauve le nouvel animal (affiche ses donnees pour l 'instant) 
  */
  public function saveNewAnimal(array $data) : void { 
    $animalBuilder = new AnimalBuilder($data);

    if($animalBuilder->isValid()){
      $animal = $animalBuilder->createAnimal();
      if($animal){
        $id = $this->storage->create($animal);
        $this->router->POSTredirect($this->router->getAnimalURL($id), "L'animal a été ajouté avec succès !");
      }

    } else  {
      $this->view->prepareAnimalCreationPage($animalBuilder);
    }
  }
}

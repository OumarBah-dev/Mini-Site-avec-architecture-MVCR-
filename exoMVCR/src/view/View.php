<?php 
class View {
    private string $title;
    private string $content;
    private Router $router;
    private  array $menu  = [];
    private ?string $feedback;

    public function __construct(Router $router, ?string $feedback = null){
        $this->title = "";
        $this->content= "" ;
        $this->router = $router;
        $this->feedback =$feedback; 
    }
    
    public function setMenu(array $menu , ?string $currentAction)  : void {
        $this->menu = $menu;
        if ($currentAction !== 'nouveau') {
           $this->menu["Ajout d'un animal"] = $this->router->getAnimalCreationURL(); 
        }
    }

    public function getFeedback(): ?string {
        return $this->feedback;
    }


    public function getTitle(): string {
        return $this->title;
    }

    public function getContent(): string {
        return $this->content;
    }


    public function setTitle( string $title) : void {
        $this->title = $title;
    }
    
    public function setContent( string $content) : void {
        $this->content = $content;
    }

    public function render() {
       include("base.php");
    }

    public function prepareTestPage(): void {
        $this->title = "Page de test MVCR";
        $this->content = "
            <p>Ceci est une page de test générée par la classe <strong>View</strong>.</p>
            <p>Elle illustre le fonctionnement du modèle <strong>MVCR</strong>.</p>"; 
    }

    public function prepareAnimalPage(Animal $animal) : void {
        $name = htmlspecialchars($animal->getName(), ENT_QUOTES, 'UTF-8');
        $species = htmlspecialchars($animal->getSpecies(), ENT_QUOTES, 'UTF-8');
        $age = (int)$animal->getAge();
        $image = $animal->getImage();

        $this->title = "Page sur $name";
    
        $html = '<div class="row d-flex justify-content-center">';
        $html .= '<div class="col-md-7 col-lg-5">';
        $html .= '<div class="card shadow-lg p-3 mb-5 bg-white rounded non-interactive">';
        
        if ($image) {
            $imagePath = 'uploads/' . $image; 
            
            $html .= '<div class="image-container-fixed mb-3">';
            $html .= "<img src='" . $imagePath . "' alt='Image de $name' class='card-img-top img-fluid'>"; 
            $html .= '</div>';
        }
        
        $html .= '<div class="card-body text-center">';
        
        $html .= '<h3 class="card-title text-primary">' . $name . '</h3>';
        $html .= '<p class="card-text">';
        $html .= 'Espèce : <strong>' . $species . '</strong><br>';
        $html .= 'Âge : <strong>' . $age . ' ans</strong>';
        $html .= '</p>';
        
        $html .= '</div>'; 
        $html .= '</div>';
        
        $html .= '</div>'; 
        $html .= '</div>';

        $this->content = $html; 
    }
   

    public function prepareUnknownAnimalPage(string $id){
        $this->title = "Erreur";
        $this->content = "<p>Animal inconnu : <strong>$id</strong>.</p>";
    }

    public function prepareHomePage() : void {
        $this->title = "Accueil";
        $this->content .= "<h3>Bienvenue sur le site des animaux !</h3>";
        $this->content .= "<p>Allez sur liste des animaux et choisissez un animal pour en savoir plus.</p>";
    }

    public function prepareListPage(array $animals, int $currentPage, int $totalPages) : void {
        $this->title = "Liste des animaux";
        ob_start();  // capturer le contenu
        include("liste.php"); 
        $this->content = ob_get_clean();  
    }


    /**
     * Elle va faciliter le debug en nous permettant d'afficher le contenu d'une variable. 
     * La tester depuis le router en lui faisant afficher divers objets.
     * @param $variable Variable à afficher 
    */
    public function prepareDebugPage($variable) {
        $this->title = 'Debug';
        $this->content = '<pre>'.htmlspecialchars(var_export($variable, true)).'</pre>';
    }

    /** Demande à la vue d'afficher le formulaire de création d'un animal.*/
    public function prepareAnimalCreationPage(AnimalBuilder $animalBuilder) {
        $this->data = $animalBuilder->getData();
        $this->errors = $animalBuilder->getErrors();

        ob_start();
        include("form.php");
        $this->content = ob_get_clean();
        $this->title = "Créer un nouvel animal";
    }

    /** Redirige le client vers la page de l'animal dont l'identifiant est passé en paramètre */
    public function displayAnimalCreationSuccess($id) {
        $url = $this->router->getAnimalURL($id);
        $this->router->POSTredirect($url, "Animal ajouté avec succès !");
    }


}
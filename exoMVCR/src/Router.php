<?php 
class Router {
    private View $view;

    public function __construct(?View $view = null ){
        if($view != null) {
            $this->view = $view;
        }
    }

    // Ajout cette méthode pour définir la View après construction
    public function setView(View $view): void{
        $this->view = $view;
    }


    public function getAnimalURL(string $id) : string {
        return "site.php?id=" . urlencode($id);
    }

    public function getHomeURL() : string {
        return "site.php";
    }

    public function getHomeList() : string  {
        return  "site.php?action=liste";
    }

    public function getListURL() : string{
        return "site.php?action=liste";
    }

    /**
     * recuperer la liste des urls des animaux 
    */
    public function getAnimalCreationURL() : string {
        return "site.php?action=nouveau";
    }


    /**
     * Génère l'URL pour la soumission du formulaire de création d'animal.
    */
    public function getAnimalSaveURL() : string {
        return "site.php?action=sauverNouveau";
    }

    public function main(AnimalStorage $storage){
        $feedback = '';
        $id = $_GET['id']  ?? null;
        $action = $_GET['action'] ?? null;
  

        if (key_exists("id", $_GET)) {
            $id = $_GET["id"];
        }

        if(key_exists("feedback", $_SESSION)) {
            $feedback = $_SESSION["feedback"];
            unset($_SESSION["feedback"]);
        }

        // if (session_status() === PHP_SESSION_NONE) {
        //     session_start();
        // }
    
        $view = new View($this, $feedback);
        $this->view = new View($this, $feedback);
        $controller = new Controller($this->view, $storage, $this);

       
        $this->view->setMenu ([
                "Accueil" => $this->getHomeURL(),
                "Liste des animaux"  => $this->getHomeList()
            ],
            $action
        );

        if($action  === 'nouveau') {
            $controller->createNewAnimal();
        } else if ($action === 'sauverNouveau'  && $_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->saveNewAnimal($_POST);
        } else if($action === 'liste') {
            $controller->showList();
        } else if($id) {
            $controller->showInformation($id);
        } else {
            $controller->showHomePage();
        }
        $this->view->render();
    }
    
    //Redirection avec Post
    public function POSTredirect(string $url , $feedback) : void {
        $_SESSION['feedback'] = $feedback;
        header("Location: $url", true,303);
        exit();
    }
}

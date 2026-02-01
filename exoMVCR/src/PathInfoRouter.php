<?php
class  PathInfoRouter{
    private View $view;

    public function __construct(?View $view = null )
    {
        if($view != null)
        {
            $this->view = $view;
        }
    }

    // Ajout cette méthode pour définir la View après construction
    public function setView(View $view): void
    {
        $this->view = $view;
    }


    public function getAnimalURL(string $id) : string 
    {
        return "site.php/" . urlencode($id);
    }

    /**
     * Genere l'url pour la page de creation d'un animal 
    */

    public function getAnimalCreationURL() : string 
    {
        return "site.php?action=nouveau";
    }

    public function getAnimalSaveURL() : string 
    {
        return "site.php?action=sauverNouveau";
    }


    public function main(AnimalStorage $storage){

        $pathInfo= $_SERVER['PATH_INFO']  ?? null;
        $action = $_GET['action'] ?? null;
        $id = $pathInfo ? ltrim($pathInfo , '/')  : null ; // enlever le slash ltrim

        $controller   = new Controller($this->view , $storage);
     

        if($action === 'liste')
        {
            $controller->showList();
        }
        else if($id)
        {
            $controller->showInformation($id);
        }

        else
        {
            $controller->showHomePage();
        }
        $this->view->render();
    }
}
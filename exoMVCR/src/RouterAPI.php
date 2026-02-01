<?php
class RouterAPI 
{
    private ViewJSON $view;

    public function __construct()
    {
        $this->view = new ViewJSON();
    }

    public function main(AnimalStorage $storage): void 
    {
        $collection = $_GET['collection'] ?? null;
        $id = $_GET['id'] ?? null;
        $controller = new Controller($this->view , $storage , $this);

        if($collection === 'animaux')
        {
           if($id !== null)
           {
             $controller->showInformation($id);
           }
           else 
           {
              $controller->showList();
           }
        }
        else 
        {
            $this->view->prepareUnknownAnimalPage('collection inconnue');
        }

        $this->view->render();
        
    }
    public function getAnimalURL(string $id): string 
    {
        return "api.php?collection=animaux&id=" . urlencode($id);
    }

    public function getHomeURL(): string 
    {
        return "api.php";
    }

    public function getListURL(): string 
    {
        return "api.php?collection=animaux";
    }

    public function getAnimalCreationURL(): string 
    {
        return "api.php?action=nouveau";
    }

    public function getAnimalSaveURL(): string 
    {
        return "api.php?action=sauverNouveau";
    }
}
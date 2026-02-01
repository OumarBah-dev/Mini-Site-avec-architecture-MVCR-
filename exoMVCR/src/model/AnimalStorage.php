<?php

interface  AnimalStorage 
{
    public function read(string $id);
    public function readAll(); 
    /** Ajoute un animal et renvoie son ID */
    public function create(Animal $a) ;
    /** Met a jour un animal existant */
    public function update(string $id , Animal $a);
    /** supprime un animal */
    public function delete(string $id);
}
<?php

class AnimalBuilder{
    private array $data;
    private array $errors;
    private ?string $uploadedImagePath = null;

    const NAME_REF = 'NAME';
    const SPECIES_REF = 'SPECIES';
    const AGE_REF = 'AGE';
    const IMAGE_REF = 'IMAGE';

    public function __construct(array $data) {
        $this->data = $data;
        $this->errors = [];
    }

    public function getData() : array {
        return $this->data;
    }

    public function getErrors() : array {
        return $this->errors;
    }

    /** gérér l'image */
    public function uploadImage(): ?string {
        if ($this->uploadedImagePath !== null) {
            return $this->uploadedImagePath;
        }

        if (isset($_FILES[self::IMAGE_REF]) && $_FILES[self::IMAGE_REF]['error'] === UPLOAD_ERR_OK) {
            $uploadDir = dirname(__DIR__, 2) . '/uploads/';
            $fileInfo = pathinfo($_FILES[self::IMAGE_REF]['name']);
            $fileExtension = strtolower($fileInfo['extension']);
            
            // vérifier l'extension de l'image
            $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($fileExtension, $extensions)) {
                $this->errors[self::IMAGE_REF] = 'Seuls les fichiers JPG, JPEG, PNG, GIF sont autorisés.';
            }

            // vérifier la taille de l'image.
            if ($_FILES[self::IMAGE_REF]['size'] > 5 * 1024 * 1024) {
                $this->errors[self::IMAGE_REF] = "L'image ne doit pas dépasser 5MB";
                return null;
            }

            // Vérifier s'il n'y a pas d'erreurs
            if (empty($this->errors)) { 
                $filename = substr(uniqid(), 0, 13) . '_' . basename($_FILES[self::IMAGE_REF]['name']);
                $uploadFile = $uploadDir . $filename;

                // Retourne le nom du fichier si l'upload est réussi
                if (move_uploaded_file($_FILES[self::IMAGE_REF]['tmp_name'], $uploadFile)) {
                    $this->uploadedImagePath = $filename;
                    return $filename; 
                } else {
                    $this->errors[self::IMAGE_REF] = 'Erreur lors du téléchargement du fichier.';
                }
            } else {
                $this->errors[self::IMAGE_REF] = "Aucune image téléchargée ou une erreur s'est produite.";
            }
        }

        return null;
    }


    /** Création de l'animal */
    public function createAnimal(): Animal {
        $name = $this->data[self::NAME_REF];
        $species = $this->data[self::SPECIES_REF];
        $age = $this->data[self::AGE_REF];

        // Gestion de l'image
        $imagePath = $this->uploadImage();

        // Sécuriser les données avant de les utiliser
        $name = trim($name);
        $species = trim($species);
        $age = trim($age);

        return new Animal($name, $species, $age, $imagePath); 
    }


    /** Vérification de la validité des données  */
    public function isValid(): bool {
        $this->errors = [];

        $name = $this->data[self::NAME_REF];
        $species = $this->data[self::SPECIES_REF];
        $age = $this->data[self::AGE_REF];

        if (empty($name)) {
            $this->errors[self::NAME_REF] = "Le nom de l'animal est requis";
        }
        
        if (empty($species)) {
            $this->errors[self::SPECIES_REF] = "L'espèce de l'animal est obligatoire";
        }
        
        if (empty($age)) {
            $this->errors[self::AGE_REF] = "L'âge de l'animal est obligatoire";
        } elseif (!is_numeric($age) || $age < 0 || $age > 1000000000 ) {
            $this->errors[self::AGE_REF] = "L'âge de l'animal doit être un entier positif inférieur à 1 000 000 000";
        }

        $image = $this->uploadImage(); 
        if (!$image) {
            $this->errors[self::IMAGE_REF] = "L'image de l'animal est requise ou invalide (taille, extension)";
        }

        return empty($this->errors);
    }
}
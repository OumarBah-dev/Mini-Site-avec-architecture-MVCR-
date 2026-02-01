<?php
$name = AnimalBuilder::NAME_REF;
$species = AnimalBuilder::SPECIES_REF;
$age = AnimalBuilder::AGE_REF;
$image = AnimalBuilder::IMAGE_REF;
?>

<div class="col-md-8 m-auto p-5 mt-1">
    <form action="<?= $this->router->getAnimalSaveURL() ?>" method="post" enctype="multipart/form-data">
        <div class="form-floating mb-3 mt-3 text-start">
            <input type="text" class="form-control" id="<?= $name ?>" name="<?= $name ?>" value="<?= $this->data[$name] ?? '' ?>">
            <label for="<?= $name ?>" class="form-label">Nom de l'animal</label>
            <?php if (isset($this->errors[$name])): ?>
                <span class="text-danger"><?= $this->errors[$name] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-floating mb-3 mt-3 text-start">
            <input type="text" class="form-control" id="<?= $species ?>" name="<?= $species ?>" value="<?= $this->data[$species] ?? '' ?>">
            <label for="<?= $species ?>" class="form-label">Espèce</label>
            <?php if (isset($this->errors[$species])): ?>
                <span class="text-danger"><?= $this->errors[$species] ?></span>
            <?php endif; ?>
        </div> 
        
        <div class="form-floating mb-3 mt-3 text-start">
            <input type="number" class="form-control" id="<?= $age ?>" name="<?= $age ?>" value="<?= $this->data[$age] ?? '' ?>">
            <label for="<?= $age ?>" class="form-label">Âge</label>
            <?php if (isset($this->errors[$age])): ?>
                <span class="text-danger"><?= $this->errors[$age] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-floating mb-3 mt-3 text-start">
            <input type="file" class="form-control" id="<?= $image ?>" name="<?= $image ?>" value="<?= $this->data[$image] ?? '' ?>">
            <label for="<?= $image ?>" class="form-label">Image</label>
            <?php if (isset($this->errors[$image])): ?>
                <span class="text-danger"><?= $this->errors[$image] ?></span>
            <?php endif; ?>
        </div>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary">Enregistrer l'animal</button>
        </div>
    </form>
</div>

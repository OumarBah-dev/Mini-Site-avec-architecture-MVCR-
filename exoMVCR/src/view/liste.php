<div class="container py-5">
    <div class="row">
        <?php foreach ($animals as $key => $animal): ?>
            <div class="col-3 mb-4">
                <a href="<?= $this->router->getAnimalURL($key) ?>" class="card-link-wrapper">
                    <div class="card card-hover-effect">
                        <?php if ($animal->getImage()): ?>
                            <img src="uploads/<?= $animal->getImage() ?>" class="card-img imgs" alt="Image de <?= $animal->getName() ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($animal->getName()) ?></h5>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($totalPages > 1): ?>
    <nav aria-label="Pagination des animaux" class="d-flex justify-content-center mt-4">
        <ul class="pagination">
            <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" 
                   href="<?= $this->router->getListURL() . '&page=' . max(1, $currentPage - 1) ?>" 
                   aria-label="Précédente">
                    <span aria-hidden="true">&laquo; Précédente</span>
                </a>
            </li>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i === $currentPage) ? 'active' : '' ?>">
                    <a class="page-link" 
                       href="<?= $this->router->getListURL() . '&page=' . $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link" 
                   href="<?= $this->router->getListURL() . '&page=' . min($totalPages, $currentPage + 1) ?>" 
                   aria-label="Suivante">
                    <span aria-hidden="true">Suivante &raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
<?php endif; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->title ?></title>
    <link rel="stylesheet" href="src/view/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light ">
        <div class="container-fluid d-flex justify-content-center p-3">
            <ul class="navbar-nav ">
                <?php foreach ($this->menu as $text => $url): ?>
                    <li class="nav-item "><a class="nav-link" href="<?= $url ?>"><?= $text ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
    <div class="p-2 text-center">
        <?php if ($this->feedback): ?> 
            <div class="text-success fs-4"><?= htmlspecialchars($this->feedback) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-md-10 m-auto border p-3 mt-5">
        <h1 class="text-center"><?= $this->title ?></h1>
        <div class="text-center">
            <?= $this->content ?>
        </div>
    </div>
</body>
</html>
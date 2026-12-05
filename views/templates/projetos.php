<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Profissional | Rosiane</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="public/css/style.css">   
    <link rel="stylesheet" href="public/css/projetos.css">
</head>


<body>

    <?php
    $viewsDir = dirname(__DIR__);

    if (file_exists($viewsDir . '/layouts/header.php')) {
        include $viewsDir . '/layouts/header.php';
    }

    if (file_exists($viewsDir . '/projetos/store.php')) {
        include $viewsDir . '/projetos/store.php';
    }

    if (file_exists($viewsDir . '/layouts/footer.php')) {
        include $viewsDir . '/layouts/footer.php';
    }
    ?>

</body>
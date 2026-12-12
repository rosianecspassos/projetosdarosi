<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Idioma</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="/htdocs/site_pessoal/public/css/form.css">
</head>

<body>
    <?php

    $id = $id ?? ($idioma?->getId() ?? '');
    $nome_idioma = $nome_idioma ?? ($idioma?->getNomeIdioma() ?? '');
    $nivel_idioma = $nivel_idioma ?? ($idioma?->getNivelIdioma() ?? '');

    $niveisIdiomas = [
        25 => 'Básico',
        50 => 'Intermediário',
        85 => 'Fluente',
        100 => 'Nativo',
    ];
    ?>

    <main class="main-content form-page">
        <header class="form-intro">
            <span class="form-eyebrow">IDIOMAS</span>
            <h1><?= !empty($id) ? 'Editar Idioma' : 'Cadastrar Idioma' ?></h1>
            <p>Informações de idiomas</p>
            <span class="form-intro-line" aria-hidden="true"></span>
        </header>

        <form action="/htdocs/site_pessoal/index.php?resource=idiomas&action=store" method="POST"
            class="idioma-form-card">
            <?php if (!empty($id)): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="nome_idioma">Idioma Falado *</label>
                    <input type="text" id="nome_idioma" name="nome_idioma"
                        value="<?= htmlspecialchars((string) $nome_idioma, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Ex: Inglês" required>
                </div>

                <div class="form-group">
                    <label for="nivel_idioma">Nível de Fluência *</label>
                    <select id="nivel_idioma" name="nivel_idioma" required>
                        <option value="" <?= $nivel_idioma === '' ? 'selected' : '' ?> disabled>Selecione seu nível de fluência</option>
                        <?php if ($nivel_idioma !== '' && !array_key_exists((int) $nivel_idioma, $niveisIdiomas)): ?>
                                <option value="<?= (int) $nivel_idioma ?>" selected>
                                    <?= (int) $nivel_idioma ?>%
                                </option>
                        <?php endif; ?>
                        <?php foreach ($niveisIdiomas as $valorNivel => $rotuloNivel): ?>
                                <option value="<?= $valorNivel ?>"
                                    <?= (int) $nivel_idioma === $valorNivel && $nivel_idioma !== '' ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($rotuloNivel, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <a href="/htdocs/site_pessoal/index.php?resource=perfil" class="btn-form-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Voltar
                </a>
                <button type="submit" class="btn-form-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Salvar
                </button>
            </div>
        </form>
    </main>
</body>

</html>
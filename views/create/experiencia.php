<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro | Experiência</title>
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
  $id              = $id ?? ($experiencia?->getId() ?? '');
  $cargo           = $cargo ?? ($experiencia?->getCargo() ?? '');
  $empresa         = $empresa ?? ($experiencia?->getEmpresa() ?? '');
  $periodo         = $periodo ?? ($experiencia?->getPeriodo() ?? '');
  $descricao_cargo = $descricao_cargo ?? ($experiencia?->getDescricao() ?? '');
  ?>

  <main class="main-content form-page">
    <header class="form-intro">
      <span class="form-eyebrow">EXPERIÊNCIA PROFISSIONAL</span>
      <h1><?= !empty($id) ? 'Editar Experiência' : 'Cadastrar Experiência' ?></h1>
      <p>Experiência Profissional</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <form action="/htdocs/site_pessoal/index.php?resource=experiencias&action=store" method="POST"
      class="experiencia-form-card">
      <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>

      <div class="form-grid">
        <div class="form-group">
          <label for="cargo">Cargo *</label>
          <input type="text" id="cargo" name="cargo"
            value="<?= htmlspecialchars((string) $cargo, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Desenvolvedor PHP" required>
        </div>

        <div class="form-group">
          <label for="empresa">Empresa *</label>
          <input type="text" id="empresa" name="empresa"
            value="<?= htmlspecialchars((string) $empresa, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Empresa Exemplo" required>
        </div>

        <div class="form-group">
          <label for="periodo">Período *</label>
          <input type="text" id="periodo" name="periodo"
            value="<?= htmlspecialchars((string) $periodo, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Set.2020 - Jan.2022" required>
        </div>

        <div class="form-group form-group-full">
          <label for="descricao_cargo">Descrição do Cargo *</label>
          <textarea id="descricao_cargo" name="descricao_cargo"
            placeholder="Ex: Desenvolvimento de sistemas web PHP com MySQL e frameworks" required><?= htmlspecialchars((string) $descricao_cargo, ENT_QUOTES, 'UTF-8') ?></textarea>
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
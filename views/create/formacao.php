<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil Profissional | Rosiane</title>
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
  $id             = $id ?? ($formacao?->getId() ?? '');
  $nome_curso     = $nome_curso ?? ($formacao?->getNomeCurso() ?? '');
  $instituicao    = $instituicao ?? ($formacao?->getInstituicao() ?? '');
  $nivel          = $nivel ?? ($formacao?->getNivel() ?? '');
  $especializacao = $especializacao ?? ($formacao?->getEspecializacao() ?? '');

  $niveis = [
      'Graduação',
      'Licenciatura',
      'Pós-graduação',
      'Mestrado',
      'Doutorado',
  ];
  ?>

  <main class="main-content form-page">
    <header class="form-intro">
      <span class="form-eyebrow">FORMAÇÃO ACADÊMICA</span>
      <h1><?= !empty($id) ? 'Editar Formação' : 'Cadastrar Formação' ?></h1>
      <p>Informações acadêmicas</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <form action="/htdocs/site_pessoal/index.php?resource=formacoes&action=store" method="POST"
      class="formacao-form-card">
      <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>

      <div class="form-grid">
        <div class="form-group">
          <label for="nome_curso">Nome do Curso *</label>
          <input type="text" id="nome_curso" name="nome_curso"
            value="<?= htmlspecialchars((string) $nome_curso, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Sistemas de Informação" required>
        </div>

        <div class="form-group">
          <label for="instituicao">Instituição de Ensino *</label>
          <input type="text" id="instituicao" name="instituicao"
            value="<?= htmlspecialchars((string) $instituicao, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: UNIPAM" required>
        </div>

        <div class="form-group">
          <label for="nivel">Nível acadêmico *</label>
          <select id="nivel" name="nivel" required>
            <option value="" <?= $nivel === '' ? 'selected' : '' ?> disabled>Selecione seu nível acadêmico</option>
            <?php if ($nivel !== '' && !in_array($nivel, $niveis, true)): ?>
              <option value="<?= htmlspecialchars((string) $nivel, ENT_QUOTES, 'UTF-8') ?>" selected>
                <?= htmlspecialchars((string) $nivel, ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endif; ?>
            <?php foreach ($niveis as $opcaoNivel): ?>
              <option value="<?= htmlspecialchars($opcaoNivel, ENT_QUOTES, 'UTF-8') ?>"
                <?= $nivel === $opcaoNivel ? 'selected' : '' ?>>
                <?= htmlspecialchars($opcaoNivel, ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="especializacao">Nome da especialização</label>
          <input type="text" id="especializacao" name="especializacao"
            value="<?= htmlspecialchars((string) $especializacao, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Marketing">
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

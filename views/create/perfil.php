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
<link rel="stylesheet" href="/htdocs/site_pessoal/public/css/form.css">
</head>
<body>
<?php
$id         = $id ?? ($perfil?->getId() ?? '');
$nome       = $nome ?? ($perfil?->getNome() ?? '');
$titulo     = $titulo ?? ($perfil?->getTitulo() ?? '');
$resumo     = $resumo ?? ($perfil?->getResumo() ?? '');
$fotoPerfil = $fotoPerfil ?? ($perfil?->getFotoPerfil() ?? '');
$email      = $email ?? ($perfil?->getEmailContato() ?? '');
$telefone   = $telefone ?? ($perfil?->getTelefone() ?? '');

$titulosAcademicos = [
    'Bacharel',
    'Licenciado',
    'Especialista',
    'Mestre',
    'Doutor',
];
?>

<main class="main-content form-page">
  <header class="form-intro">
    <span class="form-eyebrow">CONFIGURAÇÃO DA HOME</span>
    <h1><?= !empty($id) ? 'Editar Perfil' : 'Cadastrar Perfil' ?></h1>
    <p>Informações principais exibidas na página inicial do portfólio</p>
    <span class="form-intro-line" aria-hidden="true"></span>
  </header>

  <form
  action="/htdocs/site_pessoal/index.php?resource=perfil&action=store"
  method="POST"
  enctype="multipart/form-data"
  class="perfil-form-card"
  >
    <?php if (!empty($id)): ?>
      <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <div class="form-grid">
      <div class="form-group">
        <label for="nome">Nome *</label>
        <input
          type="text"
          id="nome"
          name="nome"
          value="<?= htmlspecialchars((string) $nome, ENT_QUOTES, 'UTF-8') ?>"
          placeholder="Ex: Rosiane Passos"
          required
        >
      </div>

      <div class="form-group">
        <label for="titulo">Título acadêmico *</label>
        <select id="titulo" name="titulo" required>
          <option value="" <?= $titulo === '' ? 'selected' : '' ?> disabled>Selecione um título acadêmico</option>
          <?php if ($titulo !== '' && !in_array($titulo, $titulosAcademicos, true)): ?>
            <option value="<?= htmlspecialchars((string) $titulo, ENT_QUOTES, 'UTF-8') ?>" selected>
              <?= htmlspecialchars((string) $titulo, ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endif; ?>
          <?php foreach ($titulosAcademicos as $opcaoTitulo): ?>
            <option
              value="<?= htmlspecialchars($opcaoTitulo, ENT_QUOTES, 'UTF-8') ?>"
              <?= $titulo === $opcaoTitulo ? 'selected' : '' ?>
            >
              <?= htmlspecialchars($opcaoTitulo, ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group form-group-full">
        <label for="resumo">Resumo *</label>
        <textarea
          id="resumo"
          name="resumo"
          rows="5"
          placeholder="Escreva o resumo exibido na página inicial..."
          required
        ><?= htmlspecialchars((string) $resumo, ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>

      <div class="form-group form-group-full">
        <label for="foto">Foto de perfil</label>
        <input
          type="file"
          id="foto"
          name="foto"
          accept="image/jpeg,image/png,image/webp,image/gif"
        >
        <?php if (!empty($fotoPerfil)): ?>
          <div class="foto-atual-preview">
            <img
              src="<?= htmlspecialchars((string) $fotoPerfil, ENT_QUOTES, 'UTF-8') ?>"
              alt="Foto de perfil atual"
            >
            <span>Foto atual carregada. Envie um novo arquivo apenas se quiser substituir.</span>
          </div>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="email">E-mail</label>
        <input
          type="email"
          id="email"
          name="email"
          value="<?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?>"
          placeholder="seuemail@exemplo.com"
        >
      </div>

      <div class="form-group">
        <label for="telefone">Telefone</label>
        <input
          type="text"
          id="telefone"
          name="telefone"
          value="<?= htmlspecialchars((string) $telefone, ENT_QUOTES, 'UTF-8') ?>"
          placeholder="(34) 99999-9999"
        >
      </div>
    </div>

    <div class="form-actions">
      <a href="index.php?resource=perfil" class="btn-form-secondary">
        <i class="fa-solid fa-arrow-left"></i> Voltar
      </a>
      <button type="submit" class="btn-form-primary">
        <i class="fa-solid fa-floppy-disk"></i> Salvar Perfil
      </button>
    </div>
  </form>
</main>
</body>

</html>
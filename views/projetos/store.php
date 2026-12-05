<?php
$projetos = $projetos ?? [];
?>

<main class="main-content projetos-page">
  <header class="projetos-intro">
    <span class="projetos-eyebrow">PORTFÓLIO DE DESENVOLVIMENTO</span>
    <h1>Projetos</h1>
    <p>Aplicações, sistemas e soluções desenvolvidas</p>
    <span class="projetos-intro-line" aria-hidden="true"></span>
  </header>

  <?php if (!empty($projetos)): ?>
    <div class="projetos-grid">
      <?php foreach ($projetos as $projeto): ?>
        <?php
          if (is_array($projeto)) {
              $nomeProjeto      = trim((string) ($projeto['nome_projeto'] ?? 'Projeto sem título'));
              $descricaoProjeto = trim((string) ($projeto['descricao_projeto'] ?? ''));
              $imagemProjeto    = trim((string) ($projeto['imagem'] ?? ''));
              $urlProjeto       = trim((string) ($projeto['url_projeto'] ?? ''));
              $urlGitHub        = trim((string) ($projeto['url_github'] ?? ''));
          } else {
              $nomeProjeto      = method_exists($projeto, 'getNomeProjeto') ? trim($projeto->getNomeProjeto()) : 'Projeto sem título';
              $descricaoProjeto = method_exists($projeto, 'getDescricaoProjeto') ? trim($projeto->getDescricaoProjeto()) : '';
              $imagemProjeto    = method_exists($projeto, 'getImagem') ? trim($projeto->getImagem()) : '';
              $urlProjeto       = method_exists($projeto, 'getUrlProjeto') ? trim($projeto->getUrlProjeto()) : '';
              $urlGitHub        = method_exists($projeto, 'getUrlGitHub') ? trim($projeto->getUrlGitHub()) : '';
          }

          if ($nomeProjeto === '') {
              $nomeProjeto = 'Projeto sem título';
          }
        ?>

        <article class="projeto-card">
          <div class="projeto-thumb">
            <?php if ($imagemProjeto !== ''): ?>
              <img
                src="<?= htmlspecialchars($imagemProjeto, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($nomeProjeto, ENT_QUOTES, 'UTF-8') ?>"
                loading="lazy"
              >
            <?php else: ?>
              <div class="projeto-thumb-placeholder" aria-hidden="true">
                <i class="fa-solid fa-code"></i>
              </div>
            <?php endif; ?>
          </div>

          <div class="projeto-body">
            <h2 class="projeto-titulo"><?= htmlspecialchars($nomeProjeto, ENT_QUOTES, 'UTF-8') ?></h2>

            <?php if ($descricaoProjeto !== ''): ?>
              <p class="projeto-descricao"><?= nl2br(htmlspecialchars($descricaoProjeto, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>

            <?php if ($urlProjeto !== '' || $urlGitHub !== ''): ?>
              <div class="projeto-acoes">
                <?php if ($urlProjeto !== ''): ?>
                  <a
                    href="<?= htmlspecialchars($urlProjeto, ENT_QUOTES, 'UTF-8') ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="projeto-btn projeto-btn-primary"
                  >
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver projeto
                  </a>
                <?php endif; ?>

                <?php if ($urlGitHub !== ''): ?>
                  <a
                    href="<?= htmlspecialchars($urlGitHub, ENT_QUOTES, 'UTF-8') ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="projeto-btn projeto-btn-secondary"
                  >
                    <i class="fa-brands fa-github"></i> GitHub
                  </a>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <?php
    $projetosExemplo = [
        [
            'nome_projeto' => 'Sistema de Precificação & Assinaturas',
            'descricao_projeto' => 'Aplicação web com cálculo dinâmico de custos e impostos, controle de planos por middleware e integração de pagamentos.',
            'imagem' => '',
            'url_projeto' => '',
            'url_github' => '',
            'icone' => 'fa-solid fa-tags',
        ],
        [
            'nome_projeto' => 'Painel Administrativo Customizado',
            'descricao_projeto' => 'Solução modular com controle de acesso por perfil, tabelas personalizadas, formulários e interface responsiva.',
            'imagem' => '',
            'url_projeto' => '',
            'url_github' => '',
            'icone' => 'fa-solid fa-sliders',
        ],
        [
            'nome_projeto' => 'Portfólio & Currículo MVC',
            'descricao_projeto' => 'Arquitetura MVC em PHP orientado a objetos com roteamento centralizado, ambiente Docker e gestão de conteúdo.',
            'imagem' => '',
            'url_projeto' => '',
            'url_github' => '',
            'icone' => 'fa-solid fa-layer-group',
        ],
    ];
    ?>

    <div class="projetos-grid">
      <?php foreach ($projetosExemplo as $item): ?>
        <article class="projeto-card">
          <div class="projeto-thumb">
            <div class="projeto-thumb-placeholder" aria-hidden="true">
              <i class="<?= htmlspecialchars($item['icone'], ENT_QUOTES, 'UTF-8') ?>"></i>
            </div>
          </div>

          <div class="projeto-body">
            <h2 class="projeto-titulo"><?= htmlspecialchars($item['nome_projeto'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="projeto-descricao"><?= htmlspecialchars($item['descricao_projeto'], ENT_QUOTES, 'UTF-8') ?></p>

            <div class="projeto-acoes">
              <a href="index.php?resource=projetos&action=create" class="projeto-btn projeto-btn-primary">
                <i class="fa-solid fa-plus"></i> Cadastrar projeto
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
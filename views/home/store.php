<?php
$nome = $nome ?? '';
$titulo = $titulo ?? '';
$resumo = $resumo ?? '';
$fotoPerfil = trim($fotoPerfil ?? '');
$email = $email ?? '';
$telefone = $telefone ?? '';
?>
<!-- ESTRUTURA DO CURRÍCULO -->
<div class="cv-container">

  <!-- COLUNA DA ESQUERDA -->
  <aside class="sidebar">
    <!-- Foto e Nome -->
    <div class="profile-section">
      <?php if ($fotoPerfil !== ''): ?>
        <img
          src="<?= htmlspecialchars($fotoPerfil, ENT_QUOTES, 'UTF-8') ?>"
          alt="<?= htmlspecialchars($nome !== '' ? $nome : 'Foto de perfil', ENT_QUOTES, 'UTF-8') ?>"
          class="avatar"
        >
      <?php else: ?>
        <img
          src="/htdocs/site_pessoal/public/img/rosiane.jpeg"
          alt="<?= htmlspecialchars($nome !== '' ? $nome : 'Rosiane Passos', ENT_QUOTES, 'UTF-8') ?>"
          class="avatar"
        >
      <?php endif; ?>
      <h1 class="profile-name"><?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></h1>
      <p class="profile-title"><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></p>
      <a href="index.php?resource=projetos" class="btn-projetos">Portfólio</a>
    </div>

    <!-- Redes Sociais -->
    <section class="sidebar-block">
      <div class="social-links">
        <?php if (!empty($redesSociais)): ?>
          <?php foreach ($redesSociais as $rede): ?>
            <a
              href="<?= htmlspecialchars($rede->getUrl(), ENT_QUOTES, 'UTF-8') ?>"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="<?= htmlspecialchars($rede->getNome(), ENT_QUOTES, 'UTF-8') ?>"
              class="social-btn"
            >
              <i class="<?= htmlspecialchars($rede->getIcone(), ENT_QUOTES, 'UTF-8') ?>"></i>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <a href="#" class="social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="social-btn" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="#" class="social-btn" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
        <?php endif; ?>
      </div>
    </section>

    <!-- Contato -->
    <section class="sidebar-block">
      <h2 class="sidebar-title-contact">Contato</h2>

      <?php if (!empty($perfil)): ?>
        <ul class="contact-list">
          <?php if ($perfil->getEmailContato() !== ''): ?>
            <li>
              <p><i class="fa-solid fa-envelope"></i><?= htmlspecialchars($perfil->getEmailContato(), ENT_QUOTES, 'UTF-8') ?></p>
            </li>
          <?php endif; ?>

          <?php if ($perfil->getTelefone() !== ''): ?>
            <li>
              <p><i class="fa-solid fa-phone"></i><?= htmlspecialchars($perfil->getTelefone(), ENT_QUOTES, 'UTF-8') ?></p>
            </li>
          <?php endif; ?>
        </ul>
      <?php endif; ?>
    </section>

    <hr class="divider">

    <!-- Formação Acadêmica -->
    <div>
      <h2 class="sidebar-block-title">Formação</h2>
      <?php if (!empty($formacoes)): ?>
        <?php foreach ($formacoes as $item): ?>
          <?php
            if (is_array($item)) {
                $cursoItem = $item['nome_curso'] ?? $item['curso'] ?? '';
                $nivelItem = $item['nivel'] ?? '';
                $especializacaoItem = $item['especializacao'] ?? '';
                $instituicaoItem = $item['instituicao'] ?? '';
            } else {
                $cursoItem = method_exists($item, 'getNomeCurso') ? $item->getNomeCurso() : '';
                $nivelItem = method_exists($item, 'getNivel') ? $item->getNivel() : '';
                $especializacaoItem = method_exists($item, 'getEspecializacao') ? $item->getEspecializacao() : '';
                $instituicaoItem = method_exists($item, 'getInstituicao') ? $item->getInstituicao() : '';
            }
          ?>
          <div class="item-block">
            <?php if ($cursoItem !== ''): ?>
              <h3 class="title"><?= htmlspecialchars((string) $cursoItem, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>
            <?php if ($nivelItem !== ''): ?>
              <p class="subtitle"><?= htmlspecialchars((string) $nivelItem, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($instituicaoItem !== ''): ?>
              <p class="subtitle"><?= htmlspecialchars((string) $instituicaoItem, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($especializacaoItem !== ''): ?>
              <p class="subtitle"><?= htmlspecialchars((string) $especializacaoItem, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="item-block">
          <h3 class="title">Sistemas de Informação</h3>
          <p class="subtitle">UNIPAM</p>
          <p class="subtitle">Graduação</p>
          <p class="subtitle">Bacharel</p>
        </div>
      <?php endif; ?>
    </div>

    <hr class="divider">

    <!-- Idiomas -->
    <div>
      <h2 class="sidebar-block-title">Idiomas</h2>
      <div class="languages-container">
        <?php if (!empty($idiomas)): ?>
          <?php foreach ($idiomas as $item): ?>
            <?php
              $idiomaNome = is_array($item) ? ($item['idioma'] ?? '') : $item->getIdioma();
              $idiomaNivel = is_array($item) ? ($item['nivel'] ?? 0) : $item->getNivel();
              $nivel = max(0, min(100, (int) preg_replace('/\D/', '', (string) $idiomaNivel)));
            ?>
            <div class="lang-item">
              <span><?= htmlspecialchars((string) $idiomaNome, ENT_QUOTES, 'UTF-8') ?></span>
              <div class="progress-bar-bg">
                <div class="progress-bar-fill" style="width: <?= $nivel ?>%;"></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="lang-item">
            <span>English</span>
            <div class="progress-bar-bg">
              <div class="progress-bar-fill" style="width: 100%;"></div>
            </div>
          </div>
          <div class="lang-item">
            <span>Spanish</span>
            <div class="progress-bar-bg">
              <div class="progress-bar-fill" style="width: 70%;"></div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </aside>

  <!-- COLUNA DA DIREITA -->
  <main class="main-content">

    <!-- Resumo -->
    <section class="content-block" id="summary">
      <h2 class="section-title">Resumo</h2>
      <p class="summary-text">
        <?= nl2br(htmlspecialchars($resumo, ENT_QUOTES, 'UTF-8')) ?>
      </p>
    </section>

    <!-- Experiência -->
    <section class="content-block" id="experience">
      <h2 class="section-title">Experiência</h2>
      <div class="timeline">

        <?php if (!empty($experiencias)): ?>
          <?php foreach ($experiencias as $exp): ?>
            <?php
              if (is_array($exp)) {
                  $periodo = trim((string) ($exp['periodo'] ?? ''));
                  $empresa = trim((string) ($exp['empresa'] ?? ''));
                  $cargo   = trim((string) ($exp['cargo'] ?? ''));
                  $desc    = trim((string) ($exp['descricao_cargo'] ?? $exp['descricao'] ?? ''));
              } else {
                  $periodo = trim($exp->getPeriodo());
                  $empresa = trim($exp->getEmpresa());
                  $cargo   = trim($exp->getCargo());
                  $desc    = trim($exp->getDescricao());
              }
            ?>
            <div class="timeline-item">
              <div class="timeline-date">
                <?php if ($periodo !== ''): ?>
                  <span class="period"><?= nl2br(htmlspecialchars($periodo, ENT_QUOTES, 'UTF-8')) ?></span>
                <?php endif; ?>
                <?php if ($empresa !== ''): ?>
                  <span class="company"><?= htmlspecialchars($empresa, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
              </div>
              <div class="timeline-details">
                <?php if ($cargo !== ''): ?>
                  <h3 class="role"><?= htmlspecialchars($cargo, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>
                <?php if ($desc !== ''): ?>
                  <p class="desc"><?= nl2br(htmlspecialchars($desc, ENT_QUOTES, 'UTF-8')) ?></p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="timeline-item">
            <div class="timeline-date">
              <span class="period">2020 -<br>Present</span>
              <span class="company">Company</span>
            </div>
            <div class="timeline-details">
              <h3 class="role">UX/UI Designer</h3>
              <p class="desc">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sed dolores aperiam tenetur
                perferendis inventore ipsum temporibus iure quis enim officia.</p>
            </div>
          </div>

          <div class="timeline-item">
            <div class="timeline-date">
              <span class="period">2018 - 2020</span>
              <span class="company">Company</span>
            </div>
            <div class="timeline-details">
              <h3 class="role">Junior UI Designer</h3>
              <p class="desc">Lorem ipsum dolor sit amet consectetur adipisicing elit. Culpa atque quos corporis placeat
                repellat provident.</p>
            </div>
          </div>
        <?php endif; ?>

      </div>
    </section>

    <!-- Competências -->
    <section class="content-block sobre-full-width" id="sobre-competencias">
      <h2 class="section-title">Competências</h2>

      <?php if (!empty($competencias)): ?>
        <div class="skills-grid">
          <?php foreach ($competencias as $competencia): ?>
            <?php
              $tituloSkill = is_array($competencia)
                  ? ($competencia['titulo_competencia'] ?? $competencia['titulo'] ?? $competencia['nome'] ?? '')
                  : (method_exists($competencia, 'getTituloCompetencia') ? $competencia->getTituloCompetencia() : '');
            ?>
            <?php if (trim((string) $tituloSkill) !== ''): ?>
              <div class="skill-card">
                <div class="skill-header">
                  <span class="skill-name"><?= htmlspecialchars((string) $tituloSkill, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <?php
        $competenciasExemplo = [
            'PHP',
            'Laravel',
            'HTML',
            'CSS',
            'MySQL',
            'Marketing',
            'Gestão',
        ];
        ?>
        <div class="skills-grid">
          <?php foreach ($competenciasExemplo as $skill): ?>
            <div class="skill-card">
              <div class="skill-header">
                <span class="skill-name"><?= htmlspecialchars($skill, ENT_QUOTES, 'UTF-8') ?></span>
              </div>
            </div>
          <?php endforeach; ?>
          </div>
      <?php endif; ?>
         <div class="sobre-ver-tudo-wrap">
      <a href="index.php?action=sobre" class="btn-ver-tudo">
        <span>Ver tudo sobre mim</span>
        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
      </a>
    </div>
  </div>
    </section>


 
</section>
  </main>

</div>
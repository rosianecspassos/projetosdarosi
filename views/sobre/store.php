<?php
$cursos = $cursos ?? [];
$competencias = $competencias ?? [];
$formacoes = $formacoes ?? [];
$experiencias = $experiencias ?? [];
$idiomas = $idiomas ?? [];
?>

<main class="main-content sobre-page">
  <header class="sobre-intro">
    <span class="sobre-eyebrow">PORTFÓLIO PROFISSIONAL</span>
    <h1>Sobre mim</h1>
    <p>Minha trajetória, formação e conhecimentos</p>
    <span class="sobre-intro-line" aria-hidden="true"></span>
  </header>

  <div class="sobre-main-grid">

    <!-- COLUNA ESQUERDA: Experiência -->
    <div class="sobre-coluna-esquerda">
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
    </div>

    <!-- COLUNA DIREITA: Formação (em cima) e Idiomas (logo abaixo) -->
    <aside class="sobre-coluna-direita">

      <!-- Formação Acadêmica -->
      <section class="content-block" id="sobre-formacoes">
        <h2 class="section-title">Formação</h2>

        <?php if (!empty($formacoes)): ?>
          <div class="formacoes-lista">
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
              <div class="item-block-formacao">
                <?php if ($cursoItem !== ''): ?>
                  <h3 class="formacao-curso"><?= htmlspecialchars((string) $cursoItem, ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>

                <?php if ($instituicaoItem !== ''): ?>
                  <p class="formacao-instituicao"><?= htmlspecialchars((string) $instituicaoItem, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($nivelItem !== '' || $especializacaoItem !== ''): ?>
                  <p class="formacao-meta">
                    <?= htmlspecialchars((string) $nivelItem, ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($nivelItem !== '' && $especializacaoItem !== ''): ?> • <?php endif; ?>
                    <?= htmlspecialchars((string) $especializacaoItem, ENT_QUOTES, 'UTF-8') ?>
                  </p>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="formacoes-lista">
            <div class="item-block-formacao">
              <h3 class="formacao-curso">Sistemas de Informação</h3>
              <p class="formacao-instituicao">UNIPAM</p>
              <p class="formacao-meta">Graduação • Bacharel</p>
            </div>
          </div>
        <?php endif; ?>
      </section>

      <!-- Idiomas -->
      <section class="content-block" id="sobre-idiomas">
        <h2 class="section-title">Idiomas</h2>

        <div class="languages-container">
          <?php if (!empty($idiomas)): ?>
            <?php foreach ($idiomas as $item): ?>
              <?php
                $idiomaNome = is_array($item) ? ($item['idioma'] ?? '') : $item->getIdioma();
                $idiomaNivel = is_array($item) ? ($item['nivel'] ?? 0) : $item->getNivel();
                $nivel = max(0, min(100, (int) preg_replace('/\D/', '', (string) $idiomaNivel)));
              ?>
              <div class="lang-item">
                <div class="lang-header">
                  <span><?= htmlspecialchars((string) $idiomaNome, ENT_QUOTES, 'UTF-8') ?></span>
                  <span class="lang-percent"><?= $nivel ?>%</span>
                </div>
                <div class="progress-bar-bg">
                  <div class="progress-bar-fill" style="width: <?= $nivel ?>%;"></div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="lang-item">
              <div class="lang-header">
                <span>English</span>
                <span class="lang-percent">100%</span>
              </div>
              <div class="progress-bar-bg">
                <div class="progress-bar-fill" style="width: 100%;"></div>
              </div>
            </div>
            <div class="lang-item">
              <div class="lang-header">
                <span>Spanish</span>
                <span class="lang-percent">70%</span>
              </div>
              <div class="progress-bar-bg">
                <div class="progress-bar-fill" style="width: 70%;"></div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </section>

    </aside>

    <!-- LARGURA TOTAL (TODAS AS COLUNAS): Cursos -->
    <section class="content-block sobre-full-width" id="sobre-cursos">
      <h2 class="section-title">Cursos</h2>

      <?php if (!empty($cursos)): ?>
        <div class="cursos-grid">
          <?php foreach ($cursos as $curso): ?>
            <article class="curso-card">
              <div class="curso-topo">
                <?php if ($curso->getIcone() !== ''): ?>
                  <span class="curso-icone">
                    <i class="<?= htmlspecialchars($curso->getIcone(), ENT_QUOTES, 'UTF-8') ?>"></i>
                  </span>
                <?php endif; ?>
                <h3 class="curso-nome"><?= htmlspecialchars($curso->getNomeCurso(), ENT_QUOTES, 'UTF-8') ?></h3>
              </div>

              <p class="curso-instituicao">
                <strong>Instituição:</strong> <?= htmlspecialchars($curso->getNomeInstituicao(), ENT_QUOTES, 'UTF-8') ?>
              </p>

              <?php if ($curso->getCertificacao() !== ''): ?>
                <p class="curso-certificacao">
                  <strong>Certificação:</strong> <?= htmlspecialchars($curso->getCertificacao(), ENT_QUOTES, 'UTF-8') ?>
                </p>
              <?php endif; ?>

              <?php if ($curso->getDescricaoCurso() !== ''): ?>
                <p class="curso-desc"><?= nl2br(htmlspecialchars($curso->getDescricaoCurso(), ENT_QUOTES, 'UTF-8')) ?></p>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="cursos-grid">
          <article class="curso-card">
            <div class="curso-topo">
              <span class="curso-icone">
                <i class="fa-solid fa-graduation-cap"></i>
              </span>
              <h3 class="curso-nome">Curso profissionalizante</h3>
            </div>
            <p class="curso-instituicao">
              <strong>Instituição:</strong> Instituição exemplo
            </p>
            <p class="curso-certificacao">
              <strong>Certificação:</strong> Certificado de conclusão
            </p>
            <p class="curso-desc">Formação complementar em desenvolvimento web, arquitetura e boas práticas.</p>
          </article>

          <article class="curso-card">
            <div class="curso-topo">
              <span class="curso-icone">
                <i class="fa-solid fa-book-open"></i>
              </span>
              <h3 class="curso-nome">Outros cursos</h3>
            </div>
            <p class="curso-instituicao">
              <strong>Instituição:</strong> Instituição exemplo
            </p>
            <p class="curso-certificacao">
              <strong>Certificação:</strong> Formação livre
            </p>
            <p class="curso-desc">Atualizações contínuas em programação, bancos de dados e marketing digital.</p>
          </article>
        </div>
      <?php endif; ?>
    </section>

    <!-- LARGURA TOTAL (TODAS AS COLUNAS): Competências -->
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
    </section>

  </div>
</main>
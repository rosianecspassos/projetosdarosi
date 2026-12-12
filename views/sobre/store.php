<?php
$cursos = $cursos ?? [];
$competencias = $competencias ?? [];
$formacoes = $formacoes ?? [];
$experiencias = $experiencias ?? [];
$idiomas = $idiomas ?? [];
?>

<main class="main-content sobre-page">
  <header class="sobre-intro">
    <span class="sobre-eyebrow">Rosiane Cristina</span>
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

          <?php
          $experienciasValidas = [];
          if (!empty($experiencias)) {
            foreach ($experiencias as $exp) {
              if (is_array($exp)) {
                $periodo = trim((string) ($exp['periodo'] ?? ''));
                $empresa = trim((string) ($exp['empresa'] ?? ''));
                $cargo = trim((string) ($exp['cargo'] ?? ''));
                $desc = trim((string) ($exp['descricao_cargo'] ?? $exp['descricao'] ?? ''));
              } else {
                $periodo = trim((string) (method_exists($exp, 'getPeriodo') ? $exp->getPeriodo() : ''));
                $empresa = trim((string) (method_exists($exp, 'getEmpresa') ? $exp->getEmpresa() : ''));
                $cargo = trim((string) (method_exists($exp, 'getCargo') ? $exp->getCargo() : ''));
                $desc = trim((string) (method_exists($exp, 'getDescricao') ? $exp->getDescricao() : ''));
              }

              if ($periodo === '' && $empresa === '' && $cargo === '' && $desc === '') {
                continue;
              }

              $experienciasValidas[] = [
                'periodo' => $periodo,
                'empresa' => $empresa,
                'cargo' => $cargo,
                'desc' => $desc,
              ];
            }
          }
          ?>

          <?php if (!empty($experienciasValidas)): ?>
            <?php foreach ($experienciasValidas as $expItem): ?>
              <div class="timeline-item">
                <div class="timeline-date">
                  <?php if ($expItem['periodo'] !== ''): ?>
                    <span class="period"><?= nl2br(htmlspecialchars($expItem['periodo'], ENT_QUOTES, 'UTF-8')) ?></span>
                  <?php endif; ?>
                  <?php if ($expItem['empresa'] !== ''): ?>
                    <span class="company"><?= htmlspecialchars($expItem['empresa'], ENT_QUOTES, 'UTF-8') ?></span>
                  <?php endif; ?>
                </div>
                <div class="timeline-details">
                  <?php if ($expItem['cargo'] !== ''): ?>
                    <h3 class="role"><?= htmlspecialchars($expItem['cargo'], ENT_QUOTES, 'UTF-8') ?></h3>
                  <?php endif; ?>
                  <?php if ($expItem['desc'] !== ''): ?>
                    <p class="desc"><?= nl2br(htmlspecialchars($expItem['desc'], ENT_QUOTES, 'UTF-8')) ?></p>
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

        <?php
        $formacoesValidas = [];
        if (!empty($formacoes)) {
          foreach ($formacoes as $item) {
            if (is_array($item)) {
              $cursoItem = trim((string) ($item['nome_curso'] ?? $item['curso'] ?? ''));
              $nivelItem = trim((string) ($item['nivel'] ?? ''));
              $especializacaoItem = trim((string) ($item['especializacao'] ?? ''));
              $instituicaoItem = trim((string) ($item['instituicao'] ?? ''));
            } else {
              $cursoItem = trim((string) (method_exists($item, 'getNomeCurso') ? $item->getNomeCurso() : ''));
              $nivelItem = trim((string) (method_exists($item, 'getNivel') ? $item->getNivel() : ''));
              $especializacaoItem = trim((string) (method_exists($item, 'getEspecializacao') ? $item->getEspecializacao() : ''));
              $instituicaoItem = trim((string) (method_exists($item, 'getInstituicao') ? $item->getInstituicao() : ''));
            }

            if ($cursoItem === '' && $instituicaoItem === '' && $nivelItem === '' && $especializacaoItem === '') {
              continue;
            }

            $formacoesValidas[] = [
              'curso' => $cursoItem,
              'instituicao' => $instituicaoItem,
              'nivel' => $nivelItem,
              'especializacao' => $especializacaoItem,
            ];
          }
        }
        ?>

        <?php if (!empty($formacoesValidas)): ?>
          <div class="formacoes-lista">
            <?php foreach ($formacoesValidas as $formItem): ?>
              <div class="item-block-formacao">
                <?php if ($formItem['curso'] !== ''): ?>
                  <h3 class="formacao-curso"><?= htmlspecialchars($formItem['curso'], ENT_QUOTES, 'UTF-8') ?></h3>
                <?php endif; ?>

                <?php if ($formItem['instituicao'] !== ''): ?>
                  <p class="formacao-instituicao"><?= htmlspecialchars($formItem['instituicao'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($formItem['nivel'] !== '' || $formItem['especializacao'] !== ''): ?>
                  <p class="formacao-meta">
                    <?= htmlspecialchars($formItem['nivel'], ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($formItem['nivel'] !== '' && $formItem['especializacao'] !== ''): ?> • <?php endif; ?>
                    <?= htmlspecialchars($formItem['especializacao'], ENT_QUOTES, 'UTF-8') ?>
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
          <?php
          $idiomasValidos = [];
          if (!empty($idiomas)) {
            foreach ($idiomas as $item) {
              $idiomaNome = trim((string) (is_array($item) ? ($item['nome_idioma'] ?? '') : $item->getNomeIdioma()));
              $idiomaNivel = is_array($item) ? ($item['nivel_idioma'] ?? 0) : $item->getNivelIdioma();
              $nivel_idioma = max(0, min(100, (int) preg_replace('/\D/', '', (string) $idiomaNivel)));

              if ($idiomaNome === '') {
                continue;
              }

              $idiomasValidos[] = [
                'nome' => $idiomaNome,
                'nivel' => $nivel_idioma,
              ];
            }
          }
          ?>

          <?php if (!empty($idiomasValidos)): ?>
            <?php foreach ($idiomasValidos as $langItem): ?>
              <div class="lang-item">
                <div class="lang-header">
                  <span><?= htmlspecialchars($langItem['nome'], ENT_QUOTES, 'UTF-8') ?></span>
                  <span class="lang-percent"><?= $langItem['nivel'] ?>%</span>
                </div>
                <div class="progress-bar-bg">
                  <div class="progress-bar-fill" style="width: <?= $langItem['nivel'] ?>%;"></div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="lang-item">
              <div class="lang-header">
                <span>Inglês</span>
                <span class="lang-percent">100%</span>
              </div>
              <div class="progress-bar-bg">
                <div class="progress-bar-fill" style="width: 100%;"></div>
              </div>
            </div>
            <div class="lang-item">
              <div class="lang-header">
                <span>Espanhol</span>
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

      <?php
      $competenciasValidas = [];
      if (!empty($competencias)) {
        foreach ($competencias as $competencia) {
          $tituloSkill = is_array($competencia)
            ? ($competencia['titulo_competencia'] ?? $competencia['titulo'] ?? $competencia['nome'] ?? '')
            : (method_exists($competencia, 'getTituloCompetencia') ? $competencia->getTituloCompetencia() : '');
          $tituloSkill = trim((string) $tituloSkill);

          if ($tituloSkill !== '') {
            $competenciasValidas[] = $tituloSkill;
          }
        }
      }
      ?>

      <?php if (!empty($competenciasValidas)): ?>
        <div class="skills-grid">
          <?php foreach ($competenciasValidas as $tituloSkill): ?>
            <div class="skill-card">
              <div class="skill-header">
                <span class="skill-name"><?= htmlspecialchars($tituloSkill, ENT_QUOTES, 'UTF-8') ?></span>
              </div>
            </div>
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


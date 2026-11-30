<?php
$cursos = $cursos ?? [];
$competencias = $competencias ?? [];
$formacoes = $formacoes ?? [];
$experiencias = $experiencias ?? [];
?>

<main class="main-content">
    <section class="content-block" id="sobre-cursos">
        <h2 class="section-title">Cursos</h2>

        <?php if (!empty($cursos)): ?>
            <div class="cursos-lista">
                <?php foreach ($cursos as $curso): ?>
                    <article class="curso-item">
                        <?php if ($curso->getIcone() !== ''): ?>
                            <i class="<?= htmlspecialchars($curso->getIcone(), ENT_QUOTES, 'UTF-8') ?>"></i>
                        <?php endif; ?>

                        <h3><?= htmlspecialchars($curso->getNomeCurso(), ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><strong>Instituição:</strong> <?= htmlspecialchars($curso->getNomeInstituicao(), ENT_QUOTES, 'UTF-8') ?></p>

                        <?php if ($curso->getCertificacao() !== ''): ?>
                            <p><strong>Certificação:</strong> <?= htmlspecialchars($curso->getCertificacao(), ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <?php if ($curso->getDescricaoCurso() !== ''): ?>
                            <p><?= nl2br(htmlspecialchars($curso->getDescricaoCurso(), ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhum curso cadastrado ainda.</p>
        <?php endif; ?>
    </section>

    <section class="content-block" id="sobre-competencias">
        <h2 class="section-title">Competências</h2>

        <?php if (!empty($competencias)): ?>
            <div class="skills-list">
                <?php foreach ($competencias as $competencia): ?>
                    <div class="skill-item">
                        <span class="skill-name">
                            <?= htmlspecialchars($competencia->getTituloCompetencia(), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="skill-level">
                            <?= htmlspecialchars($competencia->getNivelCompetencia(), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhuma competência cadastrada ainda.</p>
        <?php endif; ?>
    </section>

    <section class="content-block" id="sobre-formacoes">
        <h2 class="section-title">Formação Acadêmica</h2>

        <?php if (!empty($formacoes)): ?>
            <div class="formacoes-lista">
                <?php foreach ($formacoes as $formacao): ?>
                    <article class="formacao-item">
                        <h3><?= htmlspecialchars($formacao->getNomeCurso(), ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><strong>Instituição:</strong> <?= htmlspecialchars($formacao->getInstituicao(), ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Nível:</strong> <?= htmlspecialchars($formacao->getNivel(), ENT_QUOTES, 'UTF-8') ?></p>
                        <?php if ($formacao->getEspecializacao() !== ''): ?>
                            <p><strong>Especialização:</strong> <?= htmlspecialchars($formacao->getEspecializacao(), ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhuma formação cadastrada ainda.</p>
        <?php endif; ?>
    </section>

    <section class="content-block" id="sobre-experiencias" style="margin-bottom: 0;">
        <h2 class="section-title">Experiência</h2>

        <?php if (!empty($experiencias)): ?>
            <div class="timeline">
                <?php foreach ($experiencias as $experiencia): ?>
                    <div class="timeline-item">
                        <div class="timeline-date">
                            <?= htmlspecialchars($experiencia->getPeriodo(), ENT_QUOTES, 'UTF-8') ?>
                            <span><?= htmlspecialchars($experiencia->getEmpresa(), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="timeline-details">
                            <h3 class="role"><?= htmlspecialchars($experiencia->getCargo(), ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="desc"><?= nl2br(htmlspecialchars($experiencia->getDescricao(), ENT_QUOTES, 'UTF-8')) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhuma experiência cadastrada ainda.</p>
        <?php endif; ?>
    </section>
</main>
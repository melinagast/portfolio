<?php $d = $args['data']; ?>
<section data-module="skills">
    <div class="title-wrap">
        <h2><?= esc_html($d['title']) ?></h2>
    </div>

    <div class="intro-grid">
    <?php foreach (preg_split('/\R{2,}/', trim($d['intro'])) as $para) : ?>
        <p class="skills-intro"><?= nl2br(esc_html($para)) ?></p>
    <?php endforeach; ?>
    </div>

    <div class="skill-cards">
        <?php foreach ($d['gruppen'] as $g) : ?>
            <details class="skill-card">
                <summary><h3><?= esc_html($g['titel']) ?></h3><span class="count"><?= count($g['punkte']) ?></span></summary>
                <ul class="tools">
                    <?php foreach ($g['punkte'] as $punkt) : ?><li><?= esc_html($punkt) ?></li><?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>

        <?php if (!empty($d['qualis'])) : ?>
            <details class="skill-card wide">
                <summary><h3>Qualifikationen</h3><span class="count"><?= count($d['qualis']) ?></span></summary>
                <ul class="tools">
                    <?php foreach ($d['qualis'] as $i) : ?><li><?= esc_html($i['titel']) ?><?php if (!empty($i['jahr'])) : ?><small><?= esc_html($i['jahr']) ?></small><?php endif; ?></li><?php endforeach; ?>
                </ul>
            </details>
        <?php endif; ?>
    </div>
</section>

<?php
$d = $args['data'];
$count = count($d['projects']);
?>
<section data-module="projekte_archiv">
    <div class="title-wrap">
        <h1 class="title"><?= esc_html($d['title']) ?></h1>
        <?php if (!empty($d['script'])) : ?><span class="script"><?= esc_html($d['script']) ?></span><?php endif; ?>
    </div>
    <p class="intro"><?= esc_html(!empty($d['text']) ? $d['text'] : $count . ' Projekte aus Web, Film, Audio, Branding, Raum und Illustration. Zu jedem gibt es das Ergebnis und den Prozess dahinter.') ?></p>
    <div class="filter" data-filter>
        <button type="button" class="pill active" data-term="all" aria-pressed="true">Alle</button>
        <?php foreach ($d['disziplinen'] as $t) : ?>
            <button type="button" class="pill" data-term="<?= esc_attr($t['slug']) ?>" aria-pressed="false"><?= esc_html($t['name']) ?></button>
        <?php endforeach; ?>
    </div>
    <div class="project-grid archive">
        <?php foreach ($d['projects'] as $p) : get_template_part('frontend/views/modules/_card', null, ['p' => $p, 'detail' => true]); endforeach; ?>
    </div>
</section>

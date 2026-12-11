<?php
// Projekt-Karte: $args['p'], $args['detail'] (Link-Text anzeigen)
$p = $args['p'];
$detail = !empty($args['detail']);
$meta = !empty($p['kartentext']) ? [$p['kartentext']] : array_filter([implode(', ', array_column($p['disziplinen'], 'name')), $p['rolle'] ?? '']);
?>
<a class="project-card" href="<?= esc_url($p['link']) ?>" data-terms="<?= esc_attr(implode(' ', array_column($p['disziplinen'], 'slug'))) ?>">
    <span class="thumb">
        <?php if ($p['vorschaubild']) : ?>
            <img src="<?= esc_url($p['vorschaubild']['src']) ?>" alt="<?= esc_attr($p['vorschaubild']['alt'] ?: $p['title']) ?>" loading="lazy">
        <?php else : ?>
            <span class="img-ph" aria-hidden="true"></span>
        <?php endif; ?>
    </span>
    <h3><?= esc_html($p['title']) ?></h3>
    <span class="meta"><?= implode('<br>', array_map('esc_html', $meta)) ?></span>
    <?php if ($detail) : ?><span class="more">Case Study ansehen →</span><?php endif; ?>
</a>

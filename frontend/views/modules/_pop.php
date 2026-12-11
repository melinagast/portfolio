<?php
// Pop-up zu einem Arbeitsfeld: $args['f']
$f = $args['f'];
$id = (int) $f['id'];
?>
<div class="pop" id="pop-<?= $id ?>" role="dialog" aria-modal="true" aria-labelledby="pop-t-<?= $id ?>" hidden>
    <div class="pop-card">
        <button type="button" class="close" data-pop-close>Schliessen</button>
        <h3 id="pop-t-<?= $id ?>"><?= esc_html($f['title']) ?></h3>
        <?php if ($f['beschreibung']) : ?><p><?= nl2br(esc_html($f['beschreibung'])) ?></p><?php endif; ?>
        <?php if ($f['schwerpunkte']) : ?>
            <p class="focus"><strong>Schwerpunkte:</strong> <?= esc_html(implode(', ', array_column($f['schwerpunkte'], 'titel'))) ?></p>
        <?php endif; ?>
        <?php if ($f['projekte']) : ?>
            <div>
                <h4>Projekte dazu</h4>
                <div class="pop-projects">
                    <?php foreach ($f['projekte'] as $p) : ?>
                        <a href="<?= esc_url($p['link']) ?>">
                            <span class="thumb"><?php if (!empty($p['img'])) : ?><img src="<?= esc_url($p['img']['src']) ?>" alt="" loading="lazy"><?php endif; ?></span>
                            <?= esc_html($p['title']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <a class="all fl" href="<?= esc_url(home_url('/arbeitsfelder/')) ?>">Alle Arbeitsfelder ansehen</a>
    </div>
</div>

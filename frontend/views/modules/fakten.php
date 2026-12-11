<?php
$d = $args['data'];
$has_text = !empty($d['text']);
// Arbeitsfelder aus dem Backend, damit ein Klick auf ein Feld ein Pop-up mit Erklärung und Projekten öffnet
$felder = [];
foreach (get_arbeitsfelder() as $f) {
    $felder[mb_strtolower(trim($f['title']))] = $f;
}
$used = [];
?>
<section data-module="fakten" class="<?= $has_text ? 'two' : '' ?>">
    <div>
        <h2><?= esc_html($d['title']) ?></h2>
        <dl>
            <?php foreach ($d['items'] as $i) : ?>
                <dt><?= esc_html($i['label']) ?></dt>
                <dd>
                    <?php if (mb_strtolower(trim($i['label'])) === 'arbeitsfelder') : ?>
                        <?php foreach (array_filter(array_map('trim', explode(',', $i['wert']))) as $name) :
                            $f = $felder[mb_strtolower($name)] ?? null;
                            if ($f) : $used[$f['id']] = $f; ?>
                                <button type="button" class="chip-btn" data-pop="<?= (int) $f['id'] ?>" aria-haspopup="dialog"><?= esc_html($name) ?></button>
                            <?php else : ?>
                                <span class="chip-btn" style="cursor:default"><?= esc_html($name) ?></span>
                            <?php endif;
                        endforeach; ?>
                    <?php else : ?>
                        <?= esc_html($i['wert']) ?>
                    <?php endif; ?>
                </dd>
            <?php endforeach; ?>
        </dl>
    </div>
    <?php if ($has_text) : ?>
        <div class="side">
            <p class="persoenlich"><?= nl2br(esc_html($d['text'])) ?></p>
            <?php if (!empty($d['button_text'])) : ?><a class="pill-link" href="<?= esc_url(home_url($d['button_link'])) ?>"><?= esc_html($d['button_text']) ?></a><?php endif; ?>
        </div>
    <?php endif; ?>

    <?php foreach ($used as $f) : ?>
        <div class="pop" id="pop-<?= (int) $f['id'] ?>" role="dialog" aria-modal="true" aria-labelledby="pop-t-<?= (int) $f['id'] ?>" hidden>
            <div class="pop-card">
                <button type="button" class="close" data-pop-close>Schliessen</button>
                <h3 id="pop-t-<?= (int) $f['id'] ?>"><?= esc_html($f['title']) ?></h3>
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
    <?php endforeach; ?>
</section>

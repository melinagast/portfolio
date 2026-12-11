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

    <?php foreach ($used as $f) : get_template_part('frontend/views/modules/_pop', null, ['f' => $f]); endforeach; ?>
</section>

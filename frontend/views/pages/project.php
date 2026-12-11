<?php
$p = get_project_by_id(get_the_ID());
$next = get_project_navigation(get_the_ID());
$sub = array_filter([implode(', ', array_column($p['disziplinen'], 'name')), $p['mitarbeit'] ?: '']);
// YouTube-Links werden als Film eingebettet (lädt erst nach Klick), alle anderen bleiben Buttons
$videos = []; $links = [];
foreach ((array) $p['links'] as $l) {
    if (preg_match('~(?:youtube\.com/watch\?(?:[^"\s]*&)?v=|youtu\.be/)([A-Za-z0-9_-]{11})~', $l['url'], $mm)) {
        $still = !empty($l['standbild']) ? get_media_by_id($l['standbild'], 'xl') : null;
        $konzept = array_values(array_filter(array_map(fn($gid) => get_media_by_id($gid, 'xl'), (array) ($l['konzept'] ?? []))));
        $videos[] = ['id' => $mm[1], 'titel' => $l['titel'], 'still' => $still ? $still['src'] : '', 'konzept' => $konzept];
    }
    else { $links[] = $l; }
}
?>
<?php
$links_html = '';
if ($links || $p['pdf']) {
    ob_start(); ?>
<div class="project-links">
    <?php if ($p['pdf']) : ?><a class="pill-link" href="<?= esc_url($p['pdf']) ?>" target="_blank" rel="noopener">PDF ansehen ↗</a><?php endif; ?>
    <?php foreach ($links as $l) : ?>
        <a class="pill-link" href="<?= esc_url($l['url']) ?>" target="_blank" rel="noopener"><?= esc_html($l['titel']) ?> ↗</a>
    <?php endforeach; ?>
</div>
<?php $links_html = ob_get_clean();
}
?>
<main data-page="project">
    <?php $slides = array_values(array_filter(array_merge([$p['ergebnis_bild']], $p['galerie']))); ?>
    <section class="project-top<?= $slides ? ' has-img' : '' ?>">
        <div class="top-text">
            <div class="head-text">
                <p class="tags"><?= implode('<br>', array_map('esc_html', $sub)) ?></p>
                <h1 class="title"><?= esc_html($p['title']) ?></h1>
                <?php if ($p['rolle']) : ?><p class="rolle">Rolle: <?= esc_html($p['rolle']) ?></p><?php endif; ?>
            </div>
            <div class="einleitung"><?= $p['einleitung'] ?></div>
            <?php if ($p['aufgaben']) : ?>
                <div><h3>Meine Aufgaben</h3><ul class="aufgaben" aria-label="Aufgaben"><?php foreach ($p['aufgaben'] as $i) : ?><li><?= esc_html($i['aufgabe']) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <?php if (!$slides) echo $links_html; ?>
        </div>
        <?php if ($slides) : ?>
            <div class="top-media">
                <?php $hochformat = (bool) array_filter($slides, function ($s) { return !empty($s['video']); }); ?>
                <figure class="top-img<?= $hochformat ? ' hochformat' : '' ?>" data-slider>
                    <div class="slides">
                        <?php foreach ($slides as $n => $sl) : ?>
                            <?php if (!empty($sl['video'])) : ?>
                                <div class="vslide"><video src="<?= esc_url($sl['src']) ?>" playsinline loop preload="metadata" aria-label="<?= esc_attr($sl['alt']) ?>"></video><span class="vplay" aria-hidden="true"></span></div>
                            <?php else : ?>
                                <img src="<?= esc_url($sl['src']) ?>" alt="<?= esc_attr($sl['alt']) ?>"<?= $n ? ' loading="lazy"' : '' ?>>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($slides) > 1) : ?>
                        <button type="button" class="s-btn prev" aria-label="Vorheriges Bild">←</button>
                        <button type="button" class="s-btn next" aria-label="Nächstes Bild">→</button>
                        <span class="s-dots" aria-hidden="true"><?php foreach ($slides as $n => $sl) : ?><i class="<?= $n ? '' : 'on' ?>"></i><?php endforeach; ?></span>
                    <?php endif; ?>
                </figure>
                <?= $links_html ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($videos) : ?>
    <section class="project-videos" aria-label="Filme">
        <?php foreach ($videos as $v) : ?>
            <div class="video-item">
                <figure class="video-embed" data-yt="<?= esc_attr($v['id']) ?>">
                    <button type="button" aria-label="<?= esc_attr($v['titel']) ?> abspielen"<?= $v['still'] ? ' class="has-still" style="background-image:url(' . esc_url($v['still']) . ')"' : '' ?>>
                        <span class="play" aria-hidden="true"></span>
                        <?php if (!$v['still']) : ?><span class="vtitle"><?= esc_html($v['titel']) ?></span><?php endif; ?>
                        <span class="vhint">Film abspielen (lädt von YouTube)</span>
                    </button>
                    <figcaption><?= esc_html($v['titel']) ?></figcaption>
                </figure>
                <?php if ($v['konzept']) : ?>
                    <details class="concept">
                        <summary>Konzept ansehen <span class="count"><?= count($v['konzept']) ?> Seiten</span></summary>
                        <figure class="top-img" data-slider>
                            <div class="slides">
                                <?php foreach ($v['konzept'] as $n => $sl) : ?>
                                    <img src="<?= esc_url($sl['src']) ?>" alt="<?= esc_attr($sl['alt']) ?>" loading="lazy">
                                <?php endforeach; ?>
                            </div>
                            <?php if (count($v['konzept']) > 1) : ?>
                                <button type="button" class="s-btn prev" aria-label="Vorherige Seite">←</button>
                                <button type="button" class="s-btn next" aria-label="Nächste Seite">→</button>
                                <span class="s-dots" aria-hidden="true"><?php foreach ($v['konzept'] as $n => $sl) : ?><i class="<?= $n ? '' : 'on' ?>"></i><?php endforeach; ?></span>
                            <?php endif; ?>
                        </figure>
                    </details>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <?php if ($next) : ?>
        <a class="next-project" href="<?= esc_url($next['link']) ?>"><small>Nächstes Projekt</small><span><?= esc_html($next['title']) ?> →</span></a>
    <?php endif; ?>
</main>

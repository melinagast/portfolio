<?php
// Gemeinsames Band: $args['felder'], $args['mode'] = 'link' | 'field' (Detail auf der Seite) | 'pop' (Pop-up)
$felder = $args['felder'];
$mode = $args['mode'] ?? (!empty($args['interactive']) ? 'field' : 'link');
?>
<div class="marquee" data-marquee>
    <div class="marquee-track">
        <?php for ($loop = 0; $loop < 2; $loop++) : foreach ($felder as $f) :
            $attrs = $mode === 'field' ? 'button type="button" data-field="' . (int) $f['id'] . '"'
                : ($mode === 'pop' ? 'button type="button" data-pop="' . (int) $f['id'] . '" aria-haspopup="dialog"'
                : 'a href="' . esc_url(home_url('/arbeitsfelder/')) . '"');
            $tag = $mode === 'link' ? 'a' : 'button'; ?>
            <<?= $attrs ?> class="tile" <?= $loop ? 'aria-hidden="true" tabindex="-1"' : '' ?>>
                <span class="box"><?php if ($f['icon']) : ?><img src="<?= esc_url($f['icon']['src']) ?>" alt=""><?php endif; ?></span>
                <span class="label"><?= esc_html($f['title']) ?></span>
            </<?= $tag ?>>
        <?php endforeach; endfor; ?>
    </div>
</div>

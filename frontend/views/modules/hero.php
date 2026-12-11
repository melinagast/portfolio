<?php $d = $args['data']; ?>
<section data-module="hero">
    <div class="hero-text">
        <h1 class="hero-title"><?= esc_html($d['title']) ?></h1>
        <?php if ($d['text']) : ?><p><?= esc_html($d['text']) ?></p><?php endif; ?>
        <p class="hero-meta" aria-hidden="true"><span>Portfolio <?= esc_html(date('Y')) ?></span><span>Scrollen ↓</span></p>
    </div>
    <?php if (!empty($d['image'])) : ?>
        <img class="hero-image" src="<?= esc_url($d['image']['src']) ?>" alt="<?= esc_attr($d['image']['alt']) ?>">
    <?php endif; ?>
</section>

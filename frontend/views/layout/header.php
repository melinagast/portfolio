<?php
$menu = get_menu_by_slug('main');
?>
<div class="bg" aria-hidden="true">
    <div class="bg-in"><i></i><i></i><i></i><i></i><i></i><i></i><i class="m1"></i><i class="m2"></i></div>
</div>
<?php if (is_front_page()) : ?>
    <div class="site-intro" aria-hidden="true"><?php get_template_part('frontend/views/layout/_wordmark'); ?></div>
<?php endif; ?>
<header data-layout="header">
    <a class="logo-link wmh" href="<?= esc_url(home_url('/')) ?>" aria-label="Melina Gast, zur Startseite"><?php get_template_part('frontend/views/layout/_wordmark'); ?></a>
    <button type="button" class="nav-toggle" aria-label="Menü öffnen" aria-expanded="false" aria-controls="hauptmenue"><span></span><span></span><span></span></button>
    <nav class="nav-container" id="hauptmenue" aria-label="Hauptnavigation">
        <ul class="nav">
            <?php foreach ($menu as $item) : ?>
                <li class="nav-item"><a target="<?= esc_attr($item['target']) ?>" href="<?= esc_url($item['url']) ?>"><?= esc_html($item['title']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>

<?php
$menu = get_menu_by_slug('legals');
$socials = get_global_socials();
$foot = get_global_footer();
$mail = get_global_email();
?>
<footer data-layout="footer">
    <div class="blobs" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="inner">
        <h2 class="claim"><?= esc_html($foot['claim']) ?></h2>
        <?php if ($mail && !is_page('kontakt')) : ?>
            <a class="mail fl" href="mailto:<?= esc_attr($mail) ?>"><?= esc_html($mail) ?></a>
        <?php endif; ?>
        <div class="bottom">
            <a class="wmh" href="<?= esc_url(home_url('/')) ?>" aria-label="Melina Gast, zur Startseite"><?php get_template_part('frontend/views/layout/_wordmark'); ?></a>
            <span class="links">
                <?php foreach ($socials as $item) : ?>
                    <a class="social fl" target="_blank" rel="noopener" href="<?= esc_url($item['link']) ?>" aria-label="<?= esc_attr($item['title']) ?>">
                        <?php if ($item['icon']) : ?><img src="<?= esc_url($item['icon']['src']) ?>" alt=""><?php else : ?><?= esc_html($item['title']) ?><?php endif; ?>
                    </a>
                <?php endforeach; ?>
                <ul class="legal"><?php foreach ($menu as $item) : ?><li><a class="fl" href="<?= esc_url($item['url']) ?>"><?= esc_html($item['title']) ?></a></li><?php endforeach; ?></ul>
                <span class="copy"><?= esc_html($foot['copyright']) ?></span>
            </span>
        </div>
    </div>
</footer>

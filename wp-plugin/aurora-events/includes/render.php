<?php

// A mixed PHP/HTML template helper. The inline HTML must be blanked by the sanitizer so its text
// doesn't distort the structural model; only the PHP function is captured.

function aurora_events_render_badge($badge)
{
    ob_start(); ?>
    <div class="aurora-event-badge">
        <?php echo $badge; ?>
        <ul>
            <?php foreach (['a', 'b', 'c'] as $x): ?>
                <li><?= esc_html($x) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
    return ob_get_clean();
}

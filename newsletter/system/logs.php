<?php
/** @var NewsletterSystemAdmin $this */
/** @var NewsletterControls $controls */
/** @var wpfb $wpdb */
defined('ABSPATH') || exit;

if ($controls->is_action('delete_logs')) {
    $files = glob(WP_CONTENT_DIR . '/logs/newsletter/*.txt');
    foreach ($files as $file) {
        if (is_file($file))
            unlink($file);
    }
    $secret = NewsletterModule::get_token(8);
    update_option('newsletter_logger_secret', $secret);
    $controls->messages = 'Logs deleted';
}

if ($controls->is_action('reset_upgrade_error')) {
    update_option('newsletter_upgrade_error', '', false);
}
?>

<style>
<?php include __DIR__ . '/css/system.css' ?>
</style>

<div class="wrap tnp-system tnp-system-logs" id="tnp-wrap">

    <?php include NEWSLETTER_ADMIN_HEADER; ?>

    <div id="tnp-heading">

<!--        <h2><?php _e('System', 'newsletter') ?></h2>-->
        <?php include __DIR__ . '/nav.php' ?>

    </div>

    <div id="tnp-body">
        <?php $controls->show(); ?>

        <form method="post" action="">
            <?php $controls->init(); ?>

            <div class="tnp-tabs">
                <ul>
                    <li><a href="#tabs-logs"><?php esc_html_e('Logs', 'newsletter') ?></a></li>
                    <li><a href="#tabs-cron"><?php esc_html_e('Scheduler', 'newsletter') ?></a></li>
                    <li><a href="#tabs-upgrade"><?php esc_html_e('Upgrade', 'newsletter') ?></a></li>
                    <li><a href="#tabs-engine"><?php esc_html_e('Engine', 'newsletter') ?></a></li>
                </ul>

                <div id="tabs-logs">
                    <ul class="tnp-log-files">
                        <?php
                        $files = glob(WP_CONTENT_DIR . '/logs/newsletter/*.txt'); // get all file names
                        foreach ($files as $file) { // iterate files
                            echo '<li><a href="' . WP_CONTENT_URL . '/logs/newsletter/' . basename($file) . '" target="_blank">' . basename($file) . '</a>';
                            echo ' <span class="tnp-log-size">(' . size_format(filesize($file)) . ')</span>';
                            echo '</li>';
                        }
                        ?>
                    </ul>

                    <div class="tnp-buttons">
                        <?php $controls->button('delete_logs', 'Delete all'); ?>
                    </div>
                </div>

                <div id="tabs-cron">
                    <?php $controls->logs('cron'); ?>
                </div>

                <div id="tabs-engine">
                    <?php $controls->logs('engine'); ?>
                </div>

                <div id="tabs-upgrade">
                    <?php $controls->logs('upgrade'); ?>

                    <div class="tnp-buttons">
                        <?php $controls->button('reset_upgrade_error', 'Reset warning'); ?>
                    </div>
                </div>
            </div>



        </form>
    </div>

    <?php include NEWSLETTER_ADMIN_FOOTER; ?>

</div>

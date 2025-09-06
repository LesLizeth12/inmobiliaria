<?php
/**
 * Start Elementor.
 *
 */
?>
<!-- Start Elementor -->
<div id="start-panel" class="panel-left visible">
    <div id="tour-travel-package-importer" class="tabcontent open">
        <?php if(!class_exists('Mizan_Importer_ThemeWhizzie')){
            $plugin_ins = Tour_Travel_Package_Plugin_Activation_Mizan_Demo_Importor::get_instance();
            $tour_travel_package_actions = $plugin_ins->recommended_actions;
            ?>
            <div class="tour-travel-package-recommended-plugins ">
                    <div class="tour-travel-package-action-list">
                        <?php if ($tour_travel_package_actions): foreach ($tour_travel_package_actions as $key => $tour_travel_package_actionValue): ?>
                                <div class="tour-travel-package-action" id="<?php echo esc_attr($tour_travel_package_actionValue['id']);?>">
                                    <div class="action-inner plugin-activation-redirect">
                                        <h3 class="action-title"><?php echo esc_html($tour_travel_package_actionValue['title']); ?></h3>
                                        <div class="action-desc"><?php echo esc_html($tour_travel_package_actionValue['desc']); ?></div>
                                        <?php echo wp_kses_post($tour_travel_package_actionValue['link']); ?>
                                    </div>
                                </div>
                            <?php endforeach;
                        endif; ?>
                    </div>
            </div>
        <?php }else{ ?>
            <div class="tab-outer-box">
                <h3><?php esc_html_e('Welcome to MizanThemes', 'tour-travel-package'); ?></h3>
                <p class="start-text"><?php esc_html_e('The demo will import after you click the Start Quickly button.', 'tour-travel-package'); ?></p>
                <div class="info-link">
                    <a  href="<?php echo esc_url( admin_url('admin.php?page=mizandemoimporter-wizard') ); ?>"><?php esc_html_e('Start Quickly', 'tour-travel-package'); ?></a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

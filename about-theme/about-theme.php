<?php
/**
 * Titan Notice Handler
 */

defined( 'ABSPATH' ) || exit;

define('IT_SERVICES_MANAGEMENT_SUPPORT',__('https://wordpress.org/support/theme/it-services-management/','it-services-management'));
define('IT_SERVICES_MANAGEMENT_REVIEW',__('https://wordpress.org/support/theme/it-services-management/reviews/#new-post','it-services-management'));
define('IT_SERVICES_MANAGEMENT_BUY_NOW',__('https://www.titanthemes.net/products/it-services-wordpress-theme','it-services-management'));
define('IT_SERVICES_MANAGEMENT_DOC_URL',__('https://preview.titanthemes.net/documentation/it-services-management-lite/','it-services-management'));
define('IT_SERVICES_MANAGEMENT_LIVE_DEMO',__('https://preview.titanthemes.net/it-services-management/','it-services-management'));
define('IT_SERVICES_MANAGEMENT_BUNDLE',__('https://www.titanthemes.net/products/wordpress-theme-bundle','it-services-management'));
/**
 * Admin Hook
 */
function it_services_management_admin_menu_page() {
    $it_services_management_theme = wp_get_theme( get_template() );

    add_theme_page(
        $it_services_management_theme->display( 'Name' ),
        $it_services_management_theme->display( 'Name' ),
        'manage_options',
        'it-services-management',
        'it_services_management_do_admin_page'
    );
}
add_action( 'admin_menu', 'it_services_management_admin_menu_page' );

/**
 * Enqueue getting started styles and scripts
 */
function titan_widgets_backend_enqueue() {
    wp_enqueue_style(
        'titan-getting-started',
        get_template_directory_uri() . '/about-theme/about-theme.css'
    );

    // Enqueue your admin notice JS
    wp_enqueue_script(
        'titan-admin-notice',
        get_template_directory_uri() . '/about-theme/admin-notice-script.js',
        array('jquery'), // dependencies
        '1.0',
        true
    );

    // Pass PHP data to JS
    wp_localize_script(
        'titan-admin-notice',
        'it_services_management',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('it_services_management_nonce'),
        )
    );
}
add_action( 'admin_enqueue_scripts', 'titan_widgets_backend_enqueue' );


/**
 * Class Titan_Notice_Handler
 */
class Titan_Notice_Handler {

    public static $nonce;

    /**
     * Empty Constructor
     */
    public function __construct() {
        // Activation notice
        add_action( 'switch_theme', array( $this, 'flush_dismiss_status' ) );
        add_action( 'admin_init', array( $this, 'getting_started_notice_dismissed' ) );
        add_action( 'admin_notices', array( $this, 'titan_theme_info_welcome_admin_notice' ), 3 );
        add_action( 'wp_ajax_it_services_management_dismissable_notice', array( $this, 'ajax_dismiss_notice' ) );
        add_action( 'wp_ajax_titan_getting_started', array( $this, 'titan_getting_started' ) );
    }

    /**
     * Display an admin notice linking to the about page
     */
    public function titan_theme_info_welcome_admin_notice() {
        $current_screen = get_current_screen();
        $it_services_management_theme = wp_get_theme();

        if ( is_admin() && ! get_user_meta( get_current_user_id(), 'gs_notice_dismissed' ) && $current_screen->base !== 'appearance_page_it-services-management' ) {
            echo '<div class="updated notice notice-success is-dismissible notice-get-started-class admin-notice" data-notice="getting_started_notice">';
            echo '<div class="admin-notice-content">';
            echo '<p><strong>' . sprintf( esc_html__( 'Welcome! Thank you for choosing %1$s.', 'it-services-management' ), esc_html( $it_services_management_theme->get( 'Name' ) ) ) . '</strong></p>';
            echo '<p class="plugin-notice">' . esc_html__( 'Thank you for choosing this theme. Use the Get Started guide to quickly set up and personalize your website.', 'it-services-management' ) . '</p>';
            echo '<div class="titan-buttons">';
            echo '<p><a href="' . esc_url( admin_url( 'themes.php?page=it-services-management' ) ) . '" class="titan-install-plugins button button-primary">' . sprintf( esc_html__( 'Get started with %s', 'it-services-management' ), esc_html( $it_services_management_theme->get( 'Name' ) ) ) . '</a></p>';
            echo '<p><a href="' . esc_url( IT_SERVICES_MANAGEMENT_BUY_NOW ) . '" class="button button-secondary" target="_blank">' . esc_html__( 'GO FOR PREMIUM', 'it-services-management' ) . '</a></p>';
            echo '<p><a href="' . esc_url( IT_SERVICES_MANAGEMENT_BUNDLE ) . '" class="button button-bundle" target="_blank">' . esc_html__( 'GET BUNDLE', 'it-services-management' ) . '</a></p>';
            echo '</div>';
            echo '</div>';
            echo '<div class="admin-notice-image">';
            echo '<img class="notice_img" width="100%" src="' . esc_url( get_template_directory_uri() . '/assets/images/notice.png' ) . '">';
            echo '</div>';
            echo '<a href="#" class="getting-started-notice-dismiss">Dismiss</a>';
            echo '</div>';
        }
    }

    public function getting_started_notice_dismissed() {
        if ( isset( $_GET['gs-notice-dismissed'] ) ) {
            add_user_meta( get_current_user_id(), 'gs_notice_dismissed', 'true' );
        }
    }

    public function flush_dismiss_status() {
        delete_user_meta( get_current_user_id(), 'gs_notice_dismissed' );
    }

    public function ajax_dismiss_notice() {
        if ( isset( $_POST['type'] ) && $_POST['type'] === 'getting_started_notice' ) {
            add_user_meta( get_current_user_id(), 'gs_notice_dismissed', 'true' );
        }
        wp_die();
    }

}

new Titan_Notice_Handler();


/**
 * Render admin page.
 *
 * @since 1.0.0
 */
function it_services_management_do_admin_page() { 
    $it_services_management_theme = wp_get_theme(); ?>
    <div class="it-services-management-themeinfo-page--wrapper">
        <div class="free&pro">
            <div id="it-services-management-admin-about-page-1">
                <div class="theme-detail">
                   <div class="it-services-management-admin-card-header-1">
                    <div class="it-services-management-header-left">
                        <h2>
                            <?php echo esc_html( $it_services_management_theme->Name ); ?> <span><?php echo esc_html($it_services_management_theme['Version']);?></span>
                        </h2>
                        <p>
                            <?php
                            echo wp_kses_post( apply_filters( 'titan_theme_description', esc_html( $it_services_management_theme->get( 'Description' ) ) ) );
                        ?>
                        </p>
                    </div>
                    <div class="it-services-management-header-right">
                        <div class="it-services-management-pro-button">
                            <a href="<?php echo esc_url( IT_SERVICES_MANAGEMENT_BUY_NOW ); ?>" class="it-services-management-button button-primary" target="_blank" rel="noreferrer">
                                <?php esc_html_e( 'UPGRADE TO PREMIUM', 'it-services-management' ); ?>
                            </a>
                        </div>
                    </div>
                </div>   
                </div>   
                <div class="it-services-management-features">
                    <div class="it-services-management-features-box">
                        <h3><?php esc_html_e( 'PREMIUM DEMONSTRATION', 'it-services-management' ); ?></h3>
                        <p><?php esc_html_e( 'Effortlessly create and customize your website by arranging text, images, and other elements using the Gutenberg editor, making web design easy and accessible for all skill levels.', 'it-services-management' ); ?></p>
                        <a href="<?php echo esc_url( IT_SERVICES_MANAGEMENT_LIVE_DEMO ); ?>" class="it-services-management-button button-secondary-1" target="_blank" rel="noreferrer">
                                <?php esc_html_e( 'DEMONSTRATION', 'it-services-management' ); ?>
                            </a>
                    </div>
                    <div class="it-services-management-features-box">
                        <h3><?php esc_html_e( 'REVIEWS', 'it-services-management' ); ?></h3>
                        <p><?php esc_html_e( 'We would be happy to hear your thoughts and value your evaluation.', 'it-services-management' ); ?></p>
                        <a href="<?php echo esc_url( IT_SERVICES_MANAGEMENT_REVIEW ); ?>" class="it-services-management-button button-secondary-1" target="_blank" rel="noreferrer">
                                <?php esc_html_e( 'REVIEWS', 'it-services-management' ); ?>
                            </a>
                    </div>
                    <div class="it-services-management-features-box">
                        <h3><?php esc_html_e( '24/7 SUPPORT', 'it-services-management' ); ?></h3>
                        <p><?php esc_html_e( 'Please do not hesitate to contact us at support if you need help installing our lite theme. We are prepared to assist you!', 'it-services-management' ); ?></p>
                        <a href="<?php echo esc_url( IT_SERVICES_MANAGEMENT_SUPPORT ); ?>" class="it-services-management-button button-secondary-1" target="_blank" rel="noreferrer">
                            <?php esc_html_e( 'SUPPORT', 'it-services-management' ); ?>
                        </a>
                    </div>
                    <div class="it-services-management-features-box">
                        <h3><?php esc_html_e( 'THEME INSTRUCTION', 'it-services-management' ); ?></h3>
                        <p><?php esc_html_e( 'If you need assistance configuring and setting up the theme, our tutorial is available. A fast and simple method for setting up the theme.', 'it-services-management' ); ?></p>
                        <a href="<?php echo esc_url( IT_SERVICES_MANAGEMENT_DOC_URL ); ?>" class="it-services-management-button button-secondary-1" target="_blank" rel="noreferrer">
                                <?php esc_html_e( 'DOCUMENTATION', 'it-services-management' ); ?>
                            </a>
                    </div> 
                </div>   
            </div>
            <div id="it-services-management-admin-about-page-2">
                <div class="it-services-management-pro-button bundle">
                    <div class="bundle-content">
                        <h3 class="bundle-head"><?php esc_html_e( 'Get All Themes In Single Pack', 'it-services-management' ); ?></h3>
                        <p class="bundle-para"><?php esc_html_e( 'From customization to optimization, this bundle gives you the flexibility to create stunning websites.', 'it-services-management' ); ?></p>
                        <a href="<?php echo esc_url( IT_SERVICES_MANAGEMENT_BUNDLE ); ?>" class="it-services-management-button bundle" target="_blank" rel="noreferrer">
                            <?php esc_html_e( 'BUY THEME BUNDLE', 'it-services-management' ); ?>
                        </a>
                    </div>
                    <div class="bundle-image">
                        <img class="img_bundle" width="100%" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/bundle.png' ); ?>" alt="<?php esc_attr_e('logo', 'it-services-management'); ?>">
                    </div>
                </div> 
                <div class="theme-detail">
                   <div class="it-services-management-admin-card-header-1">
                        <div class="it-services-management-header-left-pro"> 
                            <h2><?php esc_html_e( 'The premium version of this theme will be available for you to enhance or unlock our premium features.', 'it-services-management' ); ?></h2>
                        </div>
                        <div class="it-services-management-header-right-2">
                            <div class="it-services-management-pro-button">
                                <a href="<?php echo esc_url( IT_SERVICES_MANAGEMENT_BUY_NOW ); ?>" class="it-services-management-button button-primary-1 buy-now" target="_blank" rel="noreferrer">
                                    <?php esc_html_e( 'GO TO PREMIUM', 'it-services-management' ); ?>
                                </a>
                            </div>
                            <div class="it-services-management-pro-button">
                                <a href="<?php echo esc_url( IT_SERVICES_MANAGEMENT_LIVE_DEMO ); ?>" class="it-services-management-button button-primary-1 pro-demo" target="_blank" rel="noreferrer">
                                    <?php esc_html_e( 'PREMIUM DEMO', 'it-services-management' ); ?>
                                </a>
                            </div> 
                        </div>
                    </div>
                    <div class="it-services-management-admin-card-header-2">
                        <img class="img_responsive" style="width: 100%;" src="<?php echo esc_url( $it_services_management_theme->get_screenshot() ); ?>" />
                    </div> 
                </div>    
            </div>
        </div>
    </div>
<?php } ?>
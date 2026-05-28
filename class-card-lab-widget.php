<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Card_Lab_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'card_lab_widget'; }
    public function get_title() { return esc_html__( '3D Card Lab', 'card-lab' ); }
    public function get_icon() { return 'eicon-gallery-grid'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_style_depends() { return [ 'card-lab-styles' ]; }
    public function get_script_depends() { return [ 'card-lab-scripts' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'sec_grid', [ 'label' => esc_html__( 'Shape Grid', 'card-lab' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ] );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'card_title', [ 'label' => esc_html__( 'Title', 'card-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Orb glass' ] );
        $repeater->add_control( 'card_text', [ 'label' => esc_html__( 'Description', 'card-lab' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Soft pill body with stacked glass and concentric depth cues.' ] );
        
        $repeater->add_control( 'cta_text', [ 'label' => esc_html__( 'Button Text', 'card-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Open' ] );
        $repeater->add_control( 'button_link', [ 'label' => esc_html__( 'Button Link', 'card-lab' ), 'type' => \Elementor\Controls_Manager::URL, 'options' => [ 'url', 'is_external', 'nofollow' ], 'default' => [ 'url' => '#' ] ] );
        
        $repeater->add_control( 'card_theme', [
            'label' => esc_html__( 'Theme / Shape Class', 'card-lab' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [ 'mint' => 'Orb Glass', 'violet_cut' => 'Chamfer Cut', 'solar' => 'Neo Surface', 'ocean_wide' => 'Cinema Wide', 'prism' => 'Crystal Facet', 'void' => 'Layered Stack' ],
            'default' => 'mint',
        ] );

        // Social Icons Nested Repeater
        $social_repeater = new \Elementor\Repeater();
        $social_repeater->add_control( 'social_platform', [ 'label' => esc_html__( 'Platform', 'card-lab' ), 'type' => \Elementor\Controls_Manager::SELECT, 'options' => [ 'instagram' => 'Instagram', 'x' => 'X (Twitter)', 'discord' => 'Discord', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn' ], 'default' => 'instagram' ] );
        $social_repeater->add_control( 'social_link', [ 'label' => esc_html__( 'Profile Link', 'card-lab' ), 'type' => \Elementor\Controls_Manager::URL, 'options' => [ 'url', 'is_external', 'nofollow' ], 'default' => [ 'url' => '#' ] ] );

        $repeater->add_control( 'social_icons', [ 'label' => esc_html__( 'Social Icons', 'card-lab' ), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $social_repeater->get_controls(), 'default' => [ [ 'social_platform' => 'instagram', 'social_link' => [ 'url' => '#' ] ] ], 'title_field' => '{{{ social_platform }}}' ] );

        $this->add_control( 'cards_list', [ 'label' => esc_html__( 'Grid Cards', 'card-lab' ), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'default' => [ [ 'card_title' => 'Orb glass', 'card_text' => 'Soft pill body...', 'cta_text' => 'Open', 'card_theme' => 'mint' ] ], 'title_field' => '{{{ card_title }}}' ] );
        $this->end_controls_section();
    }

    private function get_social_svg( $platform ) {
        $svgs = [
            'instagram' => '<svg viewBox="0 0 30 30" xmlns="http://www.w3.org/2000/svg"><path d="M 9.9980469 3 C 6.1390469 3 3 6.1419531 3 10.001953 L 3 20.001953 C 3 23.860953 6.1419531 27 10.001953 27 L 20.001953 27 C 23.860953 27 27 23.858047 27 19.998047 L 27 9.9980469 C 27 6.1390469 23.858047 3 19.998047 3 L 9.9980469 3 z M 22 7 C 22.552 7 23 7.448 23 8 C 23 8.552 22.552 9 22 9 C 21.448 9 21 8.552 21 8 C 21 7.448 21.448 7 22 7 z M 15 9 C 18.309 9 21 11.691 21 15 C 21 18.309 18.309 21 15 21 C 11.691 21 9 18.309 9 15 C 9 11.691 11.691 9 15 9 z M 15 11 A 4 4 0 0 0 11 15 A 4 4 0 0 0 15 19 A 4 4 0 0 0 19 15 A 4 4 0 0 0 15 11 z"/></svg>',
            'x' => '<svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>',
            'discord' => '<svg viewBox="0 0 640 512" xmlns="http://www.w3.org/2000/svg"><path d="M524.531,69.836a1.5,1.5,0,0,0-.764-.7A485.065,485.065,0,0,0,404.081,32.03a1.816,1.816,0,0,0-1.923.91,337.461,337.461,0,0,0-14.9,30.6,447.848,447.848,0,0,0-134.426,0,309.541,309.541,0,0,0-15.135-30.6,1.89,1.89,0,0,0-1.924-.91A483.689,483.689,0,0,0,116.085,69.137a1.712,1.712,0,0,0-.788.676C39.068,183.651,18.186,294.69,28.43,404.354a2.016,2.016,0,0,0,.765,1.375A487.666,487.666,0,0,0,176.02,479.918a1.9,1.9,0,0,0,2.063-.676A348.2,348.2,0,0,0,208.12,430.4a1.86,1.86,0,0,0-1.019-2.588,321.173,321.173,0,0,1-45.868-21.853,1.885,1.885,0,0,1-.185-3.126c3.082-2.309,6.166-4.711,9.109-7.137a1.819,1.819,0,0,1,1.9-.256c96.229,43.917,200.41,43.917,295.5,0a1.812,1.812,0,0,1,1.924.233c2.944,2.426,6.027,4.851,9.132,7.16a1.884,1.884,0,0,1-.162,3.126,301.407,301.407,0,0,1-45.89,21.83,1.875,1.875,0,0,0-1,2.611,391.055,391.055,0,0,0,30.014,48.815,1.864,1.864,0,0,0,2.063.7A486.048,486.048,0,0,0,610.7,405.729a1.882,1.882,0,0,0,.765-1.352C623.729,277.594,590.933,167.465,524.531,69.836ZM222.491,337.58c-28.972,0-52.844-26.587-52.844-59.239S193.056,219.1,222.491,219.1c29.665,0,53.306,26.82,52.843,59.239C275.334,310.993,251.924,337.58,222.491,337.58Zm195.38,0c-28.971,0-52.843-26.587-52.843-59.239S388.437,219.1,417.871,219.1c29.667,0,53.307,26.82,52.844,59.239C470.715,310.993,447.538,337.58,417.871,337.58Z"/></svg>',
            'facebook' => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>',
            'linkedin' => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>',
        ];
        return isset( $svgs[ $platform ] ) ? $svgs[ $platform ] : '';
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $theme_map = [ 'mint' => 'ux-parent--mint', 'violet_cut' => 'ux-parent--violet ux-parent--cut', 'solar' => 'ux-parent--solar', 'ocean_wide' => 'ux-parent--ocean ux-parent--wide', 'prism' => 'ux-parent--prism', 'void' => 'ux-parent--void' ];
        ?>
<section class="section section--reveal" aria-labelledby="grid-title">
    <div class="shape-grid">
        <?php foreach ( $s['cards_list'] as $card ) : 
            $theme_class = isset( $theme_map[ $card['card_theme'] ] ) ? $theme_map[ $card['card_theme'] ] : 'ux-parent--mint';
            $btn_url = ! empty( $card['button_link']['url'] ) ? esc_url( $card['button_link']['url'] ) : '#';
            $btn_target = ! empty( $card['button_link']['is_external'] ) ? ' target="_blank"' : '';
            $btn_rel = ! empty( $card['button_link']['nofollow'] ) ? ' rel="nofollow"' : '';
        ?>
        <div class="ux-parent <?php echo esc_attr( $theme_class ); ?>">
            <div class="ux-card">
                <div class="ux-logo" aria-hidden="true">
                    <span class="ux-circle"></span><span class="ux-circle"></span><span class="ux-circle"></span><span class="ux-circle"></span>
                    <span class="ux-circle"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 29.667 31.69" aria-hidden="true"><path d="M12.827,1.628A1.561,1.561,0,0,1,14.31,0h2.964a1.561,1.561,0,0,1,1.483,1.628v11.9a9.252,9.252,0,0,1-2.432,6.852q-2.432,2.409-6.963,2.409T2.4,20.452Q0,18.094,0,13.669V1.628A1.561,1.561,0,0,1,1.483,0h2.98A1.561,1.561,0,0,1,5.947,1.628V13.191a5.635,5.635,0,0,0,.85,3.451,3.153,3.153,0,0,0,2.632,1.094,3.032,3.032,0,0,0,2.582-1.076,5.836,5.836,0,0,0,.816-3.486Z"/><path d="M75.207,20.857a1.561,1.561,0,0,1-1.483,1.628h-2.98a1.561,1.561,0,0,1-1.483-1.628V1.628A1.561,1.561,0,0,1,70.743,0h2.98a1.561,1.561,0,0,1,1.483,1.628Z" transform="translate(-45.91 0)"/><path d="M0,80.018A1.561,1.561,0,0,1,1.483,78.39h26.7a1.561,1.561,0,0,1,1.483,1.628v2.006a1.561,1.561,0,0,1-1.483,1.628H1.483A1.561,1.561,0,0,1,0,82.025Z" transform="translate(0 -51.963)"/></svg></span>
                </div>
                <div class="ux-glass"></div>
                <div class="ux-content">
                    <span class="ux-title"><?php echo esc_html( $card['card_title'] ); ?></span>
                    <span class="ux-text"><?php echo esc_html( $card['card_text'] ); ?></span>
                </div>
                <div class="ux-bottom">
                    <div class="ux-social">
                        <?php if ( ! empty( $card['social_icons'] ) ) : foreach ( $card['social_icons'] as $social ) : 
                            $s_url = ! empty( $social['social_link']['url'] ) ? esc_url( $social['social_link']['url'] ) : '#';
                            $s_target = ! empty( $social['social_link']['is_external'] ) ? ' target="_blank"' : '';
                            $s_rel = ! empty( $social['social_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                        ?>
                            <a href="<?php echo esc_url( $s_url ); ?>"<?php echo $s_target . $s_rel; ?> class="ux-social-btn" aria-label="<?php echo esc_attr( ucfirst( $social['social_platform'] ) ); ?>">
                                <?php echo $this->get_social_svg( $social['social_platform'] ); ?>
                            </a>
                        <?php endforeach; endif; ?>
                    </div>
                    <div class="ux-more">
                        <a href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target . $btn_rel; ?> class="ux-more-btn"><span><?php echo esc_html( $card['cta_text'] ); ?></span></a>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var themeMap = { 'mint': 'ux-parent--mint', 'violet_cut': 'ux-parent--violet ux-parent--cut', 'solar': 'ux-parent--solar', 'ocean_wide': 'ux-parent--ocean ux-parent--wide', 'prism': 'ux-parent--prism', 'void': 'ux-parent--void' };
        var svgIcons = {
            'instagram': '<svg viewBox="0 0 30 30" xmlns="http://www.w3.org/2000/svg"><path d="M 9.9980469 3 C 6.1390469 3 3 6.1419531 3 10.001953 L 3 20.001953 C 3 23.860953 6.1419531 27 10.001953 27 L 20.001953 27 C 23.860953 27 27 23.858047 27 19.998047 L 27 9.9980469 C 27 6.1390469 23.858047 3 19.998047 3 L 9.9980469 3 z M 22 7 C 22.552 7 23 7.448 23 8 C 23 8.552 22.552 9 22 9 C 21.448 9 21 8.552 21 8 C 21 7.448 21.448 7 22 7 z M 15 9 C 18.309 9 21 11.691 21 15 C 21 18.309 18.309 21 15 21 C 11.691 21 9 18.309 9 15 C 9 11.691 11.691 9 15 9 z M 15 11 A 4 4 0 0 0 11 15 A 4 4 0 0 0 15 19 A 4 4 0 0 0 19 15 A 4 4 0 0 0 15 11 z"/></svg>',
            'x': '<svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>',
            'discord': '<svg viewBox="0 0 640 512" xmlns="http://www.w3.org/2000/svg"><path d="M524.531,69.836a1.5,1.5,0,0,0-.764-.7A485.065,485.065,0,0,0,404.081,32.03a1.816,1.816,0,0,0-1.923.91,337.461,337.461,0,0,0-14.9,30.6,447.848,447.848,0,0,0-134.426,0,309.541,309.541,0,0,0-15.135-30.6,1.89,1.89,0,0,0-1.924-.91A483.689,483.689,0,0,0,116.085,69.137a1.712,1.712,0,0,0-.788.676C39.068,183.651,18.186,294.69,28.43,404.354a2.016,2.016,0,0,0,.765,1.375A487.666,487.666,0,0,0,176.02,479.918a1.9,1.9,0,0,0,2.063-.676A348.2,348.2,0,0,0,208.12,430.4a1.86,1.86,0,0,0-1.019-2.588,321.173,321.173,0,0,1-45.868-21.853,1.885,1.885,0,0,1-.185-3.126c3.082-2.309,6.166-4.711,9.109-7.137a1.819,1.819,0,0,1,1.9-.256c96.229,43.917,200.41,43.917,295.5,0a1.812,1.812,0,0,1,1.924.233c2.944,2.426,6.027,4.851,9.132,7.16a1.884,1.884,0,0,1-.162,3.126,301.407,301.407,0,0,1-45.89,21.83,1.875,1.875,0,0,0-1,2.611,391.055,391.055,0,0,0,30.014,48.815,1.864,1.864,0,0,0,2.063.7A486.048,486.048,0,0,0,610.7,405.729a1.882,1.882,0,0,0,.765-1.352C623.729,277.594,590.933,167.465,524.531,69.836ZM222.491,337.58c-28.972,0-52.844-26.587-52.844-59.239S193.056,219.1,222.491,219.1c29.665,0,53.306,26.82,52.843,59.239C275.334,310.993,251.924,337.58,222.491,337.58Zm195.38,0c-28.971,0-52.843-26.587-52.843-59.239S388.437,219.1,417.871,219.1c29.667,0,53.307,26.82,52.844,59.239C470.715,310.993,447.538,337.58,417.871,337.58Z"/></svg>',
            'facebook': '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>',
            'linkedin': '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>'
        };
        #>
        <section class="section section--reveal is-visible">
            <div class="shape-grid">
                <# _.each( settings.cards_list, function( card ) { 
                    var themeClass = themeMap[ card.card_theme ] || 'ux-parent--mint';
                    var btnUrl = ( card.button_link && card.button_link.url ) ? card.button_link.url : '#';
                    var btnTarget = ( card.button_link && card.button_link.is_external ) ? ' target="_blank"' : '';
                    var btnRel = ( card.button_link && card.button_link.nofollow ) ? ' rel="nofollow"' : '';
                #>
                <div class="ux-parent {{{ themeClass }}}">
                    <div class="ux-card">
                        <div class="ux-logo" aria-hidden="true">
                            <span class="ux-circle"></span><span class="ux-circle"></span><span class="ux-circle"></span><span class="ux-circle"></span>
                            <span class="ux-circle"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 29.667 31.69" aria-hidden="true"><path d="M12.827,1.628A1.561,1.561,0,0,1,14.31,0h2.964a1.561,1.561,0,0,1,1.483,1.628v11.9a9.252,9.252,0,0,1-2.432,6.852q-2.432,2.409-6.963,2.409T2.4,20.452Q0,18.094,0,13.669V1.628A1.561,1.561,0,0,1,1.483,0h2.98A1.561,1.561,0,0,1,5.947,1.628V13.191a5.635,5.635,0,0,0,.85,3.451,3.153,3.153,0,0,0,2.632,1.094,3.032,3.032,0,0,0,2.582-1.076,5.836,5.836,0,0,0,.816-3.486Z"/><path d="M75.207,20.857a1.561,1.561,0,0,1-1.483,1.628h-2.98a1.561,1.561,0,0,1-1.483-1.628V1.628A1.561,1.561,0,0,1,70.743,0h2.98a1.561,1.561,0,0,1,1.483,1.628Z" transform="translate(-45.91 0)"/><path d="M0,80.018A1.561,1.561,0,0,1,1.483,78.39h26.7a1.561,1.561,0,0,1,1.483,1.628v2.006a1.561,1.561,0,0,1-1.483,1.628H1.483A1.561,1.561,0,0,1,0,82.025Z" transform="translate(0 -51.963)"/></svg></span>
                        </div>
                        <div class="ux-glass"></div>
                        <div class="ux-content">
                            <span class="ux-title">{{{ card.card_title }}}</span>
                            <span class="ux-text">{{{ card.card_text }}}</span>
                        </div>
                        <div class="ux-bottom">
                            <div class="ux-social">
                                <# if ( card.social_icons && card.social_icons.length ) { 
                                    _.each( card.social_icons, function( social ) { 
                                        var sUrl = ( social.social_link && social.social_link.url ) ? social.social_link.url : '#';
                                        var sTarget = ( social.social_link && social.social_link.is_external ) ? ' target="_blank"' : '';
                                        var sRel = ( social.social_link && social.social_link.nofollow ) ? ' rel="nofollow"' : '';
                                        var iconSvg = svgIcons[ social.social_platform ] || '';
                                        var sLabel = social.social_platform ? social.social_platform.charAt(0).toUpperCase() + social.social_platform.slice(1) : 'Social';
                                #>
                                    <a href="{{{ sUrl }}}"{{{ sTarget }}}{{{ sRel }}} class="ux-social-btn" aria-label="{{{ sLabel }}}">{{{ iconSvg }}}</a>
                                <# }); } #>
                            </div>
                            <div class="ux-more">
                                <a href="{{{ btnUrl }}}"{{{ btnTarget }}}{{{ btnRel }}} class="ux-more-btn"><span>{{{ card.cta_text }}}</span></a>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
                <# }); #>
            </div>
        </section>
        <?php
    }
}
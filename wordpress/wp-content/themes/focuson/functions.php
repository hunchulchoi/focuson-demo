<?php
defined( 'ABSPATH' ) || exit;

function focuson_theme_setup(): void {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
    register_nav_menus( array( 'primary' => '주 메뉴', 'footer' => '푸터 메뉴' ) );
}
add_action( 'after_setup_theme', 'focuson_theme_setup' );

function focuson_is_demo(): bool {
    return defined( 'FOCUSON_ENABLE_DEMO' ) && FOCUSON_ENABLE_DEMO;
}

function focuson_demo_robots( array $robots ): array {
    if ( focuson_is_demo() ) {
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
    }
    return $robots;
}
add_filter( 'wp_robots', 'focuson_demo_robots' );

function focuson_prototype_asset( string $path ): string {
    return 'https://focuson-toss-concept.vercel.app/' . ltrim( $path, '/' );
}

function focuson_prototype_slugs(): array {
    return array(
        'pass-ib'       => 'IB 인강, IB DP',
        'pass-myp'      => 'MYP/IGCSE',
        'pass-ap'       => 'AP 특강',
        'focus-pass'    => 'FOCUS PASS',
        'one-point'     => 'IB 특강',
        'signature'     => 'IB Signature 특강',
        'grand-final'   => 'FINAL 특강',
        'paper1b'       => '과학 PAPER 1B',
        'paper3'        => '수학 PAPER 3',
        'tutoring'      => '1:1 수업',
        'ib-wiki'       => 'IB Wiki',
        'our-story'     => 'Our Story',
        'reviews'       => '수강생 후기',
        'teachers'      => 'Teachers',
        'pricing'       => '수업료',
        'cart'          => '장바구니',
        'signup'        => '회원가입',
        'my-page'       => 'My Page',
        'terms'         => '이용약관',
        'privacy'       => '개인정보처리방침',
        'course-detail' => '강의 상세',
    );
}

function focuson_seed_prototype_pages(): void {
    if ( get_option( 'focuson_prototype_pages_v1' ) ) {
        return;
    }
    foreach ( focuson_prototype_slugs() as $slug => $title ) {
        $existing = get_page_by_path( $slug );
        if ( $existing instanceof WP_Post ) {
            update_post_meta( $existing->ID, '_wp_page_template', 'templates/prototype.php' );
            continue;
        }
        $id = wp_insert_post(
            array(
                'post_title'  => $title,
                'post_name'   => $slug,
                'post_status' => 'publish',
                'post_type'   => 'page',
                'post_content'=> '',
            ),
            true
        );
        if ( ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', 'templates/prototype.php' );
        }
    }
    flush_rewrite_rules( false );
    update_option( 'focuson_prototype_pages_v1', '1' );
}
add_action( 'init', 'focuson_seed_prototype_pages', 20 );

function focuson_assets(): void {
    $version = wp_get_theme()->get( 'Version' );
    wp_enqueue_style( 'focuson-font', 'https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.css', array(), '1.3.9' );
    wp_enqueue_style( 'focuson-icons', 'https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.45.0/dist/tabler-icons.min.css', array(), '3.45.0' );
    wp_enqueue_style( 'focuson-tokens', get_theme_file_uri( 'assets/css/tokens.css' ), array(), $version );
    wp_enqueue_style( 'focuson-base', get_theme_file_uri( 'assets/css/base.css' ), array( 'focuson-tokens' ), $version );
    wp_enqueue_style( 'focuson-components', get_theme_file_uri( 'assets/css/components.css' ), array( 'focuson-base' ), $version );
    wp_enqueue_style( 'focuson-pages', get_theme_file_uri( 'assets/css/wp-pages.css' ), array( 'focuson-components' ), $version );
    wp_enqueue_script( 'focuson-app', get_theme_file_uri( 'assets/js/app.js' ), array(), $version, true );
    wp_localize_script( 'focuson-app', 'focusOn', array( 'restUrl' => esc_url_raw( rest_url( 'focuson/v1/' ) ), 'nonce' => wp_create_nonce( 'wp_rest' ) ) );

    if ( ! is_page_template( 'templates/prototype.php' ) ) {
        return;
    }
    $slug = get_post_field( 'post_name', get_queried_object_id() );
    if ( 'our-story' === $slug ) {
        wp_enqueue_style( 'focuson-caveat', 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&display=swap', array(), null );
    }
    wp_enqueue_style( 'focuson-proto-extra', get_theme_file_uri( 'assets/css/prototype-extra.css' ), array( 'focuson-pages' ), $version );
    if ( 'ib-wiki' === $slug ) {
        wp_enqueue_style( 'focuson-ib-wiki', get_theme_file_uri( 'assets/css/ib-wiki.css' ), array( 'focuson-proto-extra' ), $version );
    }
    wp_enqueue_script( 'focuson-proto-data', get_theme_file_uri( 'assets/js/prototype-data.js' ), array(), $version, true );
    wp_enqueue_script( 'focuson-proto-core', get_theme_file_uri( 'assets/js/prototype-core.js' ), array( 'focuson-proto-data' ), $version, true );
    $page_js = get_theme_file_path( 'assets/js/pages/' . $slug . '.js' );
    if ( $slug && preg_match( '/^[a-z0-9-]+$/', $slug ) && is_readable( $page_js ) ) {
        wp_enqueue_script( 'focuson-proto-page', get_theme_file_uri( 'assets/js/pages/' . $slug . '.js' ), array( 'focuson-proto-core' ), $version, true );
    }
}
add_action( 'wp_enqueue_scripts', 'focuson_assets' );

function focuson_dashboard_url(): string {
    return home_url( '/my-courses/' );
}

function focuson_progress( int $course_id ): array {
    if ( class_exists( 'FocusOn_LMS_Bridge' ) && is_user_logged_in() ) {
        return FocusOn_LMS_Bridge::get_progress( get_current_user_id(), $course_id );
    }
    return array( 'completed' => 0, 'total' => 0, 'percentage' => 0, 'status' => 'not_started' );
}

function focuson_steps( int $course_id ): array {
    return class_exists( 'FocusOn_LMS_Bridge' ) ? FocusOn_LMS_Bridge::get_course_steps( $course_id ) : array();
}

function focuson_course_id( int $step_id ): int {
    return class_exists( 'FocusOn_LMS_Bridge' ) ? FocusOn_LMS_Bridge::get_course_id_for_step( $step_id ) : 0;
}

function focuson_demo_badge( string $label = 'DEMO' ): void {
    if ( focuson_is_demo() ) {
        echo '<span class="demo-badge">' . esc_html( $label ) . '</span>';
    }
}

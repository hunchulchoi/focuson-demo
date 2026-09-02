<?php
/**
 * Plugin Name: FocusOn LMS Bridge
 * Description: LearnDash-compatible development adapter and theme-facing LMS boundary.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 */

defined( 'ABSPATH' ) || exit;

final class FocusOn_LMS_Bridge {
    public const VERSION = '0.1.0';
    public const PROGRESS_KEY = '_focuson_completed_steps';

    public static function boot(): void {
        add_action( 'init', array( __CLASS__, 'register_development_types' ), 5 );
        add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
        add_shortcode( 'focuson_login', array( __CLASS__, 'login_shortcode' ) );
        add_action( 'wp_login_failed', array( __CLASS__, 'redirect_failed_login' ) );
        add_action( 'admin_post_focuson_complete_step', array( __CLASS__, 'complete_step_form' ) );
        add_action( 'admin_post_nopriv_focuson_complete_step', array( __CLASS__, 'require_login' ) );
    }

    public static function has_learndash(): bool {
        return defined( 'LEARNDASH_VERSION' ) || function_exists( 'learndash_get_course_steps' );
    }

    public static function register_development_types(): void {
        if ( self::has_learndash() ) {
            return;
        }

        $types = array(
            'sfwd-courses' => array( '강좌', '강좌', 'courses' ),
            'sfwd-lessons' => array( '레슨', '레슨', 'lessons' ),
            'sfwd-topic'   => array( '토픽', '토픽', 'topics' ),
        );

        foreach ( $types as $type => $config ) {
            register_post_type(
                $type,
                array(
                    'labels'        => array( 'name' => $config[0], 'singular_name' => $config[1] ),
                    'public'        => true,
                    'show_in_rest'  => true,
                    'rest_base'     => $type,
                    'rest_namespace'=> 'ldlms/v2',
                    'has_archive'   => 'sfwd-courses' === $type,
                    'rewrite'       => array( 'slug' => $config[2], 'with_front' => false ),
                    'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields' ),
                    'show_in_menu'  => true,
                )
            );
        }
    }

    public static function register_routes(): void {
        if ( ! self::has_learndash() ) {
            register_rest_route(
                'ldlms/v2',
                '/sfwd-courses/(?P<id>\d+)/steps',
                array(
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => array( __CLASS__, 'rest_course_steps' ),
                    'permission_callback' => array( __CLASS__, 'can_read_course' ),
                )
            );
            register_rest_route(
                'ldlms/v2',
                '/users/(?P<user_id>\d+)/course-progress',
                array(
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => array( __CLASS__, 'rest_user_progress' ),
                    'permission_callback' => array( __CLASS__, 'can_read_user' ),
                )
            );
            register_rest_route(
                'ldlms/v2',
                '/users/(?P<user_id>\d+)/course-progress/(?P<course_id>\d+)',
                array(
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => static fn( WP_REST_Request $request ) => rest_ensure_response( self::get_progress( (int) $request['user_id'], (int) $request['course_id'] ) ),
                    'permission_callback' => array( __CLASS__, 'can_read_user' ),
                )
            );
        }
        register_rest_route(
            'focuson/v1',
            '/me/courses',
            array(
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => array( __CLASS__, 'rest_my_courses' ),
                'permission_callback' => static fn() => is_user_logged_in(),
            )
        );
        register_rest_route(
            'focuson/v1',
            '/courses/(?P<id>\d+)/steps',
            array(
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => array( __CLASS__, 'rest_course_steps' ),
                'permission_callback' => array( __CLASS__, 'can_read_course' ),
                'args'                => array( 'id' => array( 'validate_callback' => static fn( $value ) => is_numeric( $value ) ) ),
            )
        );
        register_rest_route(
            'focuson/v1',
            '/progress/complete',
            array(
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => array( __CLASS__, 'rest_complete_step' ),
                'permission_callback' => static fn() => is_user_logged_in(),
                'args'                => array(
                    'course_id' => array( 'required' => true, 'type' => 'integer' ),
                    'step_id'   => array( 'required' => true, 'type' => 'integer' ),
                ),
            )
        );
    }

    public static function can_read_user( WP_REST_Request $request ): bool {
        return get_current_user_id() === (int) $request['user_id'] || current_user_can( 'edit_users' );
    }

    public static function can_read_course( WP_REST_Request $request ): bool {
        $course_id = (int) $request['id'];
        return self::user_has_access( get_current_user_id(), $course_id, $course_id );
    }

    public static function get_enrolled_courses( int $user_id ): array {
        if ( self::has_learndash() && function_exists( 'learndash_user_get_enrolled_courses' ) ) {
            return array_values( array_filter( array_map( 'get_post', learndash_user_get_enrolled_courses( $user_id, array(), true ) ) ) );
        }
        return get_posts( array( 'post_type' => 'sfwd-courses', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
    }

    public static function get_course_steps( int $course_id ): array {
        if ( self::has_learndash() && function_exists( 'learndash_get_course_steps' ) ) {
            return array_values( array_filter( array_map( 'get_post', learndash_get_course_steps( $course_id ) ) ) );
        }
        $lessons = get_posts( array( 'post_type' => 'sfwd-lessons', 'posts_per_page' => -1, 'meta_key' => '_focuson_course_id', 'meta_value' => $course_id, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
        $steps = array();
        foreach ( $lessons as $lesson ) {
            $steps[] = $lesson;
            $topics = get_posts( array( 'post_type' => 'sfwd-topic', 'posts_per_page' => -1, 'meta_key' => '_focuson_lesson_id', 'meta_value' => $lesson->ID, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
            array_push( $steps, ...$topics );
        }
        return $steps;
    }

    public static function get_course_id_for_step( int $step_id ): int {
        if ( 'sfwd-courses' === get_post_type( $step_id ) ) {
            return $step_id;
        }
        if ( self::has_learndash() && function_exists( 'learndash_get_course_id' ) ) {
            return (int) learndash_get_course_id( $step_id );
        }
        $course_id = (int) get_post_meta( $step_id, '_focuson_course_id', true );
        if ( ! $course_id ) {
            $lesson_id = (int) get_post_meta( $step_id, '_focuson_lesson_id', true );
            $course_id = (int) get_post_meta( $lesson_id, '_focuson_course_id', true );
        }
        return $course_id;
    }

    public static function get_progress( int $user_id, int $course_id ): array {
        if ( self::has_learndash() && function_exists( 'learndash_course_progress' ) ) {
            $progress = learndash_course_progress( array( 'user_id' => $user_id, 'course_id' => $course_id, 'array' => true ) );
            return array(
                'completed'  => (int) ( $progress['completed'] ?? 0 ),
                'total'      => (int) ( $progress['total'] ?? 0 ),
                'percentage' => (int) ( $progress['percentage'] ?? 0 ),
                'status'     => sanitize_key( $progress['status'] ?? 'not_started' ),
            );
        }
        $step_ids = wp_list_pluck( self::get_course_steps( $course_id ), 'ID' );
        $all_completed = array_map( 'intval', (array) get_user_meta( $user_id, self::PROGRESS_KEY, true ) );
        $completed = count( array_intersect( $step_ids, $all_completed ) );
        $total = count( $step_ids );
        $percentage = $total ? (int) round( ( $completed / $total ) * 100 ) : 0;
        return array(
            'completed' => $completed,
            'total' => $total,
            'percentage' => $percentage,
            'status' => 100 === $percentage ? 'completed' : ( $completed ? 'in_progress' : 'not_started' ),
        );
    }

    public static function user_has_access( int $user_id, int $step_id, int $course_id ): bool {
        if ( ! $user_id ) {
            return false;
        }
        if ( self::has_learndash() ) {
            if ( function_exists( 'sfwd_lms_has_access' ) ) {
                return (bool) sfwd_lms_has_access( $step_id, $user_id, $course_id );
            }
            if ( function_exists( 'learndash_user_has_access' ) ) {
                return (bool) learndash_user_has_access( $step_id, $user_id, $course_id );
            }
            return false;
        }
        return $course_id > 0 && in_array( $course_id, wp_list_pluck( self::get_enrolled_courses( $user_id ), 'ID' ), true );
    }

    public static function complete_step( int $user_id, int $course_id, int $step_id ): array|WP_Error {
        if ( ! self::user_has_access( $user_id, $step_id, $course_id ) ) {
            return new WP_Error( 'focuson_access_denied', '이 강좌의 진도를 변경할 권한이 없습니다.', array( 'status' => 403 ) );
        }
        if ( $course_id !== self::get_course_id_for_step( $step_id ) ) {
            return new WP_Error( 'focuson_invalid_step', '해당 강좌에 포함되지 않은 학습 단계입니다.', array( 'status' => 400 ) );
        }
        if ( self::has_learndash() && function_exists( 'learndash_process_mark_complete' ) ) {
            learndash_process_mark_complete( $user_id, $step_id, false, $course_id );
        } else {
            $completed = array_map( 'intval', (array) get_user_meta( $user_id, self::PROGRESS_KEY, true ) );
            $completed[] = $step_id;
            update_user_meta( $user_id, self::PROGRESS_KEY, array_values( array_unique( $completed ) ) );
        }
        return self::get_progress( $user_id, $course_id );
    }

    public static function rest_my_courses(): WP_REST_Response {
        $user_id = get_current_user_id();
        $items = array_map(
            static function( WP_Post $course ) use ( $user_id ): array {
                return self::serialize_post( $course ) + array( 'progress' => self::get_progress( $user_id, $course->ID ) );
            },
            self::get_enrolled_courses( $user_id )
        );
        return rest_ensure_response( $items );
    }

    public static function rest_course_steps( WP_REST_Request $request ): WP_REST_Response {
        $steps = array_map( array( __CLASS__, 'serialize_post' ), self::get_course_steps( (int) $request['id'] ) );
        return rest_ensure_response( $steps );
    }

    public static function rest_user_progress( WP_REST_Request $request ): WP_REST_Response {
        $user_id = (int) $request['user_id'];
        $progress = array();
        foreach ( self::get_enrolled_courses( $user_id ) as $course ) {
            $progress[] = array(
                'course' => $course->ID,
                'progress' => self::get_progress( $user_id, $course->ID ),
            );
        }
        return rest_ensure_response( $progress );
    }

    public static function rest_complete_step( WP_REST_Request $request ): WP_REST_Response|WP_Error {
        $result = self::complete_step( get_current_user_id(), (int) $request['course_id'], (int) $request['step_id'] );
        return is_wp_error( $result ) ? $result : rest_ensure_response( $result );
    }

    public static function serialize_post( WP_Post $post ): array {
        return array(
            'id' => $post->ID,
            'slug' => $post->post_name,
            'status' => $post->post_status,
            'type' => $post->post_type,
            'link' => get_permalink( $post ),
            'menu_order' => $post->menu_order,
            'title' => array( 'rendered' => get_the_title( $post ) ),
            'content' => array( 'rendered' => apply_filters( 'the_content', $post->post_content ) ),
            'excerpt' => array( 'rendered' => get_the_excerpt( $post ) ),
            'featured_media' => get_post_thumbnail_id( $post ),
            '_links' => array( 'self' => array( array( 'href' => rest_url( 'ldlms/v2/' . $post->post_type . '/' . $post->ID ) ) ) ),
        );
    }

    public static function complete_step_form(): void {
        check_admin_referer( 'focuson_complete_step' );
        $course_id = absint( $_POST['course_id'] ?? 0 );
        $step_id = absint( $_POST['step_id'] ?? 0 );
        $result = self::complete_step( get_current_user_id(), $course_id, $step_id );
        $redirect = wp_get_referer() ?: get_permalink( $step_id );
        wp_safe_redirect( add_query_arg( is_wp_error( $result ) ? 'progress_error' : 'completed', '1', $redirect ) );
        exit;
    }

    public static function require_login(): void {
        auth_redirect();
    }

    public static function login_shortcode(): string {
        if ( is_user_logged_in() ) {
            return '<p>이미 로그인되어 있습니다. <a href="' . esc_url( home_url( '/my-courses/' ) ) . '">내 강의실로 이동</a></p>';
        }
        ob_start();
        if ( defined( 'FOCUSON_ENABLE_DEMO' ) && FOCUSON_ENABLE_DEMO ) {
            echo '<div class="demo-login-box"><strong>테스트 학생 계정</strong><code>student</code><span>/</span><code>focuson-demo</code><p>데모 진도 저장을 자유롭게 테스트할 수 있습니다.</p></div>';
        }
        wp_login_form( array( 'redirect' => home_url( '/my-courses/' ), 'label_username' => '이메일 또는 사용자명', 'label_password' => '비밀번호', 'label_log_in' => '로그인' ) );
        return (string) ob_get_clean();
    }

    public static function redirect_failed_login(): void {
        wp_safe_redirect( add_query_arg( 'login', 'failed', home_url( '/login/' ) ) );
        exit;
    }
}

FocusOn_LMS_Bridge::boot();

require_once __DIR__ . '/seed.php';

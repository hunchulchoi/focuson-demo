<?php
defined( 'ABSPATH' ) || exit;

function focuson_seed_demo(): void {
    if ( ! defined( 'FOCUSON_ENABLE_DEMO' ) || ! FOCUSON_ENABLE_DEMO || FocusOn_LMS_Bridge::has_learndash() ) {
        return;
    }
    if ( get_option( 'focuson_demo_seeded' ) ) {
        $home = get_page_by_path( 'home' );
        $dashboard = get_page_by_path( 'my-courses' );
        if ( $home ) {
            update_option( 'page_on_front', $home->ID );
            update_option( 'show_on_front', 'page' );
        }
        if ( $dashboard ) {
            update_post_meta( $dashboard->ID, '_wp_page_template', 'page-my-courses.php' );
        }
        return;
    }
    FocusOn_LMS_Bridge::register_development_types();

    $home_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => '홈', 'post_name' => 'home' ) );
    $dashboard_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => '내 강의실', 'post_name' => 'my-courses', 'page_template' => 'page-my-courses.php' ) );
    $login_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => '로그인', 'post_name' => 'login', 'post_content' => '[focuson_login]' ) );
    update_option( 'page_on_front', $home_id );
    update_option( 'show_on_front', 'page' );

    $course_specs = array(
        array( 'IB Mathematics AA HL', '개념부터 Final까지 이어지는 IB 수학 핵심 과정', array( 'Functions & Equations', 'Calculus Essentials', 'Paper 3 Strategy' ) ),
        array( 'IB Physics HL', 'New Syllabus에 맞춘 물리 개념과 실전 문제풀이', array( 'Mechanics', 'Waves', 'Fields & Induction' ) ),
        array( 'IB Chemistry HL', '반응 원리부터 데이터 분석까지 완성하는 화학 과정', array( 'Atomic Structure', 'Reactivity', 'Data Analysis' ) ),
    );

    foreach ( $course_specs as $course_order => $spec ) {
        $course_id = wp_insert_post( array( 'post_type' => 'sfwd-courses', 'post_status' => 'publish', 'post_title' => $spec[0], 'post_excerpt' => $spec[1], 'post_content' => '<p>' . esc_html( $spec[1] ) . '</p>', 'menu_order' => $course_order ) );
        foreach ( $spec[2] as $lesson_order => $lesson_title ) {
            $lesson_id = wp_insert_post( array( 'post_type' => 'sfwd-lessons', 'post_status' => 'publish', 'post_title' => $lesson_title, 'post_excerpt' => '핵심 개념과 대표 문제를 학습합니다.', 'post_content' => '<div class="focuson-video-placeholder"><span>VIDEO LESSON</span><strong>' . esc_html( $lesson_title ) . '</strong></div><h2>이번 레슨에서 배울 내용</h2><p>핵심 개념을 구조적으로 이해하고 대표 문제를 통해 적용 방법을 연습합니다.</p>', 'menu_order' => $lesson_order ) );
            update_post_meta( $lesson_id, '_focuson_course_id', $course_id );
            foreach ( array( '개념 이해', '대표 문제 풀이' ) as $topic_order => $topic_title ) {
                $topic_id = wp_insert_post( array( 'post_type' => 'sfwd-topic', 'post_status' => 'publish', 'post_title' => $lesson_title . ' · ' . $topic_title, 'post_content' => '<div class="focuson-video-placeholder"><span>TOPIC</span><strong>' . esc_html( $topic_title ) . '</strong></div><p>영상 시청 후 아래 완료 버튼을 눌러 진도를 저장하세요.</p>', 'menu_order' => $topic_order ) );
                update_post_meta( $topic_id, '_focuson_course_id', $course_id );
                update_post_meta( $topic_id, '_focuson_lesson_id', $lesson_id );
            }
        }
    }

    if ( ! username_exists( 'student' ) ) {
        $user_id = wp_create_user( 'student', 'focuson-demo', 'student@example.test' );
        wp_update_user( array( 'ID' => $user_id, 'display_name' => '포커스온 학생' ) );
    }
    update_option( 'focuson_demo_seeded', gmdate( 'c' ) );
    update_option( 'focuson_page_ids', compact( 'home_id', 'dashboard_id', 'login_id' ) );
    flush_rewrite_rules();
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    WP_CLI::add_command(
        'focuson seed',
        static function(): void {
            if ( ! defined( 'FOCUSON_ENABLE_DEMO' ) || ! FOCUSON_ENABLE_DEMO ) {
                WP_CLI::error( 'FOCUSON_ENABLE_DEMO is not enabled.' );
            }
            focuson_seed_demo();
            WP_CLI::success( 'FocusOn demo content is ready.' );
        }
    );
}

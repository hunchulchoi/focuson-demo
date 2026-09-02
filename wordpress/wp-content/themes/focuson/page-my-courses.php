<?php
/* Template Name: 내 강의실 */
if ( ! is_user_logged_in() ) {
    wp_safe_redirect( home_url( '/login/' ) );
    exit;
}
get_header();
$user = wp_get_current_user();
$courses = class_exists( 'FocusOn_LMS_Bridge' ) ? FocusOn_LMS_Bridge::get_enrolled_courses( $user->ID ) : array();
?>
<main id="main" class="dashboard-page">
    <section class="dashboard-hero"><div class="container"><span class="eyebrow">MY CLASSROOM <?php focuson_demo_badge( 'TEST DATA' ); ?></span><h1><?php echo esc_html( $user->display_name ); ?>님,<br>오늘도 한 걸음 시작해볼까요?</h1><?php if ( focuson_is_demo() ) : ?><p class="demo-inline-note">테스트 강의와 진도 데이터입니다. 운영 회원 정보와 연결되어 있지 않습니다.</p><?php endif; ?></div></section>
    <section class="section"><div class="container">
        <div class="dashboard-title"><div><h2>수강 중인 강의</h2><p><?php echo esc_html( count( $courses ) ); ?>개의 강의가 기다리고 있습니다.</p></div><button class="filter-button" type="button">전체 강의</button></div>
        <div class="course-grid">
            <?php foreach ( $courses as $course ) : $progress = focuson_progress( $course->ID ); ?>
                <article class="course-card">
                    <a class="course-art course-art-<?php echo esc_attr( ( $course->menu_order % 3 ) + 1 ); ?>" href="<?php echo esc_url( get_permalink( $course ) ); ?>"><span>FOCUS ON <?php focuson_demo_badge(); ?></span><strong><?php echo esc_html( get_the_title( $course ) ); ?></strong></a>
                    <div class="course-body"><span class="status-label"><?php echo esc_html( 'completed' === $progress['status'] ? '완강' : ( 'in_progress' === $progress['status'] ? '수강 중' : '수강 전' ) ); ?></span><h3><a href="<?php echo esc_url( get_permalink( $course ) ); ?>"><?php echo esc_html( get_the_title( $course ) ); ?></a></h3><div class="progress-meta"><span><?php echo esc_html( $progress['completed'] . '/' . $progress['total'] . '강' ); ?></span><strong><?php echo esc_html( $progress['percentage'] ); ?>%</strong></div><div class="progress-track"><span style="width:<?php echo esc_attr( $progress['percentage'] ); ?>%"></span></div><a class="course-link" href="<?php echo esc_url( get_permalink( $course ) ); ?>"><?php echo $progress['completed'] ? '이어보기' : '학습 시작'; ?> →</a></div>
                </article>
            <?php endforeach; ?>
        </div>
    </div></section>
</main>
<?php get_footer(); ?>

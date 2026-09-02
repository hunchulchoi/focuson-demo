<?php
the_post();
$step_id = get_the_ID();
$course_id = focuson_course_id( $step_id );
$steps = focuson_steps( $course_id );
$progress = focuson_progress( $course_id );
$step_ids = wp_list_pluck( $steps, 'ID' );
$current_index = array_search( $step_id, $step_ids, true );
$previous_step = false !== $current_index && $current_index > 0 ? $steps[ $current_index - 1 ] : null;
$next_step = false !== $current_index && $current_index < count( $steps ) - 1 ? $steps[ $current_index + 1 ] : null;
if ( ! is_user_logged_in() ) {
    wp_safe_redirect( wp_login_url( get_permalink( $step_id ) ) );
    exit;
}
if ( ! class_exists( 'FocusOn_LMS_Bridge' ) || ! FocusOn_LMS_Bridge::user_has_access( get_current_user_id(), $step_id, $course_id ) ) {
    wp_safe_redirect( add_query_arg( 'access', 'denied', get_permalink( $course_id ) ) );
    exit;
}
get_header();
?>
<main id="main" class="learning-page">
    <div class="learning-shell">
        <aside class="lesson-sidebar"><a class="back-link" href="<?php echo esc_url( get_permalink( $course_id ) ); ?>">← 강좌로 돌아가기</a><?php focuson_demo_badge( 'DEMO LESSON' ); ?><h2><?php echo esc_html( get_the_title( $course_id ) ); ?></h2><div class="progress-meta"><span>전체 진도</span><strong><?php echo esc_html( $progress['percentage'] ); ?>%</strong></div><div class="progress-track"><span style="width:<?php echo esc_attr( $progress['percentage'] ); ?>%"></span></div><nav aria-label="강의 목차"><?php foreach ( $steps as $index => $step ) : ?><a class="<?php echo $step->ID === $step_id ? 'active' : ''; ?>" href="<?php echo esc_url( get_permalink( $step ) ); ?>"><span><?php echo esc_html( $index + 1 ); ?></span><?php echo esc_html( get_the_title( $step ) ); ?></a><?php endforeach; ?></nav></aside>
        <article class="lesson-content"><div class="lesson-top"><span class="eyebrow"><?php echo 'sfwd-topic' === get_post_type() ? 'TOPIC' : 'LESSON'; ?></span><h1><?php the_title(); ?></h1></div><div class="content-prose"><?php the_content(); ?></div><form class="complete-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post"><input type="hidden" name="action" value="focuson_complete_step"><input type="hidden" name="course_id" value="<?php echo esc_attr( $course_id ); ?>"><input type="hidden" name="step_id" value="<?php echo esc_attr( $step_id ); ?>"><?php wp_nonce_field( 'focuson_complete_step' ); ?><button class="button primary" type="submit">학습 완료</button></form><nav class="lesson-pagination" aria-label="이전 다음 강의"><?php if ( $previous_step ) : ?><a href="<?php echo esc_url( get_permalink( $previous_step ) ); ?>">← 이전 강의</a><?php else : ?><span></span><?php endif; ?><?php if ( $next_step ) : ?><a href="<?php echo esc_url( get_permalink( $next_step ) ); ?>">다음 강의 →</a><?php else : ?><a href="<?php echo esc_url( get_permalink( $course_id ) ); ?>">커리큘럼으로 →</a><?php endif; ?></nav></article>
    </div>
</main>
<?php get_footer(); ?>

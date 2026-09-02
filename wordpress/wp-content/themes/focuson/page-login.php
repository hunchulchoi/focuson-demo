<?php
if ( is_user_logged_in() ) {
    wp_safe_redirect( focuson_dashboard_url() );
    exit;
}
get_header();
$login_failed = isset( $_GET['login'] ) && 'failed' === sanitize_key( wp_unslash( $_GET['login'] ) );
?>
<main id="main" class="focus-login-page">
    <div class="focus-login-shell">
        <section class="focus-login-brand" aria-labelledby="login-brand-title">
            <div class="login-orbit login-orbit-one" aria-hidden="true"></div>
            <div class="login-orbit login-orbit-two" aria-hidden="true"></div>
            <a class="login-brand-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="brand-mark">F</span><span>FOCUS ON</span><?php focuson_demo_badge(); ?></a>
            <div class="login-brand-copy">
                <span class="eyebrow">YOUR LEARNING, CONTINUED</span>
                <h1 id="login-brand-title">멈췄던 곳에서,<br>다시 시작하세요.</h1>
                <p>수강 중인 강의와 진도를 그대로 이어서 학습할 수 있습니다.</p>
            </div>
            <div class="login-proof-grid" aria-label="학습 서비스 특징">
                <div><strong>1,200+</strong><span>강의 시간</span></div>
                <div><strong>24시간</strong><span>진도 저장</span></div>
                <div><strong>모든 기기</strong><span>이어보기</span></div>
            </div>
            <p class="login-brand-foot">국제학교 학습의 기준 · FOCUS ON</p>
        </section>

        <section class="focus-login-form-wrap" aria-labelledby="login-title">
            <div class="focus-login-form-card">
                <a class="login-back" href="<?php echo esc_url( home_url( '/' ) ); ?>">← 홈페이지로 돌아가기</a>
                <div class="login-form-head"><span class="login-form-kicker">MY CLASSROOM</span><h2 id="login-title">내 강의실 로그인</h2><p>등록한 계정으로 로그인해 학습을 계속하세요.</p></div>
                <?php if ( $login_failed ) : ?><div class="login-alert" role="alert"><strong>로그인하지 못했습니다.</strong><span>아이디와 비밀번호를 다시 확인해 주세요.</span></div><?php endif; ?>
                <?php if ( focuson_is_demo() ) : ?>
                    <div class="premium-demo-account">
                        <div><span>체험용 학생 계정</span><strong>클릭하면 입력란에 자동으로 채워집니다.</strong></div>
                        <button type="button" class="demo-fill-login" data-username="student" data-password="focuson-demo"><span><code>student</code><small>/</small><code>focuson-demo</code></span><b>계정 사용</b></button>
                    </div>
                <?php endif; ?>
                <div class="focus-login-form"><?php wp_login_form( array( 'redirect' => focuson_dashboard_url(), 'label_username' => '이메일 또는 사용자명', 'label_password' => '비밀번호', 'label_remember' => '로그인 상태 유지', 'label_log_in' => '강의실로 들어가기', 'remember' => true ) ); ?></div>
                <div class="login-form-links"><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>">비밀번호를 잊으셨나요?</a><span>로그인에 문제가 있나요? <a href="https://pf.kakao.com/_nfNWG" target="_blank" rel="noopener">상담 문의</a></span></div>
                <p class="login-security"><span aria-hidden="true">✓</span> 로그인 정보는 WordPress 보안 인증으로 처리됩니다.</p>
            </div>
        </section>
    </div>
</main>
<?php get_footer(); ?>

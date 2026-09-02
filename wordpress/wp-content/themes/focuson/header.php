<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">본문 바로가기</a>
<?php if ( focuson_is_demo() ) : ?>
<div class="demo-notice" role="status">
    <strong>DEMO SITE</strong>
    <span>이 사이트는 UI·LearnDash 연동 확인용 테스트 페이지입니다. 실제 강의 및 결제 서비스가 아닙니다.</span>
</div>
<?php endif; ?>
<?php
$home     = home_url( '/' );
$pass_ib  = home_url( '/pass-ib/' );
$pass_myp = home_url( '/pass-myp/' );
$pass_ap  = home_url( '/pass-ap/' );
$one_point = home_url( '/one-point/' );
$tutoring = home_url( '/tutoring/' );
$ib_wiki  = home_url( '/ib-wiki/' );
$our_story = home_url( '/our-story/' );
$reviews  = home_url( '/reviews/' );
$teachers = home_url( '/teachers/' );
$pricing  = home_url( '/pricing/' );
$cart     = home_url( '/cart/' );
$signup   = home_url( '/signup/' );
$my_page  = is_user_logged_in() ? focuson_dashboard_url() : home_url( '/my-page/' );
$login    = is_user_logged_in() ? wp_logout_url( $home ) : home_url( '/login/' );
$login_label = is_user_logged_in() ? '로그아웃' : '로그인';
$classroom = focuson_dashboard_url();
$ib_subjects = array(
    'math-aa'              => 'Math AA',
    'math-ai'              => 'Math AI',
    'physics'              => 'Physics',
    'chemistry'            => 'Chemistry',
    'biology'              => 'Biology',
    'economics'            => 'Economics',
    'business-management'  => 'Business Management',
);
$myp_subjects = array(
    'math'      => 'Math',
    'add-math'  => 'Additional Mathematics',
    'physics'   => 'Physics',
    'chemistry' => 'Chemistry',
    'biology'   => 'Biology',
);
$op_programs = array(
    array(
        'key'      => '1st-pass',
        'name'     => 'IB Signature 특강',
        'href'     => home_url( '/signature/' ),
        'subjects' => array( 'math-aa' => 'Math AA', 'physics' => 'Physics', 'chemistry' => 'Chemistry', 'biology' => 'Biology' ),
    ),
    array(
        'key'      => 'final',
        'name'     => 'FINAL 특강',
        'href'     => home_url( '/grand-final/' ),
        'subjects' => array( 'math-aa' => 'Math AA', 'physics' => 'Physics', 'chemistry' => 'Chemistry', 'biology' => 'Biology' ),
    ),
    array(
        'key'      => 'paper1b',
        'name'     => '과학 PAPER 1B',
        'href'     => home_url( '/paper1b/' ),
        'subjects' => array( 'physics' => 'Physics', 'chemistry' => 'Chemistry', 'biology' => 'Biology' ),
    ),
    array(
        'key'      => 'paper3',
        'name'     => '수학 PAPER 3',
        'href'     => home_url( '/paper3/' ),
        'subjects' => array( 'math-aa' => 'Math AA' ),
    ),
);
?>
<div class="utility-bar">
    <div class="container utility-bar-inner">
        <a href="<?php echo esc_url( $login ); ?>"><?php echo esc_html( $login_label ); ?></a>
        <?php if ( is_user_logged_in() ) : ?>
            <a href="<?php echo esc_url( $classroom ); ?>">내 강의실</a>
        <?php else : ?>
            <a href="<?php echo esc_url( $signup ); ?>">회원가입</a>
            <a href="<?php echo esc_url( $my_page ); ?>">My Page</a>
        <?php endif; ?>
        <a href="<?php echo esc_url( $pricing ); ?>">수업료</a>
        <a href="<?php echo esc_url( $cart ); ?>">장바구니</a>
    </div>
</div>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo esc_url( $home ); ?>" class="logo">FOCUS ON</a>
        <nav class="main-nav" aria-label="주요 메뉴" id="main-nav">
            <ul>
                <li><a class="nav-top-link" href="<?php echo esc_url( $pass_ib ); ?>">IB 인강</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $one_point ); ?>">IB 특강</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $pass_ap ); ?>">AP 특강</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $tutoring ); ?>">1:1 수업</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $ib_wiki ); ?>">IB Wiki</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $our_story ); ?>">Story</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <a class="btn btn-secondary btn-sm" href="<?php echo esc_url( $login ); ?>"><?php echo esc_html( $login_label ); ?></a>
            <a class="icon-btn" href="<?php echo esc_url( $cart ); ?>" aria-label="장바구니">
                <i class="ti ti-shopping-cart" aria-hidden="true"></i>
                <span class="cart-count" id="cart-count">0</span>
            </a>
            <button class="mobile-menu-btn" type="button" id="mobile-menu-open" aria-label="메뉴 열기">
                <i class="ti ti-menu-2" aria-hidden="true" style="font-size:22px;"></i>
            </button>
        </div>
    </div>
    <div class="mega-menu-full" id="mega-menu-full">
        <div class="container mega-menu-full-inner">
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $pass_ib ); ?>">IB 인강</a>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $pass_ib ); ?>">IB DP</a>
                    <div class="mega-col-sub"><?php foreach ( $ib_subjects as $key => $subject ) : ?><a href="<?php echo esc_url( add_query_arg( 'subject', $key, $pass_ib ) ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $pass_myp ); ?>">MYP/IGCSE</a>
                    <div class="mega-col-sub"><?php foreach ( $myp_subjects as $key => $subject ) : ?><a href="<?php echo esc_url( add_query_arg( 'subject', $key, $pass_myp ) ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $one_point ); ?>">IB 특강</a>
                <?php foreach ( $op_programs as $program ) : ?>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $program['href'] ); ?>"><?php echo esc_html( $program['name'] ); ?></a>
                    <div class="mega-col-sub"><?php foreach ( $program['subjects'] as $key => $subject ) : ?><a href="<?php echo esc_url( home_url( '/course-detail/?course=op-' . rawurlencode( $program['key'] ) . '-' . rawurlencode( $key ) ) ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $pass_ap ); ?>">AP 특강</a>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $tutoring ); ?>">1:1 수업</a>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $ib_wiki ); ?>">IB Wiki</a>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $our_story ); ?>">Story</a>
                <div class="mega-col-group"><a class="mega-col-group-title" href="<?php echo esc_url( $our_story ); ?>">Our Story</a></div>
                <div class="mega-col-group"><a class="mega-col-group-title" href="<?php echo esc_url( $reviews ); ?>">수강생 후기</a></div>
                <div class="mega-col-group"><a class="mega-col-group-title" href="<?php echo esc_url( $teachers ); ?>">Teachers</a></div>
            </div>
        </div>
    </div>
</header>
<div class="mobile-nav" id="mobile-nav">
    <div class="backdrop" id="mobile-nav-backdrop"></div>
    <div class="drawer">
        <div class="drawer-head">
            <span class="logo">FOCUS ON</span>
            <button type="button" id="mobile-menu-close" aria-label="메뉴 닫기" style="background:none;border:none;">
                <i class="ti ti-x" aria-hidden="true" style="font-size:20px;"></i>
            </button>
        </div>
        <div class="mobile-group">
            <div class="mobile-group-title">IB 인강 <i class="ti ti-chevron-down mobile-chevron" aria-hidden="true"></i></div>
            <div class="mobile-sub">
                <div class="mobile-subgroup">
                    <a href="<?php echo esc_url( $pass_ib ); ?>">IB DP</a>
                    <div class="mobile-subsub"><?php foreach ( $ib_subjects as $key => $subject ) : ?><a href="<?php echo esc_url( add_query_arg( 'subject', $key, $pass_ib ) ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
                <div class="mobile-subgroup">
                    <a href="<?php echo esc_url( $pass_myp ); ?>">MYP/IGCSE</a>
                    <div class="mobile-subsub"><?php foreach ( $myp_subjects as $key => $subject ) : ?><a href="<?php echo esc_url( add_query_arg( 'subject', $key, $pass_myp ) ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
            </div>
        </div>
        <div class="mobile-group">
            <div class="mobile-group-title">IB 특강 <i class="ti ti-chevron-down mobile-chevron" aria-hidden="true"></i></div>
            <div class="mobile-sub">
                <?php foreach ( $op_programs as $program ) : ?>
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $program['href'] ); ?>"><?php echo esc_html( $program['name'] ); ?></a></div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="mobile-group"><a class="mobile-group-title" href="<?php echo esc_url( $pass_ap ); ?>" style="text-decoration:none;">AP 특강</a></div>
        <div class="mobile-group"><a class="mobile-group-title" href="<?php echo esc_url( $tutoring ); ?>" style="text-decoration:none;">1:1 수업</a></div>
        <div class="mobile-group"><a class="mobile-group-title" href="<?php echo esc_url( $ib_wiki ); ?>" style="text-decoration:none;">IB Wiki</a></div>
        <div class="mobile-group">
            <div class="mobile-group-title">Story <i class="ti ti-chevron-down mobile-chevron" aria-hidden="true"></i></div>
            <div class="mobile-sub">
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $our_story ); ?>">Our Story</a></div>
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $reviews ); ?>">수강생 후기</a></div>
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $teachers ); ?>">Teachers</a></div>
            </div>
        </div>
        <div class="mobile-utility">
            <a href="<?php echo esc_url( $login ); ?>"><?php echo esc_html( $login_label ); ?></a>
            <a href="<?php echo esc_url( $my_page ); ?>">My Page</a>
            <a href="<?php echo esc_url( $pricing ); ?>">수업료</a>
        </div>
    </div>
</div>

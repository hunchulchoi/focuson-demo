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
$home = home_url( '/' );
$program = home_url( '/#program' );
$roadmap = home_url( '/#roadmap' );
$faculty = home_url( '/#faculty' );
$reviews = home_url( '/#reviews' );
$contact = home_url( '/#demo-contact' );
$login = is_user_logged_in() ? wp_logout_url( $home ) : home_url( '/login/' );
$login_label = is_user_logged_in() ? '로그아웃' : '로그인';
$classroom = focuson_dashboard_url();
$ib_subjects = array( 'Math AA', 'Math AI', 'Physics', 'Chemistry', 'Biology', 'Economics', 'Business Management' );
$myp_subjects = array( 'Math', 'Additional Mathematics', 'Physics', 'Chemistry', 'Biology' );
$signature_subjects = array( 'Math AA', 'Physics', 'Chemistry', 'Biology' );
$paper1b_subjects = array( 'Physics', 'Chemistry', 'Biology' );
?>
<div class="utility-bar">
    <div class="container utility-bar-inner">
        <a href="<?php echo esc_url( $login ); ?>"><?php echo esc_html( $login_label ); ?></a>
        <?php if ( is_user_logged_in() ) : ?>
            <a href="<?php echo esc_url( $classroom ); ?>">내 강의실</a>
        <?php else : ?>
            <a href="<?php echo esc_url( $login ); ?>">회원가입</a>
            <a href="<?php echo esc_url( $classroom ); ?>">My Page</a>
        <?php endif; ?>
        <a href="<?php echo esc_url( $program ); ?>">수업료</a>
        <a href="<?php echo esc_url( $classroom ); ?>">장바구니</a>
    </div>
</div>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo esc_url( $home ); ?>" class="logo">FOCUS ON</a>
        <nav class="main-nav" aria-label="주요 메뉴" id="main-nav">
            <ul>
                <li><a class="nav-top-link" href="<?php echo esc_url( $program ); ?>">IB 인강</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $roadmap ); ?>">IB 특강</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $program ); ?>">AP 특강</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $contact ); ?>">1:1 수업</a></li>
                <li><a class="nav-top-link" href="https://ibwiki.org" target="_blank" rel="noopener">IB Wiki</a></li>
                <li><a class="nav-top-link" href="<?php echo esc_url( $reviews ); ?>">Story</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <a class="btn btn-secondary btn-sm" href="<?php echo esc_url( $login ); ?>"><?php echo esc_html( $login_label ); ?></a>
            <a class="icon-btn" href="<?php echo esc_url( $classroom ); ?>" aria-label="내 강의실">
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
                <a class="mega-col-title" href="<?php echo esc_url( $program ); ?>">IB 인강</a>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $program ); ?>">IB DP</a>
                    <div class="mega-col-sub"><?php foreach ( $ib_subjects as $subject ) : ?><a href="<?php echo esc_url( $program ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $program ); ?>">MYP/IGCSE</a>
                    <div class="mega-col-sub"><?php foreach ( $myp_subjects as $subject ) : ?><a href="<?php echo esc_url( $program ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $roadmap ); ?>">IB 특강</a>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $roadmap ); ?>">IB Signature 특강</a>
                    <div class="mega-col-sub"><?php foreach ( $signature_subjects as $subject ) : ?><a href="<?php echo esc_url( $roadmap ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $roadmap ); ?>">FINAL 특강</a>
                    <div class="mega-col-sub"><?php foreach ( $signature_subjects as $subject ) : ?><a href="<?php echo esc_url( $roadmap ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $roadmap ); ?>">과학 PAPER 1B</a>
                    <div class="mega-col-sub"><?php foreach ( $paper1b_subjects as $subject ) : ?><a href="<?php echo esc_url( $roadmap ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
                <div class="mega-col-group">
                    <a class="mega-col-group-title" href="<?php echo esc_url( $roadmap ); ?>">수학 PAPER 3</a>
                    <div class="mega-col-sub"><a href="<?php echo esc_url( $roadmap ); ?>">Math AA</a></div>
                </div>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $program ); ?>">AP 특강</a>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $contact ); ?>">1:1 수업</a>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="https://ibwiki.org" target="_blank" rel="noopener">IB Wiki</a>
            </div>
            <div class="mega-col">
                <a class="mega-col-title" href="<?php echo esc_url( $reviews ); ?>">Story</a>
                <div class="mega-col-group"><a class="mega-col-group-title" href="<?php echo esc_url( $contact ); ?>">Our Story</a></div>
                <div class="mega-col-group"><a class="mega-col-group-title" href="<?php echo esc_url( $reviews ); ?>">수강생 후기</a></div>
                <div class="mega-col-group"><a class="mega-col-group-title" href="<?php echo esc_url( $faculty ); ?>">Teachers</a></div>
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
                    <a href="<?php echo esc_url( $program ); ?>">IB DP</a>
                    <div class="mobile-subsub"><?php foreach ( $ib_subjects as $subject ) : ?><a href="<?php echo esc_url( $program ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
                <div class="mobile-subgroup">
                    <a href="<?php echo esc_url( $program ); ?>">MYP/IGCSE</a>
                    <div class="mobile-subsub"><?php foreach ( $myp_subjects as $subject ) : ?><a href="<?php echo esc_url( $program ); ?>"><?php echo esc_html( $subject ); ?></a><?php endforeach; ?></div>
                </div>
            </div>
        </div>
        <div class="mobile-group">
            <div class="mobile-group-title">IB 특강 <i class="ti ti-chevron-down mobile-chevron" aria-hidden="true"></i></div>
            <div class="mobile-sub">
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $roadmap ); ?>">IB Signature 특강</a></div>
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $roadmap ); ?>">FINAL 특강</a></div>
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $roadmap ); ?>">과학 PAPER 1B</a></div>
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $roadmap ); ?>">수학 PAPER 3</a></div>
            </div>
        </div>
        <div class="mobile-group"><a class="mobile-group-title" href="<?php echo esc_url( $program ); ?>" style="text-decoration:none;">AP 특강</a></div>
        <div class="mobile-group"><a class="mobile-group-title" href="<?php echo esc_url( $contact ); ?>" style="text-decoration:none;">1:1 수업</a></div>
        <div class="mobile-group"><a class="mobile-group-title" href="https://ibwiki.org" target="_blank" rel="noopener" style="text-decoration:none;">IB Wiki</a></div>
        <div class="mobile-group">
            <div class="mobile-group-title">Story <i class="ti ti-chevron-down mobile-chevron" aria-hidden="true"></i></div>
            <div class="mobile-sub">
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $contact ); ?>">Our Story</a></div>
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $reviews ); ?>">수강생 후기</a></div>
                <div class="mobile-subgroup"><a href="<?php echo esc_url( $faculty ); ?>">Teachers</a></div>
            </div>
        </div>
        <div class="mobile-utility">
            <a href="<?php echo esc_url( $login ); ?>"><?php echo esc_html( $login_label ); ?></a>
            <a href="<?php echo esc_url( $classroom ); ?>">My Page</a>
            <a href="<?php echo esc_url( $program ); ?>">수업료</a>
        </div>
    </div>
</div>

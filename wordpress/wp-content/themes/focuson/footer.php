<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <span class="logo" style="color:#fff;">FOCUS ON</span>
                <?php focuson_demo_badge( 'TEST BUILD' ); ?>
                <p>상호: 포커스온(FOCUS ON), 대표: 이동민, 조규연, 조유상</p>
                <p>서울특별시 영등포구 국회대로 38길 8, 4층 403호</p>
                <p>E-mail: focusonedu@naver.com, Phone: 010-2153-3190</p>
                <?php if ( focuson_is_demo() ) : ?><p class="demo-footer-copy">현재 화면과 강의 데이터는 개발 검수용 샘플이며 실제 운영 데이터가 아닙니다.</p><?php endif; ?>
            </div>
            <div class="footer-col">
                <h5>IB 인강</h5>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/#program' ) ); ?>">IB DP</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/#program' ) ); ?>">MYP/IGCSE</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/#program' ) ); ?>">AP Calculus</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>서비스</h5>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/#roadmap' ) ); ?>">One Point</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/#demo-contact' ) ); ?>">Tutoring</a></li>
                    <li><a href="https://ibwiki.org" target="_blank" rel="noopener">IB Wiki</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>회사</h5>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/#demo-contact' ) ); ?>">Our Story</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/#faculty' ) ); ?>">Teachers</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>채널</h5>
                <ul>
                    <li><a href="https://blog.naver.com/focuson_edu_" target="_blank" rel="noopener">네이버 블로그</a></li>
                    <li><a href="https://pf.kakao.com/_nfNWG" target="_blank" rel="noopener">카카오톡 @FOCUSON</a></li>
                    <li><a href="<?php echo esc_url( focuson_dashboard_url() ); ?>">내 강의실</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-legal">
            <p>FOCUS ON은 International Baccalaureate Organization의 공인, 인증, 제휴 기관이 아닙니다.</p>
            <p>서울특별시남부교육청 등록 원격교습학원 제6125호, 교육청 학원비 반환 규정에 따라 환불이 진행됩니다.</p>
            <p style="margin-top:8px;font-size:11.5px;">FOCUS ON 패밀리, <a href="https://focuson-edu.com" target="_blank" rel="noopener">focuson-edu.com</a>, <a href="https://nextap.org" target="_blank" rel="noopener">nextap.org</a>, <a href="https://ibwiki.com" target="_blank" rel="noopener">ibwiki.com</a></p>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> FOCUS ON. All rights reserved.</span>
            <span>사업자 정보 및 이용약관, 개인정보처리방침</span>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

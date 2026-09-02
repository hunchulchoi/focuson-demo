<?php
get_header();
$teachers = array(
    array( '이동민', 'IB Biology' ),
    array( '조유상', 'IB Math AA' ),
    array( '조규연', 'IB Physics' ),
    array( '최승호', 'Physics & Chem' ),
    array( '모상현', 'IB Math AA' ),
    array( '김희유', 'IB Economics' ),
    array( '변희정', 'IB Business' ),
    array( '정하은', 'IB Chemistry' ),
    array( '이현서', 'IGCSE Add Math' ),
    array( '이건휘', 'IB Chemistry' ),
    array( '김혜림', 'IB Math AI' ),
    array( '이채원', 'MYP/IGCSE Science' ),
);
$faqs = array(
    array( 'FOCUS PASS는 모든 과목을 원하는 만큼 수강할 수 있나요?', '네. IB 수학(AA/AI), 과학(화학/물리/생물), 사회(경제/경영) 인강을 무제한으로 수강하실 수 있습니다.<br>Questionbank가 월 2회 과목별로 제공되며, 질의응답의 경우 1:1 카카오톡 Q&A로 선생님과 직접 소통할 수 있습니다.' ),
    array( '인강과 특강 프로그램의 차이는 무엇인가요?', 'Signature 특강의 경우, 수학/과학 HL 과정에 대해서 실전 개념 및 문제풀이를 확장하여 담은 과정입니다.<br>Signature 실전개념(현장강의 녹화본) + 체화 문제풀이(문제풀이 인강)이 한 세트로 구성되어 있습니다.' ),
    array( '공부하다 질문이 있으면 어떻게 해결하나요?', '모든 FOCUS ON의 프로그램은 1:1 카카오톡 Q&A 채팅을 지원합니다.<br>게시판에 질문을 올리는 것이 아닌, 선생님에게 직접 연락할 수 있는 것이 장점입니다.<br>또한 FOCUS ON의 자료를 학습한 자체 AI인 IB WIKI를 구독하는 것도 방법입니다. 이에 대해서는 <a href="' . esc_url( home_url( '/ib-wiki/' ) ) . '">IB Wiki</a>를 참고해주세요.' ),
    array( '수강 중간에 취소나 해지도 가능한가요?', '네, 자유롭게 취소와 해지가 가능합니다.<br>환불 규정은 교육청에 정한 조례를 따르고 있습니다.' ),
    array( '인강은 언제까지 들을 수 있나요?', 'FOCUS PASS는 구독 기간 동안 전 과목을 자유롭게 수강할 수 있고, SINGLE PASS는 과목별로 정해진 수강 기간 동안 반복 수강할 수 있습니다. 프로그램별 세부 수강 기간은 각 상품 페이지에서 확인하실 수 있습니다.' ),
    array( '체화는 무엇인가요?', '체화는 개념 수업에서 배운 내용을 실제 문제에 적용해보는 FOCUS ON의 특강전용 문제풀이 과정입니다. 수업을 듣고 끝나는 것이 아니라, 배운 개념과 패턴을 직접 문제에 적용하고 틀린 부분은 해설을 통해 다시 확인하는 과정입니다.' ),
    array( '1회독 프로그램은 언제든지 수강 가능한가요?', '네 가능합니다. 정해진 특강 기간이 아니더라도 언제든지 수강할 수 있습니다. 학생의 학교 진도와 일정에 맞춰 필요한 시점에 시작하고, 자신의 속도에 맞게 전범위를 학습할 수 있습니다.' ),
);
$program = home_url( '/pass-ib/' );
$roadmap = home_url( '/one-point/' );
$contact = home_url( '/tutoring/' );
$allowed = array( 'br' => array(), 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) );
?>
<main id="main">

  <section class="hero" id="top">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow">국제학교 학습의 기준<?php focuson_demo_badge( 'UI DEMO' ); ?></span>
        <h1>국제학교에서 잘하는 학생들,<br><span style="color:var(--color-blue);">이렇게</span> 공부합니다.</h1>
        <p class="hero-sub">IB 수학/물리/화학/생물/경제/경영, AP 미적분 그리고 면접 준비까지!<br>전체 강의 1,200시간+, 누적 수강생 390명+</p>
        <div class="cta-row">
          <a href="#roadmap" class="btn btn-primary">로드맵 보기</a>
          <a href="#program" class="btn btn-secondary">프로그램 보기</a>
        </div>
        <p class="hero-lead" style="margin-top:20px;">IB 만점자, 연세대 의과대학, 전문 강사 팀이 가르치는<br>국제학교 전문 온라인 교육</p>
      </div>

      <aside class="stats-card" id="stats" aria-label="실적">
        <div class="sc-top">
          <span class="t">매년 증명하는 <span class="t-accent">FOCUS ON</span></span>
        </div>
        <div class="stats-year">
          <div class="stats-year-label">2026 <span class="badge">집계중</span></div>
          <div class="stat-grid">
            <div class="stat-box"><div class="label">IB 45점</div><div class="value">2명</div></div>
            <div class="stat-box"><div class="label">IB 44점</div><div class="value">4명</div></div>
            <div class="stat-box"><div class="label">IB 40점+</div><div class="value">30명 이상</div></div>
          </div>
        </div>
        <div class="stats-year">
          <div class="stats-year-label">2025</div>
          <div class="stat-grid">
            <div class="stat-box wide"><div class="label">연세대의대(3특)</div><div class="value">2명(전원 합격)</div></div>
            <div class="stat-box"><div class="label">IB 45점</div><div class="value">3명</div></div>
            <div class="stat-box"><div class="label">IB 44점</div><div class="value">2명</div></div>
            <div class="stat-box"><div class="label">IB 40점+</div><div class="value">21명</div></div>
          </div>
        </div>
        <div class="stats-foot">※ 응시생 중 점수 확인에 응답한 학생 기준입니다.</div>
      </aside>
    </div>
  </section>

  <section class="section-tint" id="faculty">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow">WE FOCUS ON YOU</span>
        <h2 style="font-weight:700;">여러분의 잠재력을<br>저희는 압니다</h2>
        <p>강사 20명 중 17명 연세대학교 의과대학 출신. IB FINAL 만점자 4명</p>
      </div>
      <div class="fac-grid fac-grid-main">
        <?php foreach ( $teachers as $teacher ) : ?>
          <div class="fac-card"><img src="<?php echo esc_url( focuson_prototype_asset( 'assets/teachers/cards/' . rawurlencode( $teacher[0] . '.png' ) ) ); ?>" alt="<?php echo esc_attr( $teacher[0] . ': ' . $teacher[1] ); ?>" loading="lazy"></div>
        <?php endforeach; ?>
      </div>
      <p class="fac-note"><a href="<?php echo esc_url( home_url( '/teachers/' ) ); ?>">강사진 전체 보기 →</a></p>
    </div>
  </section>

  <section id="program">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow">PROGRAMS<?php focuson_demo_badge( 'SAMPLE CONTENT' ); ?></span>
        <h2 style="font-weight:700;">검증된 콘텐츠로<br>자신있게 준비했습니다</h2>
        <p>인강부터 특강, 1:1까지. IB에 필요한 모든 콘텐츠</p>
      </div>

      <div class="explore-grid" role="tablist" aria-label="프로그램 종류">
        <button class="exp-tab" role="tab" id="tab-pass" aria-controls="panel-pass" aria-selected="true" type="button">
          <div><div class="lab">전과목 기초부터 차근차근</div><h3>IB 인강<br><span class="exp-tab-sub">IB &amp; MYP/IGCSE 강의</span></h3></div>
        </button>
        <button class="exp-tab" role="tab" id="tab-ib" aria-controls="panel-ib" aria-selected="false" type="button">
          <div><div class="lab">한 발 더 앞서가는</div><h3>IB 특강<br><span class="exp-tab-sub">시그니처 / 파이널 / 원포인트</span></h3></div>
        </button>
        <button class="exp-tab" role="tab" id="tab-ap" aria-controls="panel-ap" aria-selected="false" type="button">
          <div><div class="lab">Pattern으로 완성하는</div><h3>AP 특강<br><span class="exp-tab-sub">AP Calculus 패턴 정리</span></h3></div>
        </button>
        <button class="exp-tab" role="tab" id="tab-tutor" aria-controls="panel-tutor" aria-selected="false" type="button">
          <div><div class="lab">부족한 부분이 있다면</div><h3>1:1 수업<br><span class="exp-tab-sub">개인 과외 &amp; IA 첨삭 패키지</span></h3></div>
        </button>
      </div>

      <div class="program-panel" id="panel-pass" role="tabpanel" aria-labelledby="tab-pass">
        <div>
          <h3>FOCUS PASS</h3>
          <div class="price">IB 월 399,000원, MYP/IGCSE 월 299,000원<br>SINGLE PASS 3개월 50만~70만원</div>
          <p>학기 중 필요할 때마다 수강할 수 있는 수학/과학/사회 전 과목 인강.<br>상황에 따라 자유롭게 구독 가능합니다.</p>
        </div>
        <div class="feats">
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 수학, 과학, 사회 모두 New Syllabus 전면 재촬영</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> IB Final 44점 이상으로만 구성된 8명의 검수진</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 게시판 Q&amp;A (X), 선생님과의 1:1 카카오톡 Q&amp;A (O), 24시간 내 응답률 96%</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> HL 2과목 단일 강좌보다 합리적인 가격의 ALL PASS</div>
          <a href="<?php echo esc_url( $program ); ?>" class="more">자세히 보기 →</a>
        </div>
      </div>

      <div class="program-panel" id="panel-ib" role="tabpanel" aria-labelledby="tab-ib" hidden>
        <div>
          <h3>IB 특강</h3>
          <div class="price">Signature 시즌별 120만원~, Final 과목별 120만원~<br>One-point 과목별 50만원~</div>
          <p>단기간 필요한 목적에 맞추어 수강하는 집중 과정.<br>FOCUS ON의 IB 만점 비법을 특강에 모두 담았습니다.</p>
        </div>
        <div class="feats">
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> signature 특강: 실전 개념 + 체화 문제풀이로 완성하는 IB 수과학 HL</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 파이널 특강 : DP2 학생들을 위한 학교 Mock exam &amp; IB Final 대비 총정리 강의</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 원포인트 특강 : 과학 데이터분석 유형 P1B / 수학 수리논술 유형 P3</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 재수강의 경우, 40% 할인 적용 가능</div>
          <a href="<?php echo esc_url( $roadmap ); ?>" class="more">자세히 보기 →</a>
        </div>
      </div>

      <div class="program-panel" id="panel-ap" role="tabpanel" aria-labelledby="tab-ap" hidden>
        <div>
          <h3>AP Calculus 패턴 특강</h3>
          <div class="price">83개 Pattern 완성 강의</div>
          <p>AP를 통한 수학 선행 및 입시 경쟁력 갖추기.<br>기출문제를 패턴화하여 유형별로 분석한 문제풀이 중심의 강의입니다.</p>
        </div>
        <div class="feats">
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 인강 영상 수업 + Study guide 교재 구성</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> IB DP 및 MYP/IGCSE와 병행 수강 가능</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 한 번 배운 AP Calculus, 이제는 '패턴별 문제풀이'로 빠르게 정리</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 수학에 자신 있다면 기초 개념부터 다시 할 필요 없이, 바로 실전 중심으로 시작</div>
          <a href="<?php echo esc_url( $program ); ?>" class="more">자세히 보기 →</a>
        </div>
      </div>

      <div class="program-panel" id="panel-tutor" role="tabpanel" aria-labelledby="tab-tutor" hidden>
        <div>
          <h3>1:1 맞춤 수업 &amp; IA 첨삭 패키지</h3>
          <div class="price">IA 무제한 첨삭, 과목별 Tutoring 카톡 채널 문의</div>
          <p>학교 내신 및 Final 대비를 위한 1:1 Tutoring 수업.<br>목적에 맞게 고르는 IA 원포인트 첨삭 or 완성 패키지.</p>
        </div>
        <div class="feats">
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 검증된 Tutor들이 FOCUS ON 콘텐츠를 활용하여 진행</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 학교 내신 맞춤 문제들로 GPA 완벽 대비</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 일회성 첨삭 및 맞춤 피드백이 필요하다면 '원포인트 첨삭'</div>
          <div class="f"><i class="ti ti-check" aria-hidden="true"></i> 주제선정부터 구조 설계, 최종 점검까지 all-in-one 'IA 완성 패키지'</div>
          <a href="<?php echo esc_url( $contact ); ?>" class="more">자세히 보기 →</a>
        </div>
      </div>
    </div>
  </section>

  <section id="reviews">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow">REVIEWS</span>
        <h2 style="font-weight:700;">이미 수강한 학생들이<br>FOCUS ON을 증명합니다</h2>
        <p>IB FINAL 45점, 이제는 여러분의 차례입니다</p>
      </div>
    </div>
    <div class="review-marquee">
      <?php foreach ( array( array( 1, 3, 5, 7, 9 ), array( 2, 4, 6, 8, 10 ) ) as $row => $ids ) : ?>
        <div class="review-row">
          <div class="review-track <?php echo 0 === $row ? 'review-track-a' : 'review-track-b'; ?>">
            <?php for ( $copy = 0; $copy < 2; $copy++ ) : foreach ( $ids as $i ) : $ext = 1 === $i ? 'jpeg' : 'png'; ?>
              <div class="review-card-img"><img src="<?php echo esc_url( focuson_prototype_asset( 'assets/reviews/review-' . str_pad( (string) $i, 2, '0', STR_PAD_LEFT ) . '.' . $ext ) ); ?>" alt="수강생 카카오톡 피드백" loading="lazy"></div>
            <?php endforeach; endfor; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section-tint roadmap-section" id="roadmap">
    <div class="container">
      <div class="sec-head text-center">
        <div class="kick">Roadmap</div>
        <h2 style="font-weight:700;">FOCUS ON이 준비한<br>IB 학습 Roadmap</h2>
        <p>지금 나의 학년, 상황에 맞는 단계를 선택해보세요</p>
      </div>

      <div class="rm-stepper" id="rm-tabs" role="tablist" aria-label="학습 단계 선택">
        <div class="rm-stepper-line"><div class="rm-stepper-line-fill" id="rm-line-fill"></div></div>
        <button class="rm-step on" data-i="0" role="tab" aria-selected="true" type="button">
          <span class="rm-step-num">1</span>
          <span class="rm-step-title">Pre-IB / AP</span>
          <span class="rm-step-sub">MYP, IGCSE, AP 준비생</span>
        </button>
        <button class="rm-step" data-i="1" role="tab" aria-selected="false" type="button">
          <span class="rm-step-num">2</span>
          <span class="rm-step-title">IB DP1</span>
          <span class="rm-step-sub">DP 1년차</span>
        </button>
        <button class="rm-step" data-i="2" role="tab" aria-selected="false" type="button">
          <span class="rm-step-num">3</span>
          <span class="rm-step-title">IB DP2</span>
          <span class="rm-step-sub">DP 2년차, Final 대비</span>
        </button>
        <button class="rm-step" data-i="3" role="tab" aria-selected="false" type="button">
          <span class="rm-step-num">4</span>
          <span class="rm-step-title">입시 면접</span>
          <span class="rm-step-sub">3특, 12특 면접 대비</span>
        </button>
      </div>

      <div class="panels-wrap">
        <div class="rpanel on" data-i="0">
          <div class="card-grid">
            <a class="rm-card feat" href="#program">
              <div class="rm-card-icon"><i class="ti ti-infinity" aria-hidden="true"></i></div>
              <div class="pass-row"><span class="pass-label">MYP / IGCSE</span><span class="focus-badge">FOCUS</span></div>
              <div class="desc">IB를 위한 기초체력 다지기, 전 과목 무제한</div>
            </a>
            <a class="rm-card" href="#program">
              <div class="rm-card-icon"><i class="ti ti-books" aria-hidden="true"></i></div>
              <div class="pass-row"><span class="pass-label">MYP / IGCSE</span><span class="single-badge">SINGLE</span></div>
              <div class="desc">과목별 선택 수강</div>
            </a>
            <a class="rm-card ap-card" href="#program" style="grid-column:1/-1">
              <div class="rm-card-icon"><i class="ti ti-math-function" aria-hidden="true"></i></div>
              <div class="name">AP Calculus 패턴 특강</div>
              <div class="desc">83개 패턴으로 끝내는 문제풀이.<br>실전 모의고사를 통해 실제 시험 환경에서 연습합니다.</div>
            </a>
          </div>
        </div>

        <div class="rpanel" data-i="1">
          <div class="card-grid">
            <a class="rm-card special" href="#roadmap">
              <div class="rm-card-icon"><i class="ti ti-diamond" aria-hidden="true"></i></div>
              <div class="name">시그니처 특강 Season I</div>
              <div class="desc">포커스온의 시그니처 특강 + 체화 프로그램 (HL 전용)</div>
            </a>
            <a class="rm-card special" href="#roadmap">
              <div class="rm-card-icon"><i class="ti ti-target-arrow" aria-hidden="true"></i></div>
              <div class="name">One-point 특강</div>
              <div class="desc">과학 데이터 분석 Paper 1B / 수학 수리논술형 Paper 3</div>
            </a>
            <a class="pass-combined" href="#program">
              <div class="rm-card-icon"><i class="ti ti-infinity" aria-hidden="true"></i></div>
              <div class="pass-row"><span class="pass-label">IB PASS</span><span class="focus-badge">FOCUS</span><span class="single-badge">SINGLE</span></div>
              <div class="desc">전 과목 무제한 구독 또는 과목별 선택 수강</div>
            </a>
          </div>
        </div>

        <div class="rpanel" data-i="2">
          <div class="card-grid">
            <a class="rm-card special" href="#roadmap">
              <div class="rm-card-icon"><i class="ti ti-diamond" aria-hidden="true"></i></div>
              <div class="name">시그니처 특강 Season II</div>
              <div class="desc">포커스온의 시그니처 특강 + 체화 프로그램 (HL 전용)</div>
            </a>
            <a class="rm-card special feat" href="#roadmap">
              <div class="rm-card-icon"><i class="ti ti-target" aria-hidden="true"></i></div>
              <div class="name">Final 특강</div>
              <div class="desc">학교 Mock exam &amp; IB Final 대비 총정리</div>
            </a>
            <a class="rm-card special" href="#roadmap">
              <div class="rm-card-icon"><i class="ti ti-target-arrow" aria-hidden="true"></i></div>
              <div class="name">One-point 특강</div>
              <div class="desc">과학 데이터분석 P1B / 수학 수리논술형 P3</div>
            </a>
            <a class="rm-card" href="#program">
              <div class="rm-card-icon"><i class="ti ti-infinity" aria-hidden="true"></i></div>
              <div class="pass-row"><span class="pass-label">IB PASS</span><span class="focus-badge">FOCUS</span><span class="single-badge">SINGLE</span></div>
              <div class="desc">전 과목 무제한 구독 또는 과목별 선택 수강</div>
            </a>
          </div>
        </div>

        <div class="rpanel" data-i="3">
          <div class="card-grid">
            <a class="rm-card medical-card" href="#demo-contact">
              <div class="rm-card-icon"><i class="ti ti-stethoscope" aria-hidden="true"></i></div>
              <div class="name">메디컬 이론 면접반</div>
              <div class="desc">3특/12특 의대 면접 집중 대비</div>
            </a>
            <a class="rm-card yonko-card" href="#demo-contact">
              <div class="rm-card-icon"><i class="ti ti-building-bank" aria-hidden="true"></i></div>
              <div class="name">연대/고대 기출 면접반</div>
              <div class="desc">연세대/고려대 기출 유형 맞춤 대비</div>
            </a>
          </div>
        </div>
      </div>

      <div class="rm-foot">
        <div class="left">
          <div class="txt">
            <div class="foot-title"><strong>1:1 과외 수업</strong></div>
            <span class="foot-desc">FOCUS ON이 검증한 튜터 선생님들이 학생의 부족한 부분을 정확히 메꿔드립니다.</span>
          </div>
        </div>
        <a href="#demo-contact" class="right">상담 신청하기 →</a>
      </div>
    </div>
  </section>

  <section class="section-tint" id="demo-contact">
    <div class="container">
      <div class="mission">
        <blockquote>국제학교 교육에서의 <span>정보 불균형</span>을 해소합니다</blockquote>
        <p class="lead">인터넷 상의 출처 불명확한 정보들로 인해 많은<br class="br-mobile">학생, 학부모님들께서 입시에서 혼란을 겪습니다.<br>엄선되고 정제된 정보만 제공할 것을 모두에게 약속드립니다.</p>
        <div class="actions">
          <a href="https://blog.naver.com/focuson_edu_" target="_blank" rel="noopener" class="btn btn-secondary">네이버 블로그 칼럼 보기</a>
          <a href="https://pf.kakao.com/_nfNWG" target="_blank" rel="noopener" class="btn btn-secondary">카카오톡 채널 상담하기</a>
        </div>
      </div>
    </div>
  </section>

  <section id="faq">
    <div class="container" style="max-width:720px;">
      <div class="section-head text-center">
        <span class="eyebrow">FAQ</span>
        <h2>자주 묻는 질문</h2>
      </div>
      <div id="faq-list">
        <?php foreach ( $faqs as $i => $faq ) : ?>
          <div class="accordion-item<?php echo 0 === $i ? ' open' : ''; ?>">
            <button class="accordion-trigger" type="button">
              <?php echo esc_html( $faq[0] ); ?>
              <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="accordion-panel">
              <div class="accordion-panel-inner"><?php echo wp_kses( $faq[1], $allowed ); ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section-tint roadmap-section" id="roadmap-matrix">
    <div class="container">
      <div class="sec-head text-center">
        <div class="kick">Curriculum Roadmap</div>
        <h2 style="font-weight:700;">학년별로 보는<br>IB 커리큘럼 로드맵</h2>
        <p>지금 내 시기에 필요한 프로그램을 한눈에 확인하세요</p>
      </div>

      <div class="rmx-desktop">
        <div class="rmx-scroll">
          <div class="rmx-grid" id="rmx-grid">
            <button type="button" class="rmx-col-head" style="grid-row:1; grid-column:2 / 4;" data-period="1" aria-pressed="false">MYP/IGCSE</button>
            <button type="button" class="rmx-col-head" style="grid-row:1; grid-column:4 / 6;" data-period="2" aria-pressed="false">DP1 (G11)</button>
            <button type="button" class="rmx-col-head" style="grid-row:1; grid-column:6 / 8;" data-period="3" aria-pressed="false">DP2 (G12)</button>
            <button type="button" class="rmx-col-head" style="grid-row:1; grid-column:8 / 10;" data-period="4" aria-pressed="false">DP 이후</button>

            <div class="rmx-timebar" style="grid-row:2; grid-column:2 / 10;" aria-hidden="true"></div>

            <div class="rmx-lane-label" style="grid-row:3; grid-column:1;" data-lane="1">
              <div class="rmx-lane-title">기초부터 쌓기</div>
              <div class="rmx-lane-name">IB 인강</div>
            </div>
            <a class="rmx-cell rmx-active" data-lane="1" data-periods="1" href="#program" style="grid-row:3; grid-column:2 / 4;">
              <div class="rmx-cell-title">MYP / IGCSE 인강</div>
              <div class="rmx-cell-sub">수학 / 물리 / 생물 / 화학</div>
            </a>
            <a class="rmx-cell rmx-active" data-lane="1" data-periods="2" href="#program" style="grid-row:3; grid-column:4 / 6;">
              <div class="rmx-cell-title">IB DP 인강</div>
              <div class="rmx-cell-sub">수학 / 과학 (물리/화학/생물) / 사회 (경영/경제)</div>
              <div class="rmx-cell-sub">Questionbank로 문제풀이 보충</div>
            </a>
            <a class="rmx-cell rmx-active" data-lane="1" data-periods="3" href="#program" style="grid-row:3; grid-column:6 / 8;">
              <div class="rmx-cell-title">Final 대비</div>
            </a>
            <div class="rmx-cell rmx-inactive" data-periods="4" aria-label="이 시기엔 필요 없음" style="grid-row:3; grid-column:8 / 10;">—</div>

            <div class="rmx-lane-label" style="grid-row:4 / span 3; grid-column:1;" data-lane="2">
              <div class="rmx-lane-title">실전 점수 올리기</div>
              <div class="rmx-lane-name">IB 특강 (수/과 HL)</div>
            </div>
            <div class="rmx-cell rmx-inactive" data-periods="1" aria-label="이 시기엔 필요 없음" style="grid-row:4 / span 2; grid-column:2 / 4;">—</div>
            <a class="rmx-cell rmx-active" data-lane="2" data-periods="2,3" href="#roadmap" style="grid-row:4; grid-column:4 / 8;">
              <div class="rmx-cell-title">시그니처 특강 : 실전개념 + 문제풀이</div>
              <div class="rmx-chips"><span class="rmx-chip">시그니처 DP1</span><span class="rmx-chip">시그니처 DP2</span></div>
              <hr class="rmx-divider">
              <div class="rmx-cell-sub">DP1 + DP2 함께 들으면 전 범위 1회독</div>
            </a>
            <div class="rmx-cell rmx-inactive" data-periods="4" aria-label="이 시기엔 필요 없음" style="grid-row:4 / span 2; grid-column:8 / 10;">—</div>
            <a class="rmx-cell rmx-active" data-lane="2" data-periods="2,3" href="#roadmap" style="grid-row:5; grid-column:4 / 8;">
              <div class="rmx-cell-title">Paper 별 원포인트로 맞춤 대비</div>
              <div class="rmx-chips"><span class="rmx-chip">P1B / 과학 데이터 및 실험분석</span><span class="rmx-chip">P3 / 수학 수리논술형</span></div>
            </a>
            <div class="rmx-cell rmx-inactive" data-periods="1,2,3" aria-label="이 시기엔 필요 없음" style="grid-row:6; grid-column:2 / 7;">—</div>
            <a class="rmx-cell rmx-active" data-lane="2" data-periods="3,4" href="#roadmap" style="grid-row:6; grid-column:7 / 9;">
              <div class="rmx-cell-title">파이널</div>
              <div class="rmx-cell-sub">DP2 Final / 학교 Final 대비 / 문제풀이 집중</div>
            </a>
            <div class="rmx-cell rmx-inactive" data-periods="4" aria-label="이 시기엔 필요 없음" style="grid-row:6; grid-column:9 / 10;">—</div>

            <div class="rmx-lane-label" style="grid-row:7; grid-column:1;" data-lane="3">
              <div class="rmx-lane-title">구멍 메우기</div>
              <div class="rmx-lane-name">1:1 수업</div>
            </div>
            <a class="rmx-cell rmx-active rmx-cell-1on1" data-lane="3" data-periods="1,2,3,4" href="#demo-contact" style="grid-row:7; grid-column:2 / 10;">
              <div class="rmx-cell-title">1:1 과외 : 전 구간 상시</div>
              <div class="rmx-cell-sub">MYP/IGCSE 부터 DP1, DP2, 면접 준비기간까지. 본인이 필요한 부분만 집중해서.</div>
              <div class="rmx-ia-grid">
                <div class="rmx-ia-box">
                  <div class="rmx-ia-title">IA 수업</div>
                  <div class="rmx-chips"><span class="rmx-chip">첨삭형</span><span class="rmx-chip">완성 패키지형</span></div>
                </div>
              </div>
            </a>

            <div class="rmx-lane-label" style="grid-row:8; grid-column:1;" data-lane="4">
              <div class="rmx-lane-title">미리 앞서가기</div>
              <div class="rmx-lane-name">AP Calculus</div>
            </div>
            <a class="rmx-cell rmx-active" data-lane="4" data-periods="1" href="#program" style="grid-row:8; grid-column:2 / 4;">
              <div class="rmx-cell-title">AP Calculus</div>
              <div class="rmx-cell-sub">IB 수학 선행 + 스펙</div>
            </a>
            <a class="rmx-cell rmx-active" data-lane="4" data-periods="2" href="#program" style="grid-row:8; grid-column:4 / 6;">
              <div class="rmx-cell-title">AP Calculus 병행</div>
              <div class="rmx-cell-sub">패턴별 풀이로 단기 5점 완성</div>
            </a>
            <div class="rmx-cell rmx-inactive" data-periods="3,4" aria-label="이 시기엔 필요 없음" style="grid-row:8; grid-column:6 / 10;">—</div>

            <div class="rmx-lane-label" style="grid-row:9; grid-column:1;" data-lane="5">
              <div class="rmx-lane-title">그 다음 준비하기</div>
              <div class="rmx-lane-name">면접수업</div>
            </div>
            <div class="rmx-cell rmx-inactive" data-periods="1,2,3" aria-label="이 시기엔 필요 없음" style="grid-row:9; grid-column:2 / 8;">—</div>
            <a class="rmx-cell rmx-active" data-lane="5" data-periods="4" href="https://blog.naver.com/focuson_edu_" target="_blank" rel="noopener" style="grid-row:9; grid-column:8 / 10;">
              <div class="rmx-cell-title">재외국민 대입 면접</div>
              <div class="rmx-cell-sub">메디컬(의치약수) / 연고대 / 실전모의면접</div>
            </a>
          </div>
        </div>
        <p class="rmx-hint">좌우로 넘겨보세요.<br>가로로 보시거나 웹에서 보시면 더 보기 편합니다.</p>
      </div>
    </div>
  </section>

</main>
<?php get_footer(); ?>

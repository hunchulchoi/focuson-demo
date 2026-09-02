// SINGLE PASS 과목별 6개월 수강료(만원). 2026-08 /pricing/ 리빌드 시 확정.
const SINGLE_PASS_DURATION = '6개월';
const IB_SUBJECTS = [
  { key: 'math-aa', name: 'Math AA', teachers: ['조유상 원장', '모상현 선생님'], lessonsHL: 10, lessonsSL: 8, pricePerTerm: 100 },
  { key: 'math-ai', name: 'Math AI', teachers: ['김혜림 선생님', '조유상 원장'], coTeach: true, lessonsHL: 9, lessonsSL: 7, pricePerTerm: 100 },
  { key: 'physics', name: 'Physics', teachers: ['조규연 원장'], lessonsHL: 8, lessonsSL: 6, pricePerTerm: 120 },
  { key: 'chemistry', name: 'Chemistry', teachers: ['정하은 선생님', '이건휘 선생님', '최승호 선생님'], lessonsHL: 9, lessonsSL: 7, pricePerTerm: 120 },
  { key: 'biology', name: 'Biology', teachers: ['이동민 원장'], lessonsHL: 8, lessonsSL: 6, pricePerTerm: 120 },
  { key: 'economics', name: 'Economics', teachers: ['김희유 선생님'], lessonsHL: 7, lessonsSL: 5, pricePerTerm: 90 },
  { key: 'business-management', name: 'Business Management', teachers: ['변희정 선생님'], lessonsHL: 7, lessonsSL: 5, pricePerTerm: 90 }
];

const MYP_SUBJECTS = [
  { key: 'math', name: 'Math', teachers: ['김혜림 선생님'], lessons: 8, pricePerTerm: 80 },
  { key: 'add-math', name: 'Additional Mathematics', teachers: ['이현서 선생님'], lessons: 8, pricePerTerm: 80 },
  { key: 'physics', name: 'Physics', teachers: ['최승호 선생님', '이채원 선생님'], lessons: 7, pricePerTerm: 90 },
  { key: 'chemistry', name: 'Chemistry', teachers: ['이채원 선생님'], lessons: 7, pricePerTerm: 90 },
  { key: 'biology', name: 'Biology', teachers: ['이채원 선생님'], lessons: 7, pricePerTerm: 90 }
];

const ONE_POINT_PROGRAMS = [
  { key: '1st-pass', name: 'IB Signature 특강', href: '/signature/', duration: '방학 1회독', target: '방학을 앞둔 IB DP 학생', navDesc: '실전개념 강의와 체화 문제풀이 훈련을 한 세트로, IB 수과학 HL 방학 1회독을 완성합니다.', desc: 'FOCUS ON의 주력 프로그램. Signature 교재로 완성하는 실전개념 강의와, 체화 교재로 훈련하는 패턴, 난이도별 문제풀이 강의.<br>두 강의가 한 세트로 IB 수과학 HL 방학 1회독을 완성하는 녹화 강의입니다.', subjects: ['math-aa', 'physics', 'chemistry', 'biology'] },
  { key: 'final', name: 'FINAL 특강', href: '/grand-final/', duration: '10주', target: 'IB Final을 앞둔 DP2 학생', navDesc: '전범위를 단원별로 정리하는 FINAL 특강과, 새로운 유형에 대비하는 Sniper 모의고사로 7점을 향한 마지막 단계를 완성합니다.', desc: '전범위를 단원별로 정리할 수 있는 "FINAL 특강"<br>새로운 문제유형 대비를 위한 높은 적중률의 "Sniper 모의고사"<br>7점을 향한 마지막 단계, FINAL 특강 녹화본입니다.', subjects: ['math-aa', 'physics', 'chemistry', 'biology'] },
  { key: 'paper1b', name: '과학 PAPER 1B', href: '/paper1b/', badge: 'PAPER 1B', duration: '4주', target: 'IB Final을 앞둔 DP2 학생', navDesc: '물리, 화학, 생물 Paper 1B의 Data-based Questions를 기출 분석과 예상문제 풀이로 집중 대비합니다.', desc: '물리/화학/생물 P1B의 Data-based Questions<br>기출문제 분석과 예상문제 풀이를 통해 집중적으로 대비하는 특강입니다.', subjects: ['physics', 'chemistry', 'biology'] },
  { key: 'paper3', name: '수학 PAPER 3', href: '/paper3/', badge: 'PAPER 3', duration: '5주', target: 'P1, P2 학습을 마친 DP2 학생', navDesc: '기출문제 분석과 예상문제 풀이로, 길고 낯선 Paper 3 문제에서 흐름을 읽는 연습을 합니다.', desc: '수학 Paper3 기출문제 분석과 예상문제 풀이를 통해 안정적인 7점의 발판을 만드는 특강입니다.', subjects: ['math-aa'] }
];

function ibSubject(key) {
  return IB_SUBJECTS.find(s => s.key === key);
}

function teacherSlug(teacher, idx) {
  return `t${idx + 1}`;
}

// PASS 강의 가격: 원장(이동민, 조유상, 조규연) 강의는 상위 티어, 그 외는 표준 티어. MYP/IGCSE는 레벨 구분 없이 고정.
const PASS_DIRECTOR_NAMES = ['이동민', '조유상', '조규연'];
const PASS_PRICE_TABLE = {
  director: { HL: 800000, SL: 650000 },
  standard: { HL: 700000, SL: 550000 },
  myp: 600000
};
function isDirectorTeacher(teacherStr) {
  return PASS_DIRECTOR_NAMES.some(name => teacherStr.includes(name));
}
function formatPassPrice(amount) {
  return `3개월 ${amount.toLocaleString('ko-KR')}원`;
}

// 과목별 강의 카드 썸네일. id로 매칭, 없으면 텍스트 플레이스홀더로 대체.
const COURSE_THUMBS = {
  'ib-math-aa-hl-t1': 'https://focuson-toss-concept.vercel.app/assets/courses/math-aa-조유상.png',
  'ib-math-aa-sl-t1': 'https://focuson-toss-concept.vercel.app/assets/courses/math-aa-조유상.png',
  'ib-math-aa-hl-t2': 'https://focuson-toss-concept.vercel.app/assets/courses/math-aa-모상현.png',
  'ib-math-aa-sl-t2': 'https://focuson-toss-concept.vercel.app/assets/courses/math-aa-모상현.png',
  'ib-math-ai-hl': 'https://focuson-toss-concept.vercel.app/assets/courses/math-ai-조유상-김혜림.png',
  'ib-math-ai-sl': 'https://focuson-toss-concept.vercel.app/assets/courses/math-ai-조유상-김혜림.png',
  'ib-physics-hl': 'https://focuson-toss-concept.vercel.app/assets/courses/physics-조규연.png',
  'ib-physics-sl': 'https://focuson-toss-concept.vercel.app/assets/courses/physics-조규연.png',
  'ib-chemistry-hl-t1': 'https://focuson-toss-concept.vercel.app/assets/courses/chemistry-정하은.png',
  'ib-chemistry-sl-t1': 'https://focuson-toss-concept.vercel.app/assets/courses/chemistry-정하은.png',
  'ib-chemistry-hl-t2': 'https://focuson-toss-concept.vercel.app/assets/courses/chemistry-이건휘.png',
  'ib-chemistry-sl-t2': 'https://focuson-toss-concept.vercel.app/assets/courses/chemistry-이건휘.png',
  'ib-chemistry-hl-t3': 'https://focuson-toss-concept.vercel.app/assets/courses/chemistry-최승호.png',
  'ib-chemistry-sl-t3': 'https://focuson-toss-concept.vercel.app/assets/courses/chemistry-최승호.png',
  'ib-biology-hl': 'https://focuson-toss-concept.vercel.app/assets/courses/biology-이동민.png',
  'ib-biology-sl': 'https://focuson-toss-concept.vercel.app/assets/courses/biology-이동민.png',
  'ib-economics-hl': 'https://focuson-toss-concept.vercel.app/assets/courses/economics-김희유.png',
  'ib-economics-sl': 'https://focuson-toss-concept.vercel.app/assets/courses/economics-김희유.png',
  'ib-business-management-hl': 'https://focuson-toss-concept.vercel.app/assets/courses/business-변희정.png',
  'ib-business-management-sl': 'https://focuson-toss-concept.vercel.app/assets/courses/business-변희정.png',
  'myp-math': 'https://focuson-toss-concept.vercel.app/assets/courses/myp-math-김혜림.png',
  'myp-add-math': 'https://focuson-toss-concept.vercel.app/assets/courses/myp-addmath-이현서.png',
  'myp-physics-t1': 'https://focuson-toss-concept.vercel.app/assets/courses/myp-physics-최승호.png',
  'myp-physics-t2': 'https://focuson-toss-concept.vercel.app/assets/courses/myp-physics-이채원.png',
  'myp-chemistry': 'https://focuson-toss-concept.vercel.app/assets/courses/myp-chemistry-이채원.png',
  'myp-biology': 'https://focuson-toss-concept.vercel.app/assets/courses/myp-biology-이채원.png'
};

const PASS_COURSES = [];
IB_SUBJECTS.forEach(s => {
  ['HL', 'SL'].forEach(level => {
    if (s.coTeach) {
      const id = `ib-${s.key}-${level.toLowerCase()}`;
      PASS_COURSES.push({
        id,
        type: 'pass',
        track: 'IB',
        subjectKey: s.key,
        subject: s.name,
        level: level,
        title: `${s.name} ${level}`,
        teacher: s.teachers.join(', '),
        lessons: level === 'HL' ? s.lessonsHL : s.lessonsSL,
        duration: '6개월',
        tag: '',
        price: formatPassPrice(PASS_PRICE_TABLE[isDirectorTeacher(s.teachers.join(' ')) ? 'director' : 'standard'][level]),
        thumb: COURSE_THUMBS[id] || null
      });
      return;
    }
    s.teachers.forEach((teacher, idx) => {
      const multi = s.teachers.length > 1;
      const id = `ib-${s.key}-${level.toLowerCase()}${multi ? '-' + teacherSlug(teacher, idx) : ''}`;
      PASS_COURSES.push({
        id,
        type: 'pass',
        track: 'IB',
        subjectKey: s.key,
        subject: s.name,
        level: level,
        title: `${s.name} ${level}`,
        teacher: teacher,
        lessons: level === 'HL' ? s.lessonsHL : s.lessonsSL,
        duration: '6개월',
        tag: '',
        price: formatPassPrice(PASS_PRICE_TABLE[isDirectorTeacher(teacher) ? 'director' : 'standard'][level]),
        thumb: COURSE_THUMBS[id] || null
      });
    });
  });
});
MYP_SUBJECTS.forEach(s => {
  s.teachers.forEach((teacher, idx) => {
    const multi = s.teachers.length > 1;
    const id = `myp-${s.key}${multi ? '-' + teacherSlug(teacher, idx) : ''}`;
    PASS_COURSES.push({
      id,
      type: 'pass',
      track: 'MYP/IGCSE',
      subjectKey: s.key,
      subject: s.name,
      level: '',
      title: s.name,
      teacher: teacher,
      lessons: s.lessons,
      duration: '6개월',
      tag: '',
      price: formatPassPrice(PASS_PRICE_TABLE.myp),
      thumb: COURSE_THUMBS[id] || null
    });
  });
});

// AP Calculus 패턴 특강 (/pass-ap/). IB/MYP와 달리 레벨 구분 없이 단일 패키지로 운영.
PASS_COURSES.push({
  id: 'ap-calculus',
  type: 'pass',
  track: 'AP',
  subjectKey: 'calculus',
  subject: 'AP Calculus',
  level: '',
  title: 'AP Calculus 패턴 특강',
  teacher: 'Mia Kwon, Vivian Lee, Euichan Shin',
  lessons: 83,
  duration: '',
  tag: '',
  price: '1,500,000원',
  thumb: 'https://focuson-toss-concept.vercel.app/assets/courses/ap-calculus-cover.png'
});

const FIRST_PASS_TITLES = {
  'math-aa': 'Math AA HL Signature',
  'physics': 'Physics HL Signature',
  'chemistry': 'Chemistry HL Signature',
  'biology': 'Biology HL Signature'
};

const FIRST_PASS_TEACHERS = {
  'math-aa': '조유상 원장',
  'physics': '조규연 원장',
  'chemistry': '이동민 원장',
  'biology': '이동민 원장'
};

const FINAL_TEACHERS = {
  'math-aa': '조유상 원장',
  'chemistry': '이동민 원장'
};

const FINAL_TITLES = {
  'math-aa': 'MATH AA FINAL 특강',
  'physics': 'PHYSICS FINAL 특강',
  'chemistry': 'CHEMISTRY FINAL 특강',
  'biology': 'BIOLOGY FINAL 특강'
};

const ONE_POINT_COURSES = [];
ONE_POINT_PROGRAMS.forEach(p => {
  p.subjects.forEach(subKey => {
    const s = ibSubject(subKey);
    ONE_POINT_COURSES.push({
      id: `op-${p.key}-${subKey}`,
      type: 'onepoint',
      program: p.key,
      programName: p.badge || p.name,
      programDesc: p.desc,
      subjectKey: subKey,
      subject: s.name,
      teacher: p.key === '1st-pass' ? FIRST_PASS_TEACHERS[subKey]
        : (p.key === 'final' && FINAL_TEACHERS[subKey]) ? FINAL_TEACHERS[subKey]
        : (p.key === 'paper3' && subKey === 'math-aa') ? '조유상 원장'
        : (p.key === 'paper1b' && subKey === 'chemistry') ? '이동민 원장'
        : s.teachers.join(', '),
      title: p.key === '1st-pass' ? FIRST_PASS_TITLES[subKey] : p.key === 'final' ? FINAL_TITLES[subKey] : `${s.name.toUpperCase()} ${p.badge || p.name}`,
      lessons: p.key === '1st-pass' ? 8 : (p.key === 'final' ? 6 : 4),
      duration: p.duration,
      tag: 'One Point'
    });
  });
});

const ALL_COURSES = PASS_COURSES.concat(ONE_POINT_COURSES);

function findCourse(id) {
  return ALL_COURSES.find(c => c.id === id);
}

function genericCurriculum(course) {
  if (course.id === 'ap-calculus') {
    return [
      { title: 'Unit 1. Limits & Continuity 패턴', lessons: 15 },
      { title: 'Unit 2. Derivatives 패턴', lessons: 20 },
      { title: 'Unit 3. Applications of Derivatives 패턴', lessons: 18 },
      { title: 'Unit 4. Integrals 패턴', lessons: 18 },
      { title: 'Unit 5. Applications of Integrals & Series 패턴', lessons: 12 }
    ];
  }
  if (course.id === 'ib-physics-hl') {
    return [
      { title: 'Ch 1. Measurements and Uncertainties', lessons: 3 },
      { title: 'Ch 2. Mechanics', lessons: 5 },
      { title: 'Ch 3. Thermal Physics', lessons: 4 },
      { title: 'Ch 4. Waves', lessons: 4 },
      { title: 'Ch 5. Electricity and Magnetism', lessons: 5 }
    ];
  }
  if (course.id === 'op-paper3-math-aa') {
    return [
      { title: '1회차. 수열 / 다항식 / 함수', desc: 'DP1 때 배우는 단원이라 오히려 낯설게 느껴지는 영역. 이론을 보충해 기본기를 다집니다.' },
      { title: '2회차. 미적분: 기본 미적분과 그래프', desc: '가장 많이 출제되는 영역. 긴 문제와 그래프적 특징을 이용하는 문제를 충분히 연습합니다.' },
      { title: '3회차. 심화 미적분과 도형 문제 (+벡터)', desc: 'Maclaurin Series, 미분방정식을 집중 공략하고, 2025 등장한 벡터 연계 문제도 다룹니다.' },
      { title: '4회차. Probability / Statistics / Complex Number', desc: '가장 적게 출제되는 단원인 만큼, 기출과 예상 문제로 확실히 정복합니다.' }
    ];
  }
  const unitCount = Math.min(5, Math.max(3, Math.round(course.lessons / 2)));
  return Array.from({ length: unitCount }, (_, i) => ({
    title: `Unit ${i + 1}. ${course.subject} 핵심 개념 ${i + 1}`,
    lessons: 2 + (i % 3)
  }));
}

// IB 1회독(Signature), Final 대비는 수학(Math AA), 물리, 화학, 생물 4과목만 운영됩니다.
const FIRST_PASS_SUBJECT_KEYS = ONE_POINT_PROGRAMS.find(p => p.key === '1st-pass').subjects;
const FINAL_SUBJECT_KEYS = ONE_POINT_PROGRAMS.find(p => p.key === 'final').subjects;

const FOCUS_DATA = {
  teachersIB: [
    { name: '이동민', credential: '연세대학교 의과대학 / IB FINAL 45', link: '/signature/', contents: [
        { subject: 'IB Chemistry', programs: ['Signature 특강', 'Final 특강', 'Paper 1B 특강'] },
        { subject: 'IB Biology', programs: ['FOCUS PASS', 'Signature 특강', 'Final 특강', 'Paper 1B 특강'] }
      ] },
    { name: '조유상', credential: '연세대학교 의과대학 / 한국수학올림피아드 금상', link: '/signature/', contents: [
        { subject: 'IB Math AA', programs: ['FOCUS PASS', 'Signature 특강', 'Final 특강', 'Paper 3 특강'] }
      ] },
    { name: '조규연', credential: '연세대학교 의과대학 / 물리교육학회 Expert', link: '/signature/', contents: [
        { subject: 'IB Physics', programs: ['FOCUS PASS', 'Signature 특강', 'Final 특강', 'Paper 1B 특강'] }
      ] },
    { name: '최승호', credential: '연세대학교 의과대학 / Dulwich Beijing 수석졸업', link: '/course-detail/?course=ib-chemistry-hl-t3', contents: [
        { subject: 'IB Chemistry', programs: ['FOCUS PASS'] }
      ] },
    { name: '모상현', credential: '연세대학교 의과대학 / IB FINAL 44', link: '/course-detail/?course=ib-math-aa-hl-t2', contents: [
        { subject: 'IB Math AA', programs: ['FOCUS PASS'] }
      ] },
    { name: '정하은', credential: '연세대학교 의과대학 / IB FINAL 45', link: '/course-detail/?course=ib-chemistry-hl-t1', contents: [
        { subject: 'IB Chemistry', programs: ['FOCUS PASS'] }
      ] },
    { name: '이건휘', credential: '연세대학교 의과대학 / 한국 화학 올림피아드', link: '/course-detail/?course=ib-chemistry-hl-t2', contents: [
        { subject: 'IB Chemistry', programs: ['FOCUS PASS'] }
      ] },
    { name: '김혜림', credential: '연세대학교 의과대학 / 대전동신과학고 수석졸업', link: '/course-detail/?course=ib-math-ai-hl', contents: [
        { subject: 'IB Math AI', programs: ['FOCUS PASS'] }
      ] },
    { name: '김희유', credential: '연세대학교 경제학 & 사회학 / IB FINAL 43', link: '/course-detail/?course=ib-economics-hl', contents: [
        { subject: 'IB Economics', programs: ['FOCUS PASS'] }
      ] },
    { name: '변희정', credential: '연세대학교 경영학 & 문헌정보 / IB FINAL 42', link: '/course-detail/?course=ib-business-management-hl', contents: [
        { subject: 'IB Business Management', programs: ['FOCUS PASS'] }
      ] }
  ],
  teachersMYP: [
    { name: '최승호', credential: '연세대학교 의과대학 / Dulwich Beijing 수석졸업', link: '/course-detail/?course=myp-physics-t1', contents: [
        { subject: 'Pre-IB Physics', programs: ['FOCUS PASS'] }
      ] },
    { name: '이현서', credential: '연세대학교 의과대학 / 한국수학올림피아드 수상', link: '/course-detail/?course=myp-add-math', contents: [
        { subject: 'Pre-IB Math', programs: ['FOCUS PASS'] }
      ] },
    { name: '이채원', credential: '연세대학교 의과대학 / 세종과학고 수석졸업', link: '/course-detail/?course=myp-physics-t2', contents: [
        { subject: 'MYP/IGCSE Bio, Chem, Physics', programs: ['FOCUS PASS'] }
      ] },
    { name: '김혜림', credential: '연세대학교 의과대학 / 대전동신과학고 수석졸업', link: '/course-detail/?course=myp-math', contents: [
        { subject: 'MYP/IGCSE Math', programs: ['FOCUS PASS'] }
      ] }
  ],
  teachersAP: [
    { name: 'Euichan Shin', credential: '연세대학교 의과대학 / AP 5점 13개 취득' },
    { name: 'Mia Kwon', credential: '연세대학교 의과대학 / AP Cal 5점, IB FINAL 45' },
    { name: 'Vivi Lee', credential: '연세대학교 의과대학 / 수학올림피아드 금상' }
  ],
  tutoringStaff: [
    { name: 'Alice Kim', credential: '연세대학교 의과대학 / IB FINAL 45' },
    { name: 'Michelle Gu', credential: '연세대학교 의과대학 / IB FINAL 44' },
    { name: 'Hazel Lim', credential: '연세대학교 의과대학 / IGCSE 11 A*' },
    { name: 'Jooah Kim', credential: '연세대학교 의과대학 / IB FINAL 45' },
    { name: 'Jiyoon Kim', credential: '연세대학교 의과대학 / IB FINAL 45' },
    { name: 'Yewon Kim', credential: '연세대학교 의과대학 / IB FINAL 45' },
    { name: 'Seoyoon Lee', credential: '연세대학교 의과대학 / IB FINAL 44' },
    { name: 'HK Kim', credential: '연세대학교 전기전자공학과 / IB FINAL 44' },
    { name: 'Yonu Cim', credential: 'KAIST 원자력공학과 / IB FINAL 43' },
    { name: 'Jiyoon Chung', credential: 'NUS 화학공학과 / IB FINAL 42' }
  ],
  featuredCourses: [
    findCourse('ib-physics-hl'),
    findCourse('ib-math-aa-hl-t1'),
    findCourse('ib-math-aa-hl-t2'),
    findCourse('ib-chemistry-sl-t1')
  ],
  onePoint: ONE_POINT_PROGRAMS.map(p => ({
    key: p.key,
    icon: p.key === '1st-pass' ? 'ti-diamond' : p.key === 'final' ? 'ti-target' : p.key === 'paper1b' ? 'ti-flask' : 'ti-math-function',
    title: p.name,
    desc: p.desc,
    subjects: p.subjects.map(k => ibSubject(k).name).join(', ')
  })),
  faqs: [
    { q: 'FOCUS PASS는 모든 과목을 원하는 만큼 수강할 수 있나요?', a: '네. IB 수학(AA/AI), 과학(화학/물리/생물), 사회(경제/경영) 인강을 무제한으로 수강하실 수 있습니다.<br>Questionbank가 월 2회 과목별로 제공되며, 질의응답의 경우 1:1 카카오톡 Q&A로 선생님과 직접 소통할 수 있습니다.' },
    { q: '인강과 특강 프로그램의 차이는 무엇인가요?', a: 'Signature 특강의 경우, 수학/과학 HL 과정에 대해서 실전 개념 및 문제풀이를 확장하여 담은 과정입니다.<br>Signature 실전개념(현장강의 녹화본) + 체화 문제풀이(문제풀이 인강)이 한 세트로 구성되어 있습니다.' },
    { q: '공부하다 질문이 있으면 어떻게 해결하나요?', a: '모든 FOCUS ON의 프로그램은 1:1 카카오톡 Q&A 채팅을 지원합니다.<br>게시판에 질문을 올리는 것이 아닌, 선생님에게 직접 연락할 수 있는 것이 장점입니다.<br>또한 FOCUS ON의 자료를 학습한 자체 AI인 IB WIKI를 구독하는 것도 방법입니다. 이에 대해서는 <a href="https://ibwiki.org" target="_blank" rel="noopener">ibwiki.org</a>를 참고해주세요.' },
    { q: '수강 중간에 취소나 해지도 가능한가요?', a: '네, 자유롭게 취소와 해지가 가능합니다.<br>환불 규정은 교육청에 정한 조례를 따르고 있습니다. 이에 대해서는 <a href="https://naver.com" target="_blank" rel="noopener">이용약관</a>을 참고해주세요.' },
    { q: '인강은 언제까지 들을 수 있나요?', a: 'FOCUS PASS는 구독 기간 동안 전 과목을 자유롭게 수강할 수 있고, SINGLE PASS는 과목별로 정해진 수강 기간 동안 반복 수강할 수 있습니다. 프로그램별 세부 수강 기간은 각 상품 페이지에서 확인하실 수 있습니다.' },
    { q: '체화는 무엇인가요?', a: '체화는 개념 수업에서 배운 내용을 실제 문제에 적용해보는 FOCUS ON의 특강전용 문제풀이 과정입니다. 수업을 듣고 끝나는 것이 아니라, 배운 개념과 패턴을 직접 문제에 적용하고 틀린 부분은 해설을 통해 다시 확인하는 과정입니다.' },
    { q: '1회독 프로그램은 언제든지 수강 가능한가요?', a: '네 가능합니다. 정해진 특강 기간이 아니더라도 언제든지 수강할 수 있습니다. 학생의 학교 진도와 일정에 맞춰 필요한 시점에 시작하고, 자신의 속도에 맞게 전범위를 학습할 수 있습니다.' }
  ]
};

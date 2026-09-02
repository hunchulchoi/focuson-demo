function initialsOf(name) {
    return name.split(' ').map(w => w[0]).join('').toUpperCase();
  }
  const DIRECTOR_NAMES = ['이동민', '조유상', '조규연'];
  function titleFor(name) {
    return DIRECTOR_NAMES.includes(name) ? '원장' : '선생님';
  }
  // 사진이 없는 경우(아직 자산이 없는 AP/검수진 등) 이니셜 원형으로 자동 대체
  function avatarHTML(name) {
    return `<div class="avatar">
        <img src="https://focuson-toss-concept.vercel.app/assets/teachers/${name}.png" alt="${name}" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <span class="avatar-initials" style="display:none;">${initialsOf(name)}</span>
      </div>`;
  }
  function teacherCardHTML(t) {
    const tag = t.link ? 'a' : 'div';
    const hrefAttr = t.link ? ` href="${t.link}"` : '';
    return `
      <${tag} class="teacher-card"${hrefAttr}>
        ${avatarHTML(t.name)}
        <h4>${t.name} ${titleFor(t.name)}</h4>
        <p>${t.credential}</p>
        <div class="teacher-contents">
          ${t.contents.map(c => `<div class="tc-row"><b>${c.subject}</b></div>`).join('')}
        </div>
      </${tag}>`;
  }
  function simpleTeacherCardHTML(t, href) {
    const tag = href ? 'a' : 'div';
    const hrefAttr = href ? ` href="${href}"` : '';
    return `
      <${tag} class="teacher-card"${hrefAttr}>
        ${avatarHTML(t.name)}
        <h4>${t.name} ${titleFor(t.name)}</h4>
        <p>${t.credential}</p>
      </${tag}>`;
  }
  document.getElementById('ib-teachers-grid').innerHTML = FOCUS_DATA.teachersIB.map(teacherCardHTML).join('');
  document.getElementById('myp-teachers-grid').innerHTML = FOCUS_DATA.teachersMYP.map(teacherCardHTML).join('');
  document.getElementById('ap-teachers-grid').innerHTML = FOCUS_DATA.teachersAP.map(t => simpleTeacherCardHTML(t, '/pass-ap/')).join('');
  document.getElementById('tutor-staff-grid').innerHTML = FOCUS_DATA.tutoringStaff.map(t => simpleTeacherCardHTML(t, '/tutoring/')).join('');

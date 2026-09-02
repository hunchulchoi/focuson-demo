document.getElementById('op-quad-grid').innerHTML = ONE_POINT_PROGRAMS.map(p => `
    <a class="op-quad" href="${p.href}">
      <div class="lab">${p.duration} 과정</div>
      <h2>${p.name}</h2>
      <div class="meta">
        <span>${p.target}</span>
        <span>${p.subjects.map(k => ibSubject(k).name).join(', ')}</span>
      </div>
      <p class="desc">${p.navDesc}</p>
    </a>
  `).join('');

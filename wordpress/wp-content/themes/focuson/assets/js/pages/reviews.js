fetch('https://focuson-toss-concept.vercel.app/data/testimonials.json', { cache: 'no-store' })
    .then(r => r.json())
    .then(items => {
      const consented = items.filter(t => t.consent);
      document.getElementById('reviews-grid').innerHTML = consented.map(t => `
        <div class="review-card">
          <p class="who" style="color:var(--badge-text);font-weight:600;margin:0 0 12px;">${t.year ? `${t.year}년 Final<br>${t.subject} 수강, 총점 ${t.score}점` : '<span class="tbd">{{TBD:후기 정보}}</span>'}</p>
          <p class="quote">${t.quote ? t.quote : '<span class="tbd">{{TBD:후기 인용문}}</span>'}</p>
          <p class="who">수강 기간, ${t.duration ? t.duration : '<span class="tbd">{{TBD:수강기간}}</span>'}</p>
        </div>
      `).join('');
    })
    .catch(() => {
      document.getElementById('reviews-grid').innerHTML =
        '<p class="body-small" style="grid-column:1/-1;color:var(--color-text-muted);">후기 데이터를 불러오지 못했습니다 (https://focuson-toss-concept.vercel.app/data/testimonials.json). 로컬 file:// 미리보기는 fetch가 제한되어 있으며, 배포 환경(Vercel)에서는 정상 표시됩니다.</p>';
    });

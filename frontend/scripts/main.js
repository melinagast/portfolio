// Navigation: aktuelle Seite unterstreichen (Projekt-Einzelseiten zählen zu «Projekte»)
document.querySelectorAll('[data-layout="header"] .nav a').forEach((a) => {
  const path = a.pathname.replace(/\/$/, '')
  const here = location.pathname.replace(/\/$/, '')
  const isProjectPage = document.querySelector('[data-page="project"]') && /\/projekte$/.test(path)
  if ((path && path === here && path !== '') || isProjectPage) a.setAttribute('aria-current', 'page')
})

// Projekt-Filter
document.querySelectorAll('[data-filter]').forEach((bar) => {
  const cards = document.querySelectorAll('[data-module="projekte_archiv"] .project-card')
  bar.addEventListener('click', (e) => {
    const b = e.target.closest('.pill'); if (!b) return
    bar.querySelectorAll('.pill').forEach((x) => { x.classList.toggle('active', x === b); x.setAttribute('aria-pressed', x === b) })
    const t = b.dataset.term
    cards.forEach((c) => { c.hidden = !(t === 'all' || c.dataset.terms.split(' ').includes(t)) })
  })
})

// Ergebnis/Prozess-Umschalter
document.querySelectorAll('[data-tabs]').forEach((box) => {
  box.addEventListener('click', (e) => {
    const b = e.target.closest('[data-tab]'); if (!b) return
    box.querySelectorAll('[data-tab]').forEach((x) => { x.classList.toggle('active', x === b); x.setAttribute('aria-pressed', x === b) })
    box.querySelectorAll('[data-panel]').forEach((p) => { p.hidden = p.dataset.panel !== b.dataset.tab })
  })
})

// Arbeitsfelder: Band stoppt, Tippen öffnet Detail
const sec = document.querySelector('[data-module="arbeitsfelder_auswahl"]')
if (sec) {
  const band = sec.querySelector('[data-marquee]')
  const close = () => {
    sec.querySelectorAll('.detail').forEach((d) => (d.hidden = true))
    sec.querySelectorAll('.tile').forEach((t) => t.classList.remove('on'))
    band.classList.remove('paused')
  }
  sec.addEventListener('click', (e) => {
    if (e.target.closest('[data-close]')) return close()
    const t = e.target.closest('[data-field]'); if (!t) return
    const was = t.classList.contains('on')
    close()
    if (was) return
    const d = sec.querySelector('#field-' + t.dataset.field)
    d.hidden = false; band.classList.add('paused')
    sec.querySelectorAll('[data-field="' + t.dataset.field + '"]').forEach((x) => x.classList.add('on'))
    d.scrollIntoView({ behavior: 'smooth', block: 'nearest' })
  })
}

// Kontaktformular: sendet die Nachricht per E-Mail über den Server (ohne JavaScript läuft es über eine Weiterleitung)
document.querySelectorAll('form[data-contact]').forEach((f) => {
  const status = f.querySelector('.form-status')
  const button = f.querySelector('.submit')
  const show = (text, isError) => {
    status.textContent = text
    status.classList.toggle('is-error', isError)
  }
  f.addEventListener('submit', async (e) => {
    e.preventDefault()
    if (!f.checkValidity()) return f.reportValidity()
    const data = new FormData(f)
    data.append('ajax', '1')
    button.disabled = true
    show('Wird gesendet …', false)
    try {
      const res = await fetch(f.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } })
      const json = await res.json()
      const text = (json && json.data && json.data.message) || 'Das hat leider nicht geklappt. Bitte versuch es später nochmals.'
      show(text, !(json && json.success))
      if (json && json.success) f.reset()
    } catch (err) {
      show('Das hat leider nicht geklappt. Bitte versuch es später nochmals oder melde dich über LinkedIn oder Instagram.', true)
    } finally {
      button.disabled = false
    }
  })
})

// Mobiles Menü (Burger)
;(() => {
  const header = document.querySelector('[data-layout="header"]')
  const btn = header && header.querySelector('.nav-toggle')
  if (!btn) return
  const set = (open) => {
    header.classList.toggle('open', open)
    btn.setAttribute('aria-expanded', open)
    btn.setAttribute('aria-label', open ? 'Menü schliessen' : 'Menü öffnen')
  }
  btn.addEventListener('click', () => set(!header.classList.contains('open')))
  header.querySelectorAll('.nav a').forEach((a) => a.addEventListener('click', () => set(false)))
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false) })
  document.addEventListener('click', (e) => { if (!header.contains(e.target)) set(false) })
})()

// Intro nur einmal pro Besuch zeigen
try { if (document.querySelector('.site-intro')) sessionStorage.setItem('intro', '1') } catch (e) {}

// Hintergrund reagiert auf die Maus: Farbflecken folgen, der Farbton verschiebt sich leicht
;(() => {
  const bg = document.querySelector('.bg')
  if (!bg || !matchMedia('(pointer: fine)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) return
  let frame = 0, x = 0, y = 0
  window.addEventListener('mousemove', (e) => {
    x = e.clientX; y = e.clientY
    if (frame) return
    frame = requestAnimationFrame(() => {
      frame = 0
      bg.style.setProperty('--mx', x + 'px')
      bg.style.setProperty('--my', y + 'px')
      bg.style.setProperty('--hue', Math.round((x / window.innerWidth - 0.5) * 70) + 'deg')
    })
  }, { passive: true })
})()

// Pop-up bei den Arbeitsfeldern («Über mich»)
;(() => {
  let opener = null
  const close = () => {
    document.querySelectorAll('.pop:not([hidden])').forEach((p) => (p.hidden = true))
    document.body.style.overflow = ''
    if (opener) opener.focus()
    opener = null
  }
  document.addEventListener('click', (e) => {
    const open = e.target.closest('[data-pop]')
    if (open) {
      const pop = document.getElementById('pop-' + open.dataset.pop)
      if (!pop) return
      opener = open
      pop.hidden = false
      document.body.style.overflow = 'hidden'
      pop.querySelector('[data-pop-close]').focus()
      return
    }
    if (e.target.closest('[data-pop-close]') || e.target.classList.contains('pop')) close()
  })
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close() })
})()

// Bildgalerie auf Projektseiten
document.querySelectorAll('[data-slider]').forEach(function (box) {
  var track = box.querySelector('.slides');
  var n = track.children.length;
  var prev = box.querySelector('.prev'), next = box.querySelector('.next');
  var dots = box.querySelectorAll('.s-dots i');
  function idx() { return Math.round(track.scrollLeft / track.clientWidth); }
  function go(d) { var i = (idx() + d + n) % n; track.scrollTo({ left: i * track.clientWidth }); }
  function update() {
    var k = idx();
    dots.forEach(function (d, j) { d.classList.toggle('on', j === k); });
  }
  if (prev) prev.addEventListener('click', function () { go(-1); });
  if (next) next.addEventListener('click', function () { go(1); });
  track.addEventListener('scroll', update);
  update();
  // Videos: Klick startet/stoppt, beim Weiterblättern wird pausiert
  track.querySelectorAll('.vslide').forEach(function (s) {
    var v = s.querySelector('video');
    v.addEventListener('click', function () { v.paused ? v.play() : v.pause(); });
    v.addEventListener('play', function () { s.classList.add('playing'); });
    v.addEventListener('pause', function () { s.classList.remove('playing'); });
  });
  track.addEventListener('scroll', function () {
    var k = idx();
    Array.prototype.forEach.call(track.children, function (c, j) {
      var v = c.querySelector && c.querySelector('video');
      if (v && j !== k && !v.paused) v.pause();
    });
  });
});

// YouTube erst nach Klick laden (datensparsam, youtube-nocookie)
document.querySelectorAll('.video-embed[data-yt]').forEach(function (fig) {
  var btn = fig.querySelector('button');
  if (!btn) return;
  btn.addEventListener('click', function () {
    var f = document.createElement('iframe');
    f.src = 'https://www.youtube-nocookie.com/embed/' + fig.getAttribute('data-yt') + '?autoplay=1&rel=0';
    f.title = fig.querySelector('figcaption') ? fig.querySelector('figcaption').textContent : 'Film';
    f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    f.allowFullscreen = true;
    btn.replaceWith(f);
    f.focus();
  });
});

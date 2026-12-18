/* Optique de la Place · module de rendez-vous : service, opticien, grille de créneaux, coordonnées. */
(function () {
	'use strict';
	var root = document.querySelector('.odlp-rdv');
	if (!root) { return; }

	var api = root.dataset.api.replace(/\/$/, '');
	var tel = root.dataset.tel || '';
	var loadedAt = Date.now();
	var state = { cfg: null, service: null, opticien: 0, week: null, days: [], day: 0, sel: null, busy: false };

	/* Utilitaires ------------------------------------------------------- */
	function h(tag, attrs) {
		var el = document.createElement(tag);
		Object.keys(attrs || {}).forEach(function (k) {
			var v = attrs[k];
			if (v === false || v === null || v === undefined) { return; }
			if (k === 'class') { el.className = v; }
			else if (k === 'text') { el.textContent = v; }
			else if (k.slice(0, 2) === 'on') { el.addEventListener(k.slice(2), v); }
			else { el.setAttribute(k, v === true ? '' : v); }
		});
		for (var i = 2; i < arguments.length; i++) {
			var c = arguments[i];
			if (c === null || c === undefined || c === false) { continue; }
			el.appendChild(typeof c === 'string' ? document.createTextNode(c) : c);
		}
		return el;
	}
	function get(path) {
		return fetch(api + path, { headers: { Accept: 'application/json' } }).then(function (r) { return r.json(); });
	}
	function post(path, body) {
		return fetch(api + path, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify(body) })
			.then(function (r) { return r.json().then(function (j) { j.status = r.status; return j; }); });
	}
	function utc(s) { var p = s.split('-'); return new Date(Date.UTC(+p[0], +p[1] - 1, +p[2])); }
	function ymd(d) { return d.toISOString().slice(0, 10); }
	function addDays(d, n) { return new Date(d.getTime() + n * 86400000); }
	function monday(d) { var w = (d.getUTCDay() + 6) % 7; return addDays(d, -w); }
	function fmt(d, o) { o.timeZone = 'UTC'; return new Intl.DateTimeFormat('fr-FR', o).format(d); }
	function hour(t) { return t.replace(/^0/, '').replace(':', 'h'); }
	function dur(m) { return m >= 60 ? Math.floor(m / 60) + ' h' + (m % 60 ? ' ' + (m % 60) : '') : m + ' min'; }
	function cap(s) { return s.charAt(0).toUpperCase() + s.slice(1); }

	var STEPS = ['Motif', 'Créneau', 'Coordonnées', 'Confirmation'];
	var stepsEl = h('ol', { class: 'rdv-steps', 'aria-label': 'Étapes' });
	var body = h('div', { class: 'rdv-body', 'aria-live': 'polite' });
	root.appendChild(stepsEl);
	root.appendChild(body);

	function steps(n) {
		stepsEl.textContent = '';
		STEPS.forEach(function (s, i) {
			stepsEl.appendChild(h('li', { class: i < n ? 'is-done' : i === n ? 'is-current' : '', 'aria-current': i === n ? 'step' : false },
				h('span', { class: 'rdv-steps__n', text: String(i + 1) }), ' ', h('span', { text: s })));
		});
	}
	function show(node, n, focusTitle) {
		body.textContent = '';
		body.appendChild(node);
		steps(n);
		var t = node.querySelector('[data-focus]');
		if (focusTitle && t) { t.setAttribute('tabindex', '-1'); t.focus({ preventScroll: false }); }
	}
	function fail(msg) {
		return h('p', { class: 'rdv-error', role: 'alert', text: msg });
	}
	function callBlock() {
		return h('p', { class: 'rdv-call' }, 'Une question, un cas particulier ? Appelez-nous au ', h('a', { href: 'tel:' + tel.replace(/[^+\d]/g, ''), text: tel }), '.');
	}

	/* Étapes 1 et 2 : grille de créneaux (à gauche) et motif + opticien (à droite) */
	function viewService() {
		chooseService(state.cfg.services[0]);
	}
	function chooseService(s) {
		state.service = s;
		state.opticien = 0;
		state.week = monday(utc(state.cfg.now));
		state.sel = null;
		state.error = false;
		loadWeek(true, false);
	}
	function loadWeek(auto, focus) {
		state.busy = true;
		state.loading = true;
		viewGrid(false, false);
		get('/slots?service=' + state.service.id + '&opticien=' + state.opticien + '&from=' + ymd(state.week) + '&days=7').then(function (r) {
			state.busy = false;
			state.days = (r.days || []).filter(function (d) { return state.cfg.jours.indexOf(utc(d.date).getUTCDay()) !== -1; });
			var any = state.days.some(function (d) { return d.slots.length; });
			var limit = addDays(utc(state.cfg.now), 120);
			if (!any && auto && state.week < limit) {
				state.week = addDays(state.week, 7);
				return loadWeek(true, focus);
			}
			state.loading = false;
			var first = state.days.findIndex(function (d) { return d.slots.length; });
			state.day = first < 0 ? 0 : first;
			viewGrid(focus, auto && any);
		}).catch(function () {
			state.busy = false;
			state.loading = false;
			state.error = true;
			viewGrid(false, false);
		});
	}
	function viewGrid(focus, jumped) {
		var svc = state.service;

		/* Colonne de droite : motif, opticien, téléphone. */
		var list = h('ul', { class: 'rdv-motifs' });
		state.cfg.services.forEach(function (s) {
			var on = s.id === svc.id;
			list.appendChild(h('li', null, h('button', { type: 'button', class: 'rdv-motif' + (on ? ' is-on' : ''), 'aria-pressed': on ? 'true' : 'false',
				onclick: function () { if (!on) { state.refocus = '.rdv-motif.is-on'; chooseService(s); } } },
				h('span', { class: 'rdv-motif__name', text: s.nom }), h('span', { class: 'rdv-motif__meta', text: dur(s.duree) }))));
		});
		var chips = h('div', { class: 'rdv-chips', role: 'group', 'aria-label': 'Opticien' });
		var who = state.cfg.opticiens.filter(function (o) { return o.services.indexOf(svc.id) !== -1; });
		function chip(id, label) {
			return h('button', { type: 'button', class: 'rdv-chip' + (state.opticien === id ? ' is-on' : ''), 'aria-pressed': state.opticien === id ? 'true' : 'false',
				onclick: function () { state.opticien = id; state.refocus = '.rdv-chip.is-on'; loadWeek(false, false); } }, label);
		}
		chips.appendChild(chip(0, 'Peu importe'));
		who.forEach(function (o) { chips.appendChild(chip(o.id, o.nom)); });
		var aside = h('aside', { class: 'rdv-aside' },
			h('h2', { class: 'rdv-title', 'data-focus': '', text: 'Pour quoi venez-vous ?' }),
			root.dataset.marque ? h('p', { class: 'rdv-hint', text: 'Essayage : ' + root.dataset.marque + '. Nous préparons la collection pour votre venue.' }) : null,
			list,
			svc.note ? h('p', { class: 'rdv-hint', text: svc.note }) : null,
			h('p', { class: 'rdv-label', text: 'Avec qui ?' }), chips, callBlock());

		/* Colonne de gauche : semaine et grille blanche. */
		var main;
		if (state.loading) {
			main = h('p', { class: 'rdv-loading', text: 'Recherche des créneaux…' });
		} else if (state.error) {
			main = fail('Impossible de charger les créneaux. Réessayez ou appelez-nous.');
		} else {
			var today = monday(utc(state.cfg.now));
			var nav = h('div', { class: 'rdv-nav' },
				h('button', { type: 'button', class: 'rdv-navbtn', 'aria-label': 'Semaine précédente', disabled: state.week <= today, onclick: function () { state.week = addDays(state.week, -7); loadWeek(false, false); } }, '‹'),
				h('strong', { class: 'rdv-navtitle', text: 'Semaine du ' + fmt(state.week, { day: 'numeric', month: 'long' }) }),
				h('button', { type: 'button', class: 'rdv-navbtn', 'aria-label': 'Semaine suivante', onclick: function () { state.week = addDays(state.week, 7); loadWeek(false, false); } }, '›'));

			var times = {};
			state.days.forEach(function (d) { d.slots.forEach(function (s) { times[s.t] = true; }); });
			var rows = Object.keys(times).sort();

			var grid = h('div', { class: 'rdv-grid', 'data-active': state.day, style: '--cols:' + state.days.length });
			var pills = h('div', { class: 'rdv-pills', role: 'tablist' });
			state.days.forEach(function (d, i) {
				pills.appendChild(h('button', { type: 'button', role: 'tab', class: 'rdv-pill' + (i === state.day ? ' is-on' : ''), 'aria-selected': i === state.day ? 'true' : 'false', disabled: !d.slots.length,
					onclick: function () { state.day = i; grid.setAttribute('data-active', i); Array.prototype.forEach.call(pills.children, function (p, j) { p.classList.toggle('is-on', j === i); p.setAttribute('aria-selected', j === i ? 'true' : 'false'); }); } },
					h('span', { text: cap(fmt(utc(d.date), { weekday: 'short' })).replace('.', '') }), h('strong', { text: fmt(utc(d.date), { day: 'numeric' }) })));
			});

			grid.appendChild(h('span', { class: 'rdv-corner', 'aria-hidden': 'true' }));
			state.days.forEach(function (d, i) {
				grid.appendChild(h('span', { class: 'rdv-colhead', 'data-day': i },
					h('span', { text: cap(fmt(utc(d.date), { weekday: 'long' })) }), h('strong', { text: fmt(utc(d.date), { day: 'numeric', month: 'short' }) })));
			});
			rows.forEach(function (t) {
				grid.appendChild(h('span', { class: 'rdv-time', 'aria-hidden': 'true', text: hour(t) }));
				state.days.forEach(function (d, i) {
					var slot = d.slots.find(function (s) { return s.t === t; });
					if (!slot) { grid.appendChild(h('span', { class: 'rdv-cell rdv-cell--empty', 'data-day': i, 'aria-hidden': 'true' })); return; }
					var label = cap(fmt(utc(d.date), { weekday: 'long', day: 'numeric', month: 'long' })) + ' à ' + hour(t);
					grid.appendChild(h('button', { type: 'button', class: 'rdv-cell rdv-slot', 'data-day': i, 'aria-label': label, text: hour(t),
						onclick: function () { state.sel = { date: d.date, time: t, label: label, ids: slot.o }; viewForm(); } }));
				});
			});

			main = h('div', null,
				h('p', { class: 'rdv-recap' }, h('strong', { text: svc.nom }), ' · ' + dur(svc.duree)),
				nav,
				jumped ? h('p', { class: 'rdv-hint', text: 'Premiers créneaux disponibles.' }) : null,
				rows.length ? h('div', null, pills, grid) : h('p', { class: 'rdv-empty', text: 'Aucun créneau cette semaine.' }));
		}

		show(h('div', { class: 'rdv-split' }, h('section', { class: 'rdv-calendar', 'aria-label': 'Créneaux disponibles' }, main), aside), 1, focus);
		if (!state.loading && state.refocus) {
			var el = root.querySelector(state.refocus);
			if (el) { el.focus({ preventScroll: true }); }
			state.refocus = null;
		}
	}

	/* Étape 3 : coordonnées -------------------------------------------- */
	function field(id, label, type, extra) {
		extra = extra || {};
		return h('p', { class: 'rdv-field' }, h('label', { for: 'rdv-' + id, text: label }),
			h('input', Object.assign({ id: 'rdv-' + id, name: id, type: type, required: extra.required !== false, autocomplete: extra.ac || 'off', 'aria-describedby': 'rdv-err-' + id }, extra.attrs || {})),
			h('span', { class: 'rdv-field__err', id: 'rdv-err-' + id }));
	}
	function viewForm() {
		var svc = state.service, sel = state.sel;
		var form = h('form', { class: 'rdv-form', novalidate: true });
		form.appendChild(field('prenom', 'Prénom', 'text', { ac: 'given-name', attrs: { maxlength: 60 } }));
		form.appendChild(field('telephone', 'Téléphone', 'tel', { ac: 'tel', attrs: { inputmode: 'tel', maxlength: 20 } }));
		form.appendChild(field('email', 'Adresse e-mail', 'email', { ac: 'email', attrs: { inputmode: 'email' } }));
		if ([2, 3].indexOf(svc.id) !== -1 || root.dataset.marque) {
			form.appendChild(field('marque', 'Une marque à essayer ? (facultatif)', 'text', { required: false, attrs: { maxlength: 80, value: root.dataset.marque || '' } }));
		}
		form.appendChild(h('p', { class: 'rdv-hint', text: 'Ne nous indiquez aucune information médicale : prénom, téléphone et e-mail suffisent.' }));
		form.appendChild(h('p', { class: 'rdv-check' },
			h('input', { type: 'checkbox', id: 'rdv-consent', name: 'consent', 'aria-describedby': 'rdv-err-consent' }),
			h('label', { for: 'rdv-consent' }, 'J’accepte que ces informations servent à gérer mon rendez-vous (voir la ', h('a', { href: root.dataset.privacy, target: '_blank', rel: 'noopener', text: 'politique de confidentialité' }), ').'),
			h('span', { class: 'rdv-field__err', id: 'rdv-err-consent' })));
		form.appendChild(h('p', { class: 'rdv-hp', 'aria-hidden': 'true' }, h('label', { for: 'rdv-site', text: 'Site' }), h('input', { id: 'rdv-site', name: 'site', type: 'text', tabindex: '-1', autocomplete: 'off' })));
		var msg = h('div', { class: 'rdv-msg' });
		var submit = h('button', { type: 'submit', class: 'rdv-submit', text: 'Confirmer le rendez-vous' });
		form.appendChild(msg);
		form.appendChild(h('p', { class: 'rdv-actions' }, submit, h('button', { type: 'button', class: 'rdv-link', onclick: function () { viewGrid(true, false); } }, 'Changer de créneau')));

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (state.busy) { return; }
			var data = new FormData(form);
			var payload = {
				service: svc.id, opticien: state.opticien, date: sel.date, time: sel.time,
				prenom: data.get('prenom'), telephone: data.get('telephone'), email: data.get('email'),
				marque: data.get('marque') || '', consent: !!data.get('consent'), site: data.get('site'), ts: loadedAt
			};
			Array.prototype.forEach.call(form.querySelectorAll('.rdv-field__err'), function (n) { n.textContent = ''; });
			msg.textContent = '';
			state.busy = true; submit.disabled = true; submit.textContent = 'Envoi…';
			post('/book', payload).then(function (r) {
				state.busy = false;
				if (r.ok) { return viewDone(r); }
				submit.disabled = false; submit.textContent = 'Confirmer le rendez-vous';
				if (r.errors) {
					Object.keys(r.errors).forEach(function (k) { var n = document.getElementById('rdv-err-' + k); if (n) { n.textContent = r.errors[k]; } });
					var first = form.querySelector('.rdv-field__err:not(:empty)');
					if (first && first.previousElementSibling && first.previousElementSibling.focus) { first.previousElementSibling.focus(); }
				}
				msg.appendChild(fail(r.message || 'Une erreur est survenue.'));
				if (r.conflict) { setTimeout(function () { loadWeek(false, true); }, 1800); }
			}).catch(function () {
				state.busy = false; submit.disabled = false; submit.textContent = 'Confirmer le rendez-vous';
				msg.appendChild(fail('Connexion impossible. Réessayez ou appelez-nous.'));
			});
		});

		show(h('section', { class: 'rdv-panel' },
			h('h2', { class: 'rdv-title', 'data-focus': '', text: 'Vos coordonnées' }),
			h('div', { class: 'rdv-recap rdv-recap--box' }, h('span', null, h('strong', { text: sel.label }), h('br'), svc.nom + ' · ' + dur(svc.duree)),
				h('button', { type: 'button', class: 'rdv-link', onclick: function () { viewGrid(true, false); } }, 'Modifier')),
			form), 2, true);
	}

	/* Étape 4 : confirmation ------------------------------------------- */
	function viewDone(r) {
		show(h('section', { class: 'rdv-panel rdv-done' },
			h('h2', { class: 'rdv-title', 'data-focus': '', text: 'C’est confirmé' }),
			h('p', { class: 'rdv-lead', text: cap(r.quand) }),
			h('p', null, r.service + (r.opticien ? ' · avec ' + r.opticien : '')),
			h('p', { text: 'Un e-mail de confirmation vient de partir à ' + r.email + ' (pensez aux courriers indésirables). Vous recevrez un rappel la veille.' }),
			h('p', { text: 'Optique de la Place · 27 route de Castres, Quint-Fonsegrives' }),
			h('p', null, h('button', { type: 'button', class: 'rdv-link', onclick: function () { state.sel = null; viewService(); } }, 'Prendre un autre rendez-vous'))), 3, true);
	}

	/* Annulation par lien ---------------------------------------------- */
	function viewCancel(token) {
		get('/rdv?token=' + encodeURIComponent(token)).then(function (r) {
			if (!r.ok) { return show(h('section', { class: 'rdv-panel' }, h('h2', { class: 'rdv-title', 'data-focus': '', text: 'Rendez-vous introuvable' }), h('p', { text: 'Ce lien n’est plus valide.' }), callBlock()), 3, true); }
			var msg = h('div', { class: 'rdv-msg' });
			var btn = h('button', { type: 'button', class: 'rdv-submit', text: 'Annuler ce rendez-vous', onclick: function () {
				btn.disabled = true;
				post('/cancel', { token: token }).then(function (x) {
					if (x.ok) { show(h('section', { class: 'rdv-panel' }, h('h2', { class: 'rdv-title', 'data-focus': '', text: 'Rendez-vous annulé' }), h('p', { text: 'Le créneau est libéré. À bientôt.' })), 3, true); }
					else { btn.disabled = false; msg.textContent = ''; msg.appendChild(fail(x.message || 'Annulation impossible.')); }
				});
			} });
			var already = r.statut !== 'confirme';
			show(h('section', { class: 'rdv-panel' },
				h('h2', { class: 'rdv-title', 'data-focus': '', text: already ? 'Rendez-vous déjà annulé' : 'Votre rendez-vous' }),
				h('p', { class: 'rdv-lead', text: cap(r.quand) }), h('p', { text: r.service + ' · avec ' + r.opticien }),
				already ? null : (r.annulable ? h('p', null, btn) : h('p', { class: 'rdv-hint', text: 'Il est trop tard pour annuler en ligne.' })), msg, callBlock()), 3, true);
		});
	}

	/* Démarrage -------------------------------------------------------- */
	get('/config').then(function (cfg) {
		state.cfg = cfg;
		if (root.dataset.annuler) { return viewCancel(root.dataset.annuler); }
		var want = (root.dataset.service || '').toLowerCase();
		var found = want && cfg.services.find(function (s) { return s.slug === want || s.alias === want || String(s.id) === want; });
		if (found) { chooseService(found); } else { viewService(); }
	}).catch(function () {
		show(h('section', { class: 'rdv-panel' }, fail('Le module de réservation n’est pas disponible pour le moment.'), callBlock()), 0, false);
	});
})();

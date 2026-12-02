// Admin — minimal JS
(function () {
  'use strict';

  // Cascading category selection: Category -> Subcategory -> Tab
  const cascade = document.getElementById('cat-cascade');
  if (cascade) {
    const cats = JSON.parse(cascade.dataset.cats || '[]');
    const byParent = {};
    cats.forEach((c) => { (byParent[c.parent_id || 0] = byParent[c.parent_id || 0] || []).push(c); });
    const l1 = document.getElementById('cat_l1');
    const l2 = document.getElementById('cat_l2');
    const l3 = document.getElementById('cat_l3');
    const w2 = document.getElementById('cat_l2_wrap');
    const w3 = document.getElementById('cat_l3_wrap');

    const fill = (sel, items, placeholder) => {
      sel.innerHTML = '';
      const o = document.createElement('option');
      o.value = ''; o.textContent = placeholder;
      sel.appendChild(o);
      items.forEach((c) => {
        const op = document.createElement('option');
        op.value = c.id; op.textContent = c.name;
        sel.appendChild(op);
      });
    };
    const refreshL2 = () => {
      const kids = byParent[l1.value] || [];
      if (l1.value && kids.length) { fill(l2, kids, '— escolher subcategoria —'); w2.style.display = ''; }
      else { l2.value = ''; w2.style.display = 'none'; }
    };
    const refreshL3 = () => {
      const kids = byParent[l2.value] || [];
      if (l2.value && kids.length) { fill(l3, kids, '— escolher separador —'); w3.style.display = ''; }
      else { l3.value = ''; w3.style.display = 'none'; }
    };
    l1.addEventListener('change', () => { refreshL2(); refreshL3(); });
    l2.addEventListener('change', () => { refreshL3(); });

    // Initialisation (editing): restore the stored path
    refreshL2();
    if (cascade.dataset.l2) { l2.value = cascade.dataset.l2; }
    refreshL3();
    if (cascade.dataset.l3) { l3.value = cascade.dataset.l3; }
  }

  // Auto-slug from the title
  document.querySelectorAll('[data-slug-from]').forEach((slugInput) => {
    const sourceId = slugInput.getAttribute('data-slug-from');
    const source = document.getElementById(sourceId);
    if (!source) return;
    const slugify = (s) => s
      .toString().toLowerCase()
      .normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '');
    let dirty = slugInput.value !== '';
    slugInput.addEventListener('input', () => { dirty = slugInput.value !== ''; });
    source.addEventListener('input', () => {
      if (!dirty) slugInput.value = slugify(source.value);
    });
  });

  // Confirmation through a MODAL (replaces the native confirm()). Deletions happen
  // without leaving the page (AJAX) — the row disappears from the table and the
  // search and filter stay as they were.
  const modal = document.getElementById('admin-modal');
  if (modal) {
    const msgEl = modal.querySelector('.admin-modal__msg');
    const okBtn = modal.querySelector('[data-modal-ok]');
    const cancelBtn = modal.querySelector('[data-modal-cancel]');
    let pendingForm = null;

    const close = () => { modal.hidden = true; pendingForm = null; document.body.classList.remove('modal-open'); };
    const open = (form) => {
      pendingForm = form;
      msgEl.textContent = form.getAttribute('data-confirm') || 'Confirma esta operação?';
      const isDelete = !!form.querySelector('input[name="_method"][value="DELETE"]');
      okBtn.textContent = isDelete ? 'Apagar' : 'Confirmar';
      okBtn.classList.toggle('btn-admin--danger', isDelete);
      okBtn.classList.toggle('btn-admin--primary', !isDelete);
      modal.hidden = false;
      document.body.classList.add('modal-open');
      okBtn.focus();
    };

    const toast = (text) => {
      const t = document.createElement('div');
      t.className = 'admin-toast';
      t.textContent = text;
      document.body.appendChild(t);
      requestAnimationFrame(() => t.classList.add('show'));
      setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 2600);
    };

    document.querySelectorAll('form[data-confirm]').forEach((f) => {
      f.addEventListener('submit', (e) => { e.preventDefault(); open(f); });
    });

    cancelBtn.addEventListener('click', close);
    modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) close(); });

    okBtn.addEventListener('click', () => {
      const form = pendingForm;
      if (!form) return;
      const isDelete = !!form.querySelector('input[name="_method"][value="DELETE"]');
      const row = form.closest('tr');
      if (isDelete && row) {
        // AJAX: delete and remove the row without reloading the page
        okBtn.disabled = true;
        fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
          .then((r) => {
            okBtn.disabled = false;
            if (!r.ok && r.status >= 400) throw new Error('erro');
            row.remove();
            const count = document.getElementById('doc-count');
            if (count) count.textContent = document.querySelectorAll('#docs-table tbody tr').length;
            close();
            toast('Apagado.');
          })
          .catch(() => { okBtn.disabled = false; close(); toast('Não foi possível apagar.'); });
      } else {
        close();
        form.submit();
      }
    });
  }
})();

// Documents — search + filter by category (instant, in the browser)
(function () {
  'use strict';
  var search = document.getElementById('doc-search');
  var catSel = document.getElementById('doc-cat');
  var table  = document.getElementById('docs-table');
  if ((!search && !catSel) || !table) return;
  var rows  = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
  var count = document.getElementById('doc-count');
  var empty = document.getElementById('doc-empty');

  function apply() {
    var q = (search && search.value || '').toLowerCase().trim();
    var cat = (catSel && catSel.value || '').trim();
    var shown = 0;
    rows.forEach(function (r) {
      var okText = !q || (r.getAttribute('data-text') || '').indexOf(q) !== -1;
      var okCat  = !cat || (' ' + (r.getAttribute('data-cats') || '') + ' ').indexOf(' ' + cat + ' ') !== -1;
      var vis = okText && okCat;
      r.style.display = vis ? '' : 'none';
      if (vis) shown++;
    });
    if (count) count.textContent = shown;
    if (empty) empty.hidden = shown !== 0;
  }
  if (search) search.addEventListener('input', apply);
  if (catSel) catSel.addEventListener('change', apply);
})();

// Tables sortable in the browser — clicking a header sorts the table itself.
// Switch it on with <table class="admin-table" data-sortable> and
// <th data-sort="text|num">. For non-textual values (dates), put a
// data-sort-value on the <td>.
(function () {
  'use strict';
  document.querySelectorAll('table.admin-table[data-sortable]').forEach(function (table) {
    var tbody = table.querySelector('tbody');
    if (!tbody) return;
    var headers = Array.prototype.slice.call(table.querySelectorAll('thead th'));
    var current = { idx: -1, dir: 1 };

    function value(row, idx, type) {
      var cell = row.children[idx];
      if (!cell) return type === 'num' ? 0 : '';
      var raw = (cell.dataset && cell.dataset.sortValue != null && cell.dataset.sortValue !== '')
        ? cell.dataset.sortValue
        : (cell.textContent || '').trim();
      if (type === 'num') return parseFloat(String(raw).replace(/[^0-9.\-]/g, '')) || 0;
      return raw.toLowerCase();
    }

    function sortBy(idx, type, dir) {
      var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
      rows.sort(function (a, b) {
        var va = value(a, idx, type), vb = value(b, idx, type);
        if (va < vb) return -dir;
        if (va > vb) return dir;
        return 0;
      });
      rows.forEach(function (r) { tbody.appendChild(r); });
    }

    headers.forEach(function (th, idx) {
      var type = th.getAttribute('data-sort');
      if (!type) return; // a column that cannot be sorted (e.g. actions)
      th.classList.add('th-sortable');
      th.setAttribute('role', 'button');
      th.tabIndex = 0;
      function activate() {
        var dir = (current.idx === idx) ? -current.dir : 1;
        current = { idx: idx, dir: dir };
        headers.forEach(function (h) { h.classList.remove('sorted-asc', 'sorted-desc'); h.removeAttribute('aria-sort'); });
        th.classList.add(dir === 1 ? 'sorted-asc' : 'sorted-desc');
        th.setAttribute('aria-sort', dir === 1 ? 'ascending' : 'descending');
        sortBy(idx, type, dir);
      }
      th.addEventListener('click', activate);
      th.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); activate(); }
      });
    });
  });
})();

// Users — search + filters (role / status), instant in the browser
(function () {
  'use strict';
  var search = document.getElementById('user-search');
  var roleSel = document.getElementById('user-role');
  var statSel = document.getElementById('user-status');
  var table  = document.getElementById('users-table');
  if (!table || (!search && !roleSel && !statSel)) return;
  var rows  = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
  var count = document.getElementById('user-count');
  var empty = document.getElementById('user-empty');

  function apply() {
    var q    = (search && search.value || '').toLowerCase().trim();
    var role = (roleSel && roleSel.value || '');
    var stat = (statSel && statSel.value || '');
    var shown = 0;
    rows.forEach(function (r) {
      var okText = !q   || (r.getAttribute('data-text') || '').indexOf(q) !== -1;
      var okRole = !role || r.getAttribute('data-role') === role;
      var okStat = stat === '' || r.getAttribute('data-active') === stat;
      var vis = okText && okRole && okStat;
      r.style.display = vis ? '' : 'none';
      if (vis) shown++;
    });
    if (count) count.textContent = shown;
    if (empty) empty.hidden = shown !== 0;
  }
  if (search) search.addEventListener('input', apply);
  if (roleSel) roleSel.addEventListener('change', apply);
  if (statSel) statSel.addEventListener('change', apply);
})();

// Generic search + filters (Pages, News, Announcements, Events…)
// Markup: <div class="admin-toolbar" data-filter-table="ID" data-filter-empty="ID_EMPTY">
//   <input class="admin-search" data-filter-search>
//   <select class="admin-filter" data-filter-key="status">…</select>  (the row needs a data-status)
//   <strong data-filter-count>N</strong>
// Each <tr> carries data-text (searchable) and a data-<key> for every filter.
(function () {
  'use strict';
  document.querySelectorAll('[data-filter-table]').forEach(function (toolbar) {
    var table = document.getElementById(toolbar.getAttribute('data-filter-table'));
    if (!table) return;
    var rows    = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
    var search  = toolbar.querySelector('[data-filter-search]');
    var selects = Array.prototype.slice.call(toolbar.querySelectorAll('[data-filter-key]'));
    var count   = toolbar.querySelector('[data-filter-count]');
    var empty   = document.getElementById(toolbar.getAttribute('data-filter-empty') || '');

    function apply() {
      var q = (search && search.value || '').toLowerCase().trim();
      var shown = 0;
      rows.forEach(function (r) {
        var ok = !q || (r.getAttribute('data-text') || '').indexOf(q) !== -1;
        if (ok) {
          for (var i = 0; i < selects.length; i++) {
            var val = selects[i].value;
            if (val !== '' && r.getAttribute('data-' + selects[i].getAttribute('data-filter-key')) !== val) { ok = false; break; }
          }
        }
        r.style.display = ok ? '' : 'none';
        if (ok) shown++;
      });
      if (count) count.textContent = shown;
      if (empty) empty.hidden = shown !== 0;
    }
    if (search) search.addEventListener('input', apply);
    selects.forEach(function (s) { s.addEventListener('change', apply); });
  });
})();

// Repeatable items inside a block editor.
//
// Adding, removing and reordering happen here, in the page, and are written to
// the database by the block's single save. Before this, each of those actions
// was its own POST and its own page load: adding a card meant a round trip that
// created an empty row, scrolled you back to the top and left you to find it.
//
// The order is kept in one hidden field rather than a number per row, so what
// the editor sees after a drag is exactly what saves — there is no second copy
// of the order to disagree with the first.
(function () {
  'use strict';

  var form = document.querySelector('[data-item-form]');
  if (!form) return;

  var list     = form.querySelector('[data-item-list]');
  var template = form.querySelector('[data-item-template]');
  var orderIn  = form.querySelector('[data-item-order]');
  var addBtn   = form.querySelector('[data-item-add]');
  var emptyMsg = form.querySelector('[data-item-empty]');
  if (!list || !template || !orderIn) return;

  var created = 0;

  // Kept in step with views/admin/sections/edit.php.
  var NEW_KEY = 'NEWITEMKEY';

  /* The tabs inside the list, when the block asked for them. A group is the
     value of one of the item's own fields and nothing else — there is no
     column and no table — so everything below works by reading and writing
     that field. `current` is which tab is open; null when the block declared
     no groupBy, and then every function here behaves exactly as it did. */
  var rail    = form.querySelector('[data-item-groups]');
  var field   = rail ? rail.getAttribute('data-group-field') : '';
  var current = null;

  function grouping() { return !!rail && !!field; }

  function groupOf(card) { return card.getAttribute('data-group') || ''; }

  function cards() {
    return Array.prototype.slice.call(list.querySelectorAll('[data-item]'));
  }

  /* The ones that count as neighbours: not removed, and — with tabs — in the
     tab that is open. Without this the up arrow on the first dish of
     "Sobremesas" swapped it with a starter it cannot even see. */
  function live() {
    return cards().filter(function (card) {
      if (card.hasAttribute('data-removed')) return false;
      return !grouping() || groupOf(card) === current;
    });
  }

  function all() {
    return cards().filter(function (card) { return !card.hasAttribute('data-removed'); });
  }

  // Renumber the visible cards and rewrite the order field. Removed cards keep
  // their place in the list so the server still sees their delete flag.
  function sync() {
    /* Numbered within the tab they are in: "3" under a tab of four dishes
       means the third dish of that page, not the third of the forty. */
    var counters = {};
    cards().forEach(function (card) {
      var hidden = grouping() && groupOf(card) !== current;
      card.hidden = hidden;

      var n = card.querySelector('[data-item-number]');
      if (!n) return;
      // A removed card keeps its place in the list but not its number: two
      // rows both showing "4" is worse than one showing none.
      if (card.hasAttribute('data-removed')) { n.textContent = '—'; return; }
      var bucket = grouping() ? groupOf(card) : '';
      counters[bucket] = (counters[bucket] || 0) + 1;
      n.textContent = String(counters[bucket]);
    });

    /* The order field keeps every card, open tab or not: it is the order of
       the block and not of what happens to be on screen. */
    orderIn.value = cards().map(function (card) { return card.dataset.key; }).join(',');
    if (emptyMsg) emptyMsg.hidden = live().length > 0;
    if (grouping()) drawRail();
  }

  /* Where a new card goes: after the last one of the tab that is open, so a
     tab's items stay together. Appended to the very end instead, a dish added
     to "Entradas" landed after the desserts — right in the list, wrong to
     everyone reading it. */
  function landing() {
    if (!grouping()) return null;
    var mine = cards().filter(function (card) { return groupOf(card) === current; });
    if (!mine.length) return null;
    return mine[mine.length - 1].nextSibling;
  }

  function add() {
    created += 1;
    var key  = 'new-' + created;
    // Replaces the placeholder in every attribute it appears in — name, id,
    // and the label's `for` — so each card's fields are addressable on their
    // own. See the note beside NEW_KEY in views/admin/sections/edit.php.
    var html = template.innerHTML.split(NEW_KEY).join(key);

    var holder = document.createElement('div');
    holder.innerHTML = html;
    var card = holder.querySelector('[data-item]');
    if (!card) return;
    card.dataset.key = key;

    /* The group is already filled in. That is the point of the tabs: the
       editor opened "Sobremesas" and asked for a dish, so the dish belongs to
       "Sobremesas" and nobody has to type the word again or spell it the same
       way they did the last four times. */
    if (grouping()) {
      card.setAttribute('data-group', current);
      var box = card.querySelector('[name$="[' + field + ']"]');
      if (box) box.value = current;
    }

    list.insertBefore(card, landing());
    sync();

    // A cloned textarea is not an editor: TinyMCE only sees what was in the
    // document when it started, so a rich-text field in a new item has to be
    // attached by hand. See public/assets/js/editor.js.
    if (window.cmsEditor) {
      card.querySelectorAll('textarea.rich-editor').forEach(function (area) {
        window.cmsEditor.attach('#' + area.id);
      });
    }

    var first = card.querySelector('input[type="text"], textarea, select');
    if (first) first.focus();
  }

  // Marked, not deleted: an item removed by mistake comes back until the save.
  function remove(card) {
    var flag = card.querySelector('[data-item-delete]');
    if (flag) flag.value = '1';
    card.setAttribute('data-removed', '');
    card.querySelectorAll('input, textarea, select').forEach(function (el) {
      if (el !== flag) el.disabled = true;
    });
    sync();
  }

  function restore(card) {
    var flag = card.querySelector('[data-item-delete]');
    if (flag) flag.value = '';
    card.removeAttribute('data-removed');
    card.querySelectorAll('input, textarea, select').forEach(function (el) {
      el.disabled = false;
    });
    sync();
  }

  function move(card, direction) {
    var siblings = live();
    var at = siblings.indexOf(card);
    var to = direction === 'up' ? at - 1 : at + 1;
    if (to < 0 || to >= siblings.length) return;

    if (direction === 'up') list.insertBefore(card, siblings[to]);
    else list.insertBefore(siblings[to], card);
    sync();
  }

  list.addEventListener('click', function (event) {
    var card = event.target.closest('[data-item]');
    if (!card) return;

    /* A barra do card é o <summary>: carregar nela abre e fecha. Os botões e
       a caixa de «visível» vivem lá dentro — ficam na linha, que é onde são
       precisos — e carregar num deles não é pedir para abrir o card.

       Travar a abertura é travar o que o browser ia fazer com aquele clique,
       e isso inclui marcar a caixa. Por isso a caixa é marcada aqui: sem este
       par de linhas, «visível» parecia não responder. */
    var caixa = event.target.closest('.item-card__visible');
    if (caixa) {
      var marca = caixa.querySelector('input[type="checkbox"]');
      /* Travar a abertura trava o clique todo, e o browser desfaz com ele a
         marca que já tinha posto. Guarda-se o valor que o clique pedia — já
         trocado se o clique foi na caixa, por trocar se foi no texto ao lado —
         e repõe-se assim que o browser acabar de o desfazer. */
      if (marca && !marca.disabled) {
        var pedido = event.target === marca ? marca.checked : !marca.checked;
        event.preventDefault();
        setTimeout(function () { marca.checked = pedido; }, 0);
      } else {
        event.preventDefault();
      }
      return;
    }
    if (event.target.closest('[data-item-handle], [data-item-move], [data-item-remove]')) {
      event.preventDefault();
    }

    if (event.target.closest('[data-item-remove]')) {
      event.preventDefault();
      card.hasAttribute('data-removed') ? restore(card) : remove(card);
      var button = card.querySelector('[data-item-remove]');
      if (button) button.textContent = card.hasAttribute('data-removed') ? 'Repor' : 'Remover';
      return;
    }

    var moveBtn = event.target.closest('[data-item-move]');
    if (moveBtn) {
      event.preventDefault();
      move(card, moveBtn.getAttribute('data-item-move'));
    }
  });

  // ---- The tabs inside the list ------------------------------------------
  // A group is a value in a field, so there is nothing here to create or
  // destroy: naming a group is writing that value, renaming one is rewriting
  // it on every card that has it, and a group with no cards left stops
  // existing on its own. The one exception is a tab just made and not yet
  // filled — it has no card to remember it, so it is kept here until it gets
  // one or the page is left.
  var pending = [];

  function groupNames() {
    var seen = [];
    /* Removed cards count towards which tabs exist, though not towards their
       numbers. A card is marked for deletion and not deleted until the save,
       and a tab that vanished the moment its last card was struck through
       took "Repor" with it — the mistake became unrecoverable by being made. */
    cards().forEach(function (card) {
      var name = groupOf(card);
      if (seen.indexOf(name) === -1) seen.push(name);
    });
    pending.forEach(function (name) {
      if (seen.indexOf(name) === -1) seen.push(name);
    });
    // The ones with no name at all go last: a leftover, not a page.
    var i = seen.indexOf('');
    if (i !== -1) { seen.splice(i, 1); seen.push(''); }
    return seen;
  }

  function countIn(name) {
    return all().filter(function (card) { return groupOf(card) === name; }).length;
  }

  function drawRail() {
    if (!rail) return;
    var bar   = rail.querySelector('[data-group-rail]');
    var addG  = rail.querySelector('[data-group-add]');
    var names = groupNames();

    if (names.indexOf(current) === -1) current = names.length ? names[0] : '';

    Array.prototype.slice.call(bar.querySelectorAll('[data-item-group]')).forEach(function (b) {
      b.remove();
    });

    var none = rail.getAttribute('data-group-none') || 'Sem grupo';
    names.forEach(function (name) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'admin-tab__pick' + (name === current ? ' is-on' : '');
      b.setAttribute('role', 'tab');
      b.setAttribute('aria-selected', name === current ? 'true' : 'false');
      b.setAttribute('data-item-group', name);

      var label = document.createElement('span');
      label.setAttribute('data-group-name', '');
      label.textContent = name !== '' ? name : none;

      var count = document.createElement('span');
      count.className = 'admin-tab__count';
      count.textContent = String(countIn(name));

      b.appendChild(label);
      b.appendChild(count);
      bar.insertBefore(b, addG);
    });

    /* Renaming or deleting the nameless tab makes no sense: there is no name
       to change, and the cards in it are the ones that have never been sorted
       — removing them would be deleting content for being untidy. */
    var acts = rail.querySelector('[data-group-acts]');
    if (acts) acts.hidden = current === '';
  }

  function pick(name) {
    current = name;
    hideAsks();
    sync();
  }

  function hideAsks() {
    var ask  = rail && rail.querySelector('[data-group-ask]');
    var drop = rail && rail.querySelector('[data-group-drop]');
    if (ask) ask.hidden = true;
    if (drop) drop.hidden = true;
  }

  /* Writing the group onto a card: the field the editor would have typed into,
     and the attribute the tabs read. The two must never disagree, which is why
     nothing here sets one without the other. */
  function setGroup(card, name) {
    card.setAttribute('data-group', name);
    var box = card.querySelector('[name$="[' + field + ']"]');
    if (box) box.value = name;
  }

  if (rail) {
    var askBox   = rail.querySelector('[data-group-ask]');
    var askInput = rail.querySelector('[data-group-ask-input]');
    var dropBox  = rail.querySelector('[data-group-drop]');
    var singular = rail.getAttribute('data-group-singular') || 'grupo';
    var asking   = null;   // 'add' or 'rename'

    rail.addEventListener('click', function (event) {
      var tab = event.target.closest('[data-item-group]');
      if (tab) { event.preventDefault(); pick(tab.getAttribute('data-item-group')); return; }

      if (event.target.closest('[data-group-add]')) {
        event.preventDefault();
        asking = 'add';
        askInput.value = '';
        askBox.hidden = false;
        if (dropBox) dropBox.hidden = true;
        askInput.focus();
        return;
      }

      if (event.target.closest('[data-group-rename]')) {
        event.preventDefault();
        asking = 'rename';
        askInput.value = current;
        askBox.hidden = false;
        if (dropBox) dropBox.hidden = true;
        askInput.focus();
        askInput.select();
        return;
      }

      if (event.target.closest('[data-group-ask-cancel]')) {
        event.preventDefault();
        hideAsks();
        return;
      }

      if (event.target.closest('[data-group-ask-ok]')) {
        event.preventDefault();
        commitAsk();
        return;
      }

      if (event.target.closest('[data-group-delete]')) {
        event.preventDefault();
        openDrop();
        return;
      }

      if (event.target.closest('[data-group-drop-cancel]')) {
        event.preventDefault();
        hideAsks();
        return;
      }

      if (event.target.closest('[data-group-drop-move]')) {
        event.preventDefault();
        var first = groupNames().filter(function (n) { return n !== current && n !== ''; })[0];
        if (first === undefined) return;
        all().forEach(function (card) {
          if (groupOf(card) === current) setGroup(card, first);
        });
        forget(current);
        current = first;
        hideAsks();
        sync();
        return;
      }

      if (event.target.closest('[data-group-drop-all]')) {
        event.preventDefault();
        all().forEach(function (card) {
          if (groupOf(card) === current) {
            remove(card);
            var button = card.querySelector('[data-item-remove]');
            if (button) button.textContent = 'Repor';
          }
        });
        forget(current);
        current = null;
        hideAsks();
        sync();
      }
    });

    askInput.addEventListener('keydown', function (event) {
      if (event.key === 'Enter')  { event.preventDefault(); commitAsk(); }
      if (event.key === 'Escape') { event.preventDefault(); hideAsks(); }
    });

    function forget(name) {
      var i = pending.indexOf(name);
      if (i !== -1) pending.splice(i, 1);
    }

    function commitAsk() {
      var name = askInput.value.trim();
      if (name === '') { askInput.focus(); return; }

      /* Two tabs with the same name are one group written twice, and the site
         would merge them when it drew the page anyway. Say so instead of
         making a second tab that quietly is the first. */
      if (name !== current && groupNames().indexOf(name) !== -1) {
        askInput.setCustomValidity('Já existe ' + singular + ' com esse nome.');
        askInput.reportValidity();
        setTimeout(function () { askInput.setCustomValidity(''); }, 0);
        return;
      }

      if (asking === 'add') {
        pending.push(name);
        current = name;
      } else {
        all().forEach(function (card) {
          if (groupOf(card) === current) setGroup(card, name);
        });
        forget(current);
        current = name;
      }
      hideAsks();
      sync();
    }

    function openDrop() {
      if (!dropBox) return;
      var quantos = countIn(current);
      var outros  = groupNames().filter(function (n) { return n !== current && n !== ''; });
      var msg     = dropBox.querySelector('[data-group-drop-msg]');
      var moveBtn = dropBox.querySelector('[data-group-drop-move]');
      var allBtn  = dropBox.querySelector('[data-group-drop-all]');

      msg.textContent = quantos === 0
        ? 'Apagar «' + current + '»?'
        : 'Apagar «' + current + '» com ' + quantos + (quantos === 1 ? ' item lá dentro.' : ' itens lá dentro.');

      moveBtn.hidden = quantos === 0 || outros.length === 0;
      moveBtn.textContent = outros.length ? 'Passar para «' + outros[0] + '»' : '';
      allBtn.textContent  = quantos === 0 ? 'Apagar' : 'Apagar também os itens';

      askBox.hidden = true;
      dropBox.hidden = false;
    }

    /* Somebody who types the group into the field by hand — the field is still
       there, inside the card — moves the card to that tab. The tabs are a way
       of writing the field, not a second place where the truth lives. */
    list.addEventListener('input', function (event) {
      var box = event.target.closest('[name$="[' + field + ']"]');
      if (!box) return;
      var card = box.closest('[data-item]');
      if (!card) return;
      card.setAttribute('data-group', box.value.trim());
    });

    list.addEventListener('change', function (event) {
      var box = event.target.closest('[name$="[' + field + ']"]');
      if (!box) return;
      current = box.value.trim();
      sync();
    });

    drawRail();
    current = groupNames()[0] || '';
    sync();
  }

  if (addBtn) addBtn.addEventListener('click', function (e) { e.preventDefault(); add(); });

  /* Um campo por preencher dentro de um card fechado é um campo que o browser
     não consegue mostrar: a mensagem sai apontada a nada e o formulário parece
     não fazer nada. O card abre-se antes de ele ter de falar. */
  form.addEventListener('invalid', function (event) {
    var fold = event.target.closest && event.target.closest('[data-item-fold]');
    if (fold && !fold.open) fold.open = true;
  }, true);

  // ---- Dragging -----------------------------------------------------------
  // The arrows above do the same job for anyone not using a mouse, so this is
  // an addition rather than the only way through.
  var dragging = null;

  list.addEventListener('pointerdown', function (event) {
    var handle = event.target.closest('[data-item-handle]');
    if (!handle) return;
    var card = handle.closest('[data-item]');
    if (!card || card.hasAttribute('data-removed')) return;
    card.setAttribute('draggable', 'true');
  });

  // A press that never became a drag has to give the attribute back, or the
  // row stays draggable for the rest of the session and text inside it can no
  // longer be selected.
  ['pointerup', 'pointercancel'].forEach(function (type) {
    list.addEventListener(type, function () {
      if (dragging) return;
      list.querySelectorAll('[data-item][draggable]').forEach(function (card) {
        card.removeAttribute('draggable');
      });
    });
  });

  list.addEventListener('dragstart', function (event) {
    var card = event.target.closest('[data-item]');
    if (!card) return;
    dragging = card;
    card.classList.add('is-dragging');
    event.dataTransfer.effectAllowed = 'move';
    // Firefox ignores a drag with no payload.
    event.dataTransfer.setData('text/plain', card.dataset.key);
  });

  list.addEventListener('dragover', function (event) {
    if (!dragging) return;
    event.preventDefault();
    var over = event.target.closest('[data-item]');
    if (!over || over === dragging || over.hasAttribute('data-removed')) return;

    var box = over.getBoundingClientRect();
    var after = event.clientY > box.top + box.height / 2;
    list.insertBefore(dragging, after ? over.nextSibling : over);
  });

  list.addEventListener('drop', function (event) { event.preventDefault(); });

  list.addEventListener('dragend', function () {
    if (!dragging) return;
    dragging.classList.remove('is-dragging');
    dragging.removeAttribute('draggable');
    dragging = null;
    sync();
  });

  sync();
})();

// Building the page by dragging.
//
// Two drags land in the same place. One takes a block that is already on the
// page and moves it; the other takes one out of the palette and puts it on the
// page for the first time. Both show where the block is going to land while the
// pointer is still down, so what happens on release is the thing that was
// already on screen.
//
// A move is not saved as it happens. The strip appears and waits, because a
// page that wrote itself to the database on every dragover would have no way
// back from a drag nobody meant. A new block is the other way round — it has to
// exist before it can be written, so dropping one from the palette submits.
//
// The arrows do the same job for anyone not dragging: a trackpad, a touch
// screen and a keyboard all reach them, and drag-and-drop reaches none of them
// reliably.
(function () {
  'use strict';

  var list = document.querySelector('[data-block-list]');
  if (!list) return;

  var save  = document.querySelector('[data-block-save]');
  var field = save ? save.querySelector('[data-block-order]') : null;

  // Marks a drag that came out of the palette. The payload cannot be read
  // during dragover — the browser hides it until the drop — but the type is
  // visible the whole way, and the type is all this needs to tell a new block
  // from one being moved.
  var PALETTE = 'application/x-admedia-block';

  function blocks() {
    return Array.prototype.slice.call(list.querySelectorAll('[data-block]'));
  }

  function ids() {
    return blocks().map(function (block) { return block.dataset.id; });
  }

  var original = ids().join(',');

  function sync() {
    if (field && save) {
      var now = ids().join(',');
      field.value = now;
      save.hidden = now === original;
    }

    // The arrows disable at the ends, and the ends have just moved.
    blocks().forEach(function (block, i, all) {
      var up = block.querySelector('[data-block-move="up"]');
      var down = block.querySelector('[data-block-move="down"]');
      if (up) up.disabled = i === 0;
      if (down) down.disabled = i === all.length - 1;
    });
  }

  list.addEventListener('click', function (event) {
    var button = event.target.closest('[data-block-move]');
    if (!button) return;
    event.preventDefault();

    var block = button.closest('[data-block]');
    var all = blocks();
    var at = all.indexOf(block);
    var to = button.getAttribute('data-block-move') === 'up' ? at - 1 : at + 1;
    if (to < 0 || to >= all.length) return;

    if (to < at) list.insertBefore(block, all[to]);
    else list.insertBefore(all[to], block);
    sync();
  });

  /* ------------------------------------------------------------------ */
  /* Moving a block that is already on the page.                        */
  /*                                                                    */
  /* By the grip in its bar, and only by the grip. The block used to be  */
  /* its own handle, which read well until the text inside it became     */
  /* something you could put a cursor in: on a sheet you can write on, a */
  /* press on a paragraph means "write here" and nothing else. So        */
  /* `draggable` is armed on pressing the grip and given back when the   */
  /* drag ends — a block that is permanently draggable swallows the      */
  /* selection of its own text.                                          */

  var dragging = null;

  list.addEventListener('pointerdown', function (event) {
    var handle = event.target.closest('[data-block-handle]');
    if (handle) handle.closest('[data-block]').setAttribute('draggable', 'true');
  });

  // A press that never became a drag has to give the attribute back.
  ['pointerup', 'pointercancel'].forEach(function (type) {
    list.addEventListener(type, function () {
      if (dragging) return;
      list.querySelectorAll('[data-block][draggable]').forEach(function (block) {
        block.removeAttribute('draggable');
      });
    });
  });

  list.addEventListener('dragstart', function (event) {
    var block = event.target.closest('[data-block]');
    if (!block) return;
    dragging = block;
    block.classList.add('is-dragging');
    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain', block.dataset.id);
  });

  list.addEventListener('dragend', function () {
    if (!dragging) return;
    dragging.classList.remove('is-dragging');
    dragging.removeAttribute('draggable');
    dragging = null;
    sync();
  });

  /* ------------------------------------------------------------------ */
  /* Unfolding a block that the sheet cut off.                          */
  /*                                                                    */
  /* A block taller than the cut is faded out at the bottom, which is    */
  /* fine for reading the page and useless for writing in the part that  */
  /* was cut. The button appears only on the ones that were.             */

  list.addEventListener('click', function (event) {
    var button = event.target.closest('[data-block-expand]');
    if (!button) return;
    var block = button.closest('[data-block]');
    var open  = block.classList.toggle('is-open');
    button.textContent = open ? 'Encolher' : 'Ver o bloco todo';
  });

  /* ------------------------------------------------------------------ */
  /* Dragging a new block out of the palette.                          */
  /*                                                                    */
  /* The cards are made draggable here and not in the markup: a card    */
  /* that can be picked up but has nowhere to go is a promise the page  */
  /* cannot keep, and without this script there is nowhere to go. The   */
  /* click still works and still adds the block at the end.             */

  var card = null;   // the palette card being dragged

  var gap = document.createElement('div');
  gap.className = 'canvas__gap';
  gap.setAttribute('aria-hidden', 'true');

  document.querySelectorAll('[data-picker-card]').forEach(function (el) {
    el.setAttribute('draggable', 'true');
    el.addEventListener('dragstart', function (event) {
      card = el;
      el.classList.add('is-dragging');
      event.dataTransfer.effectAllowed = 'copy';
      event.dataTransfer.setData(PALETTE, el.value);
      event.dataTransfer.setData('text/plain', el.value);
    });
    el.addEventListener('dragend', function () {
      el.classList.remove('is-dragging');
      card = null;
      gap.remove();
      list.classList.remove('is-receiving');
    });
  });

  /** Is this drag carrying a block out of the palette? */
  function fromPalette(event) {
    var types = event.dataTransfer && event.dataTransfer.types;
    return !!types && Array.prototype.indexOf.call(types, PALETTE) !== -1;
  }

  /** Put `node` where the pointer is, among the blocks already on the page. */
  function placeAt(node, event) {
    var over = event.target.closest('[data-block]');
    if (!over) {
      // Over the sheet but not over a block: the empty page, or the margin
      // below the last one.
      if (!node.parentNode) list.appendChild(node);
      return;
    }
    if (over === node) return;
    var box = over.getBoundingClientRect();
    list.insertBefore(node, event.clientY > box.top + box.height / 2 ? over.nextSibling : over);
  }

  list.addEventListener('dragover', function (event) {
    if (dragging) {
      event.preventDefault();
      placeAt(dragging, event);
      return;
    }
    if (!fromPalette(event)) return;
    event.preventDefault();
    event.dataTransfer.dropEffect = 'copy';
    list.classList.add('is-receiving');
    placeAt(gap, event);
  });

  list.addEventListener('dragleave', function (event) {
    // Only when the pointer has actually left the sheet: dragleave also fires
    // crossing from one block to the next, and removing the gap there would
    // make it flicker the whole way down the page.
    if (event.relatedTarget && list.contains(event.relatedTarget)) return;
    gap.remove();
    list.classList.remove('is-receiving');
  });

  list.addEventListener('drop', function (event) {
    event.preventDefault();
    if (dragging || !card) return;

    // Where it landed, counted in blocks. The gap is in the list, so this is
    // simply how many blocks are above it.
    var before = 0;
    var node = gap.previousElementSibling;
    while (node) {
      if (node.hasAttribute('data-block')) before++;
      node = node.previousElementSibling;
    }

    var form = card.form;
    gap.remove();
    list.classList.remove('is-receiving');
    if (!form) return;

    // Only on a page that exists. On the creation screen there is nothing to
    // count from and nothing to position against: the drop makes the page and
    // its first block, which is the only place it could go.
    if (list.hasAttribute('data-page')) {
      var at = form.querySelector('input[name="position"]') || document.createElement('input');
      at.type = 'hidden';
      at.name = 'position';
      at.value = String(before);
      form.appendChild(at);
    }

    // Through the card, so the request is the one the click would have sent —
    // same form, same submitter, same `type`.
    card.click();
  });

  sync();
})();

/* ---------------------------------------------------------------------------
   Tabs.

   One screen, in sections you switch between — see
   views/admin/partials/tabs.php for why the long forms are shaped this way.

   What this file is responsible for, and the order matters:

     Nothing is hidden until this runs. The panels are plain sections of the
     page in the markup, so a screen with no JavaScript is the long form it
     used to be rather than one section with the rest unreachable. The hiding
     is the enhancement, not the default.

     A field that cannot be seen still gets its error. A browser refusing to
     submit because something required is empty, on a panel that is hidden,
     is a save button that does nothing and says nothing — so an invalid
     field pulls its own tab open.

     The chosen tab lives in the address. A link to a screen can then be a
     link to the part of it that matters, and a reload comes back where you
     were. Written with replaceState and not a jump, or choosing a tab would
     scroll the page to the panel.

     And it is remembered per screen. Saving reloads the page, and the
     redirect after a save carries no fragment — so without this, changing
     the phone number in Definições and saving put you back on the first
     group, hunting for where you just were. The address still wins when it
     names a tab, because a link somebody followed is a thing they asked for
     and the memory is only a guess about what they wanted.
   --------------------------------------------------------------------------- */
(function () {
  'use strict';

  /* One rail was the assumption, and it stopped being true the day a group of
     settings grew subjects of its own: the shop's nineteen fields are four
     subjects inside one of eight groups, which is a rail inside a rail.

     So every rail on the page is wired, each with its own panels, its own
     memory and its own keyboard. They do not know about each other — a rail
     only ever touches the panels its own picks name. */
  var bars = Array.prototype.slice.call(document.querySelectorAll('[data-tabs]'));
  if (!bars.length) return;

  bars.forEach(wire);
  document.documentElement.classList.add('has-tabs');

function wire(bar, nth) {
  var picks  = Array.prototype.slice.call(bar.querySelectorAll('[data-tab]'));
  var panels = {};
  var order  = [];

  picks.forEach(function (pick) {
    var key   = pick.getAttribute('data-tab');
    var panel = document.querySelector('[data-tab-panel="' + key + '"]');
    // A tab naming a panel that is not there would be a control that empties
    // the screen. Drop it rather than draw it.
    if (!panel) { pick.remove(); return; }
    panel.id = 'tab-' + key;
    panel.setAttribute('role', 'tabpanel');
    panel.setAttribute('aria-labelledby', 'tab-pick-' + key);
    pick.id = 'tab-pick-' + key;
    panels[key] = panel;
    order.push(key);
  });

  if (order.length < 2) return;

  // Per screen AND per rail, so two screens with a tab called the same thing
  // do not inherit each other's, and neither do two rails on one screen.
  var MEMORY = 'admin.tabs:' + window.location.pathname + ':' + nth;

  function remembered() {
    try { return sessionStorage.getItem(MEMORY) || ''; } catch (e) { return ''; }
  }

  function show(key, remember) {
    if (!panels[key]) return;

    order.forEach(function (other) {
      var on = other === key;
      panels[other].hidden = !on;
      var pick = bar.querySelector('[data-tab="' + other + '"]');
      if (pick) {
        pick.classList.toggle('is-on', on);
        pick.setAttribute('aria-selected', on ? 'true' : 'false');
        // Only the chosen tab is in the tab order; the arrow keys move
        // between them, which is what a row of tabs is supposed to do.
        pick.tabIndex = on ? 0 : -1;
      }
    });

    /* Which tab is open, said out loud on the root element.

       A panel is always one element, and sometimes a screen has something
       that belongs to several tabs at once but not to all of them — the save
       button of a form whose three sections are three tabs, next to a fourth
       tab that is not part of that form and has its own saving. There is no
       honest way to put that button in a panel. With the open tab written
       here a stylesheet can answer it in one line, and the tab machinery
       stays "one panel, one tab". One bar to a screen, so there is only ever
       one answer.

       `data-tab-open` and not `data-tab`: the picks in the bar already carry
       `data-tab`, and putting the same attribute on the root makes <html>
       itself answer `querySelectorAll('[data-tab]')`. Nothing here was
       fooled by that — the picks are looked up inside the bar — but the next
       thing to go looking for tabs would have been. */
    if (nth === 0) { document.documentElement.setAttribute('data-tab-open', key); }

    if (remember) {
      if (nth === 0 && window.history && window.history.replaceState) {
        window.history.replaceState(null, '', '#' + key);
      }
      try { sessionStorage.setItem(MEMORY, key); } catch (e) { /* private window */ }
    }
  }

  bar.addEventListener('click', function (event) {
    var pick = event.target.closest('[data-tab]');
    if (pick) show(pick.getAttribute('data-tab'), true);
  });

  bar.addEventListener('keydown', function (event) {
    var at = order.indexOf(document.activeElement.getAttribute('data-tab'));
    if (at < 0) return;

    var to = at;
    if (event.key === 'ArrowRight') to = (at + 1) % order.length;
    else if (event.key === 'ArrowLeft') to = (at - 1 + order.length) % order.length;
    else if (event.key === 'Home') to = 0;
    else if (event.key === 'End') to = order.length - 1;
    else return;

    event.preventDefault();
    show(order[to], true);
    bar.querySelector('[data-tab="' + order[to] + '"]').focus();
  });

  /* A required field left empty on a hidden panel stops the submit with
     nothing on screen to explain it. Open the tab it is on, then let the
     browser point at it.

     On the document and not on one form: a screen can have the bar outside
     the form it governs — the visits editor does — and more than one form
     under it. Picking "the first form on the page" was right until it was
     not, and when it is wrong the symptom is a save button that does
     nothing without a word. */
  document.addEventListener('invalid', function (event) {
    var panel = event.target.closest && event.target.closest('[data-tab-panel]');
    if (panel && panel.hidden) show(panel.getAttribute('data-tab-panel'), false);
  }, true);


  var asked = nth === 0 ? (window.location.hash || '').replace('#', '') : '';
  var back  = remembered();
  show(panels[asked] ? asked : (panels[back] ? back : order[0]), false);
}
})();

/* ---------------------------------------------------------------------------
   The page editor: the canvas, the block catalogue and the file fields.
   --------------------------------------------------------------------------- */
(function () {
  'use strict';
  /* Nada de `return` cedo no corpo desta função: ela continua por mais
     trezentas linhas, e um `return` guardado atrás de um «se não há isto na
     página» leva consigo tudo o que vem depois — o ajuste da altura dos blocos
     na tela, a procura no catálogo e o nome do ficheiro escolhido. Já aconteceu,
     sem erro nenhum na consola: a função acabava ali. Cada parte verifica o que
     precisa onde precisa. */

  /* ------------------------------------------------------------------ */
  /* The page canvas: fitting a 1280px page into this column.             */
  /*                                                                      */
  /* Each frame renders at the width the site is written for and is       */
  /* scaled to whatever width the editor column happens to be. The height */
  /* cannot be guessed — a block is as tall as its content, and a table   */
  /* of heights per block type goes stale the first time a partial        */
  /* changes — so it is read off the frame.                               */
  /*                                                                      */
  /* Read and not posted. The preview is served by this same application, */
  /* so the frame is same-origin and its document is simply there; a      */
  /* postMessage handshake would be two moving parts where none is        */
  /* needed, and the first version of this shipped with the message       */
  /* never arriving and every block cropped to a strip.                   */
  /*                                                                      */
  /* Re-read whenever the frame's content changes size — a block with a   */
  /* photograph is short until the photograph arrives — and re-scaled on  */
  /* resize, because the sidebar collapses at 900px and the column        */
  /* doubles in width when it does.                                       */
  (function () {
    var PAGE_WIDTH = 1280;
    /* The screen the page is measured against.
       A block written with `min-height: 100svh` — a hero, a booking panel —
       has no height of its own: it is as tall as the screen it is on. Inside
       a frame with no height set, that screen is the 150px an <iframe>
       defaults to, so the block asked for 150px, the frame was then sized to
       what the block asked for, and the whole thing settled on a strip of
       heading with the picture behind it. Every full-screen block on the
       canvas was a forty-pixel sliver, and the taller the block was meant to
       be the less of it there was.
       So the frame is given a real screen to be measured on first, and 800
       is the height that goes with the 1280 above. */
    var PAGE_HEIGHT = 800;
    /* Past this a block is folded and faded out, with a button to open it.
       The editor is meant to show the page, and folding a block is not
       showing it — so this is set where an ordinary block, hero included,
       is never folded, and only the ones that are a page in themselves are:
       a wine list is 6700px, and three of those in a row is a canvas nobody
       can scan to find the part they came to change.
       Matched by .canvas__shot--tall in admin.css. */
    var TALL = 1100;
    var shots = Array.prototype.slice.call(document.querySelectorAll('[data-shot]'));
    if (!shots.length) return;

    function fit(shot) {
      var frame = shot.querySelector('[data-shot-frame]');
      if (!frame) return;

      var scale = shot.clientWidth / PAGE_WIDTH;
      frame.style.transform = 'scale(' + scale + ')';

      var doc;
      try { doc = frame.contentDocument; } catch (e) { return; }
      if (!doc || !doc.documentElement || !doc.body) return;

      /* How tall the block is, with the frame at a given height.
         The body and not the documentElement: documentElement.scrollHeight
         is at least the viewport, so every short block would come back the
         height of the frame it was measured in. The body is as tall as
         what is actually in it. */
      function drawnAt(viewport) {
        frame.style.height = viewport + 'px';
        return Math.max(
          doc.body.scrollHeight,
          Math.round(doc.body.getBoundingClientRect().height)
        );
      }

      /* Two measurements, because some blocks have no height of their own.
         A hero is "one screen tall" and a band of photographs is "a screen
         each": ask them inside a 150px frame and they answer 150, which is
         how the whole canvas ended up as a column of slivers.

         So they are measured on a real screen first, and then asked again
         on a taller one. A block that answers the same both times has a
         height of its own and is shrunk to it. A block that grows with the
         frame does not, and is left at the screen it was measured on —
         shrinking it below that is what cut the hero's own heading in half,
         because the block clips what does not fit and the frame had stopped
         being a screen. */
      var height    = drawnAt(PAGE_HEIGHT);
      var taller    = drawnAt(PAGE_HEIGHT + 400);
      var ownHeight = taller === height;

      if (!(height > 0)) {
        height = doc.documentElement.scrollHeight;
      }
      if (!(height > 0)) return;

      if (!ownHeight) {
        height = Math.max(height, PAGE_HEIGHT);
      }

      frame.style.height = height + 'px';
      shot.style.height = Math.round(height * scale) + 'px';

      var tall = Math.round(height * scale) > TALL;
      shot.classList.toggle('canvas__shot--tall', tall);

      // The button that unfolds it only makes sense on a block that was
      // folded. See the click handler on the block list.
      var block  = shot.closest('[data-block]');
      var expand = block && block.querySelector('[data-block-expand]');
      if (expand) expand.hidden = !tall;
    }

    /* The frames save what is typed in them on their own, and then tell this
       window. Same origin, so there is nothing to arrange: they reach for
       `window.canvasLive` on their parent and call it. See live-edit.js.

       Everything it does is cosmetic — the saving already happened — so each
       entry is written to do nothing at all if the block it names has gone. */
    window.canvasLive = {
      focused: function (id) {
        // Unfold a block the moment somebody writes in it: the cursor can
        // easily be in the part the sheet cut off.
        var block = blockFor(id);
        if (block) block.classList.add('is-writing');
      },
      left: function (id) {
        var block = blockFor(id);
        if (block) block.classList.remove('is-writing');
      },
      resized: function (id) {
        var shot = shotFor(id);
        if (shot) fit(shot);
      },
      saving: function (id) { say(id, 'a guardar…', ''); },
      saved:  function (id) {
        say(id, 'guardado', 'is-good');
        var block = blockFor(id);
        if (block) block.classList.remove('is-writing');
        setTimeout(function () { say(id, '', ''); }, 2000);
      },
      failed: function (id, message) { say(id, message || 'não guardou', 'is-bad'); }
    };

    function blockFor(id) {
      return id ? document.querySelector('[data-block][data-id="' + id + '"]') : null;
    }

    function shotFor(id) {
      var block = blockFor(id);
      return block ? block.querySelector('[data-shot]') : null;
    }

    function say(id, text, state) {
      var block = blockFor(id);
      var slot  = block && block.querySelector('[data-block-said]');
      if (!slot) return;
      slot.textContent = text;
      slot.className = 'canvas__said' + (state ? ' ' + state : '');
    }

    shots.forEach(function (shot) {
      var frame = shot.querySelector('[data-shot-frame]');
      if (!frame) return;

      var watch = function () {
        fit(shot);
        var doc;
        try { doc = frame.contentDocument; } catch (e) { return; }
        if (doc && doc.body && window.ResizeObserver) {
          new ResizeObserver(function () { fit(shot); }).observe(doc.body);
        }
      };

      frame.addEventListener('load', watch);
      /* Already there when this runs — a cached frame fires no load event. */
      if (frame.contentDocument && frame.contentDocument.readyState === 'complete') watch();
    });

    var pending;
    window.addEventListener('resize', function () {
      clearTimeout(pending);
      pending = setTimeout(function () { shots.forEach(fit); }, 120);
    });
  })();

  /* ------------------------------------------------------------------ */
  /* The block picker: finding one of thirty-four.                        */
  /*                                                                      */
  /* The box is created here and not in the markup, so a page without     */
  /* this script never shows a search field that cannot search. Matching  */
  /* is on the name, the description and the type, all lowercased into    */
  /* data-search when the card was drawn — no work per keystroke beyond   */
  /* indexOf.                                                             */
  /*                                                                      */
  /* A heading disappears when nothing under it matches. Leaving it would */
  /* say the group is empty, which is a different thing from the group    */
  /* having nothing that matches what was typed.                          */
  (function () {
    document.querySelectorAll('[data-picker]').forEach(function (picker) {
      var box   = picker.querySelector('[data-picker-search]');
      var input = picker.querySelector('[data-picker-input]');
      var none  = picker.querySelector('[data-picker-none]');
      var clear = picker.querySelector('[data-picker-clear]');
      var cards = Array.from(picker.querySelectorAll('[data-picker-card]'));
      if (!box || !input || cards.length < 8) return;

      box.hidden = false;

      var apply = function () {
        var q = input.value.trim().toLowerCase();
        var shown = 0;

        cards.forEach(function (card) {
          var hit = q === '' || card.getAttribute('data-search').indexOf(q) !== -1;
          card.hidden = !hit;
          if (hit) shown++;
        });

        /* A heading is drawn before its grid, so the grid is what follows it
           until the next heading. Hide the pair together. */
        picker.querySelectorAll('[data-picker-group]').forEach(function (heading) {
          var grid = heading.nextElementSibling;
          var any  = grid && Array.from(grid.querySelectorAll('[data-picker-card]'))
                                  .some(function (c) { return !c.hidden; });
          heading.hidden = !any;
          if (grid) grid.hidden = !any;
        });

        if (none) none.hidden = shown > 0;
      };

      input.addEventListener('input', apply);
      input.addEventListener('keydown', function (e) {
        /* Escape empties the box rather than leaving the page, which is what
           a search field in a form otherwise does on some browsers. */
        if (e.key === 'Escape' && input.value !== '') {
          e.preventDefault();
          input.value = '';
          apply();
        }
      });
      if (clear) {
        clear.addEventListener('click', function () {
          input.value = '';
          apply();
          input.focus();
        });
      }
    });
  })();


  /* ---------------- Escolher um ficheiro ----------------

     The label beside the button says which file was picked. That is all this
     does: the button itself is a <label for>, which opens the picker with no
     script at all — see views/admin/partials/upload.php. With scripting off,
     choosing a file still works; the name beside it simply does not change.

     Delegated, because file fields are added to the page after load — a new
     item in a block brings its own. */
  document.addEventListener('change', function (e) {
    var input = e.target;
    if (!input || !input.matches || !input.matches('input[type="file"][data-upload]')) { return; }

    var out = input.parentNode && input.parentNode.querySelector('[data-upload-name]');
    if (!out) { return; }

    var files = input.files;
    if (!files || files.length === 0) {
      /* Back to whatever the server wrote there — "Fica a que já lá está"
         on a field that has an image, "Nenhuma escolhida" on one that does
         not. Kept rather than guessed, because only the view knows which. */
      if (out.dataset.was !== undefined) { out.textContent = out.dataset.was; }
      out.classList.remove('is-chosen');
      return;
    }

    if (out.dataset.was === undefined) { out.dataset.was = out.textContent; }
    out.textContent = files.length === 1
      ? files[0].name
      : files.length + ' ficheiros escolhidos';
    out.classList.add('is-chosen');
  });


})();


/* Who you are, and the way out.
   Its own IIFE, like everything else here: a menu that fails to find its
   button must not take the rest of the file's behaviour down with it. That
   has happened before — see the note on the drawers above. */
(function () {
  var box = document.querySelector('[data-who]');
  if (!box) { return; }

  var open = box.querySelector('[data-who-open]');
  var menu = box.querySelector('[data-who-menu]');
  if (!open || !menu) { return; }

  function show(on) {
    menu.hidden = !on;
    open.setAttribute('aria-expanded', on ? 'true' : 'false');
  }

  open.addEventListener('click', function (e) {
    e.stopPropagation();
    show(menu.hidden);
  });

  /* Anywhere else closes it, and so does Escape: a menu you can only close by
     finding the button again is a menu in the way. */
  document.addEventListener('click', function (e) {
    if (!menu.hidden && !box.contains(e.target)) { show(false); }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !menu.hidden) { show(false); open.focus(); }
  });
})();


/* The payments screen: a provider's fields follow its switch.

   Hidden and not removed — unticking a provider must never be a way to lose
   keys that took somebody twenty minutes to find in a dashboard. The server
   stores what is sent whether the box is ticked or not; see
   PaymentAdminController::update. */
(function () {
  'use strict';

  var cards = document.querySelectorAll('.pay');
  if (!cards.length) { return; }

  Array.prototype.forEach.call(cards, function (card) {
    var toggle = card.querySelector('[data-pay-toggle]');
    var fields = card.querySelector('[data-pay-fields]');
    if (!toggle || !fields) { return; }

    toggle.addEventListener('change', function () {
      fields.hidden = !toggle.checked;
    });
  });
})();

// Acrescentar uma variante a um produto.
//
// A tabela começa vazia. Vinham três linhas em branco para não obrigar a
// carregar num botão antes de haver onde escrever, e o preço disso era um
// produto sem variantes a parecer ter três — ver a nota na vista.
(function () {
  'use strict';

  var add = document.querySelector('[data-variant-add]');
  var tpl = document.querySelector('[data-variant-template]');
  if (!add || !tpl) { return; }

  var corpo = document.querySelector('.variant-table tbody');
  var vazio = document.querySelector('[data-variant-empty]');
  if (!corpo) { return; }

  var feitas = 0;
  var CHAVE  = 'VARIANTEKEY';

  add.addEventListener('click', function (event) {
    event.preventDefault();
    feitas += 1;

    var holder = document.createElement('tbody');
    holder.innerHTML = tpl.innerHTML.split(CHAVE).join('nova-' + feitas);

    var linha = holder.querySelector('tr');
    if (!linha) { return; }

    corpo.appendChild(linha);
    if (vazio) { vazio.hidden = true; }

    var primeiro = linha.querySelector('input[type="text"]');
    if (primeiro) { primeiro.focus(); }
  });
})();

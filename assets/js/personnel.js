(() => {
  const body = document.getElementById('queueBody');
  if (!body) return;

  const rows = Array.from(body.querySelectorAll('tr[data-status]'));
  const emptyRow = document.getElementById('queueEmpty');
  const search = document.getElementById('queueSearch');
  const tabs = Array.from(document.querySelectorAll('.filter-tab'));
  const defBody = document.getElementById('defBody');
  const activityList = document.getElementById('activityList');
  const dialog = document.getElementById('review-dialog');
  const remarks = document.getElementById('reviewRemarks');
  const checks = Array.from(dialog.querySelectorAll('input[data-check]'));
  const toastFn = (msg) => (typeof window.showToast === 'function' ? window.showToast(msg) : null);
  const canSign = document.body.dataset.clearanceSigningOpen === '1';
  const signingMessage = document.body.dataset.clearanceSigningMessage || 'Signing is currently closed.';

  const STATUS = {
    pending:  { label: 'Pending',  cls: 'waiting' },
    approved: { label: 'Approved', cls: 'success' },
    returned: { label: 'Returned', cls: 'returned' },
  };

  let activeFilter = 'all';
  let current = null;

  if (!canSign) {
    ['approveBtn', 'returnBtn', 'deficiencyBtn'].forEach((id) => {
      document.getElementById(id).disabled = true;
    });
    document.querySelector('#defForm button[type="submit"]').disabled = true;
  }

  const formatDate = () => new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  const formatTime = () => new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });

  function renderRow(row) {
    const s = STATUS[row.dataset.status];
    const pill = row.querySelector('.mini-status');
    pill.className = 'mini-status ' + s.cls;
    pill.textContent = s.label;
    row.querySelector('.review-btn').textContent = row.dataset.status === 'pending' ? 'Review' : 'View';
  }

  function renderDeficiency(row) {
    const open = row.dataset.open === '1';
    const pill = row.querySelector('.mini-status');
    pill.className = 'mini-status ' + (open ? 'returned' : 'success');
    pill.textContent = open ? 'Open' : 'Resolved';
    const btn = row.querySelector('.resolve-btn');
    btn.hidden = !open;
    btn.disabled = !canSign;
  }

  function recount() {
    const count = (s) => rows.filter((r) => r.dataset.status === s).length;
    const total = rows.length;
    const pending = count('pending');
    const approved = count('approved');
    const returned = count('returned');
    const openDef = Array.from(defBody.querySelectorAll('tr')).filter((r) => r.dataset.open === '1').length;

    document.querySelector('[data-stat="pending"]').textContent = pending;
    document.querySelector('[data-stat="approved"]').textContent = approved;
    document.querySelector('[data-stat="returned"]').textContent = returned;
    document.querySelector('[data-stat="deficiencies"]').textContent = openDef;

    document.querySelector('[data-count="all"]').textContent = total;
    document.querySelector('[data-count="pending"]').textContent = pending;
    document.querySelector('[data-count="returned"]').textContent = returned;
    document.querySelector('[data-count="approved"]').textContent = approved;

    const pct = total ? Math.round(((approved + returned) / total) * 100) : 0;
    document.getElementById('reviewOrb').style.setProperty('--progress', pct);
    document.getElementById('orbValue').textContent = pct + '%';

    // Rows are listed oldest first, so the first pending row is the oldest request.
    const oldest = rows.find((r) => r.dataset.status === 'pending');
    const next = document.getElementById('nextStep');
    next.querySelector('strong').textContent = oldest ? oldest.dataset.name : 'All caught up';
    next.querySelector('em').textContent = oldest ? '· submitted ' + oldest.dataset.submitted : '· no pending requests';
  }

  function applyFilter() {
    const q = search.value.trim().toLowerCase();
    let shown = 0;
    rows.forEach((row) => {
      const matchStatus = activeFilter === 'all' || row.dataset.status === activeFilter;
      const matchText = !q || (row.dataset.name + ' ' + row.dataset.id).toLowerCase().includes(q);
      const visible = matchStatus && matchText;
      row.hidden = !visible;
      if (visible) shown += 1;
    });
    emptyRow.hidden = shown !== 0;
  }

  function addActivity(text, kind) {
    const li = document.createElement('li');
    const dot = document.createElement('span');
    dot.className = 'activity-dot ' + kind;
    const wrap = document.createElement('div');
    const strong = document.createElement('strong');
    strong.textContent = text;
    const small = document.createElement('small');
    small.textContent = formatDate() + ' · ' + formatTime();
    wrap.append(strong, small);
    li.append(dot, wrap);
    activityList.prepend(li);
    while (activityList.children.length > 6) activityList.lastElementChild.remove();
  }

  function setStatus(row, status) {
    row.dataset.status = status;
    renderRow(row);
    recount();
    applyFilter();
  }

  function openReview(row) {
    current = row;
    const readonly = row.dataset.status !== 'pending' || !canSign;
    document.getElementById('review-title').textContent = row.dataset.name;
    document.getElementById('reviewMeta').textContent = row.dataset.id + ' · ' + row.dataset.program;

    const s = STATUS[row.dataset.status];
    const badge = document.getElementById('reviewStatus');
    badge.className = 'review-status ' + s.cls;
    badge.textContent = !canSign
      ? signingMessage
      : (readonly ? 'Already ' + s.label.toLowerCase() : 'Awaiting your review · submitted ' + row.dataset.submitted);

    const flags = row.dataset.flags.split('');
    checks.forEach((box, i) => {
      box.checked = flags[i] === '1';
      box.disabled = readonly;
    });
    remarks.value = row.dataset.remarks || '';
    remarks.disabled = readonly;
    remarks.classList.remove('invalid');
    dialog.classList.toggle('readonly', readonly);
    dialog.showModal();
  }

  function closeReview() { dialog.close(); current = null; }

  // Filter tabs and search
  tabs.forEach((tab) => tab.addEventListener('click', () => {
    tabs.forEach((t) => t.classList.remove('active'));
    tab.classList.add('active');
    activeFilter = tab.dataset.filter;
    applyFilter();
  }));
  search.addEventListener('input', applyFilter);

  // Review dialog
  body.addEventListener('click', (e) => {
    const btn = e.target.closest('.review-btn');
    if (btn) openReview(btn.closest('tr'));
  });
  dialog.querySelectorAll('[data-close-review]').forEach((b) => b.addEventListener('click', closeReview));
  dialog.addEventListener('click', (e) => { if (e.target === dialog) closeReview(); });

  document.getElementById('approveBtn').addEventListener('click', () => {
    if (!current) return;
    if (!canSign) { toastFn(signingMessage); return; }
    if (!checks.every((box) => box.checked)) {
      toastFn('All requirements must be met to approve. Return the request or record a deficiency.');
      return;
    }
    const name = current.dataset.name;
    current.dataset.flags = checks.map(() => '1').join('');
    current.dataset.remarks = '';
    setStatus(current, 'approved');
    addActivity('Approved ' + name, 'ok');
    toastFn('Approved ' + name + '. The student can see this immediately.');
    closeReview();
  });

  document.getElementById('returnBtn').addEventListener('click', () => {
    if (!current) return;
    if (!canSign) { toastFn(signingMessage); return; }
    const text = remarks.value.trim();
    if (!text) {
      remarks.classList.add('invalid');
      remarks.focus();
      toastFn('Add remarks so the student knows what to fix.');
      return;
    }
    const name = current.dataset.name;
    current.dataset.remarks = text;
    current.dataset.flags = checks.map((box) => (box.checked ? '1' : '0')).join('');
    setStatus(current, 'returned');
    addActivity('Returned ' + name, 'warn');
    toastFn('Returned ' + name + ' with remarks.');
    closeReview();
  });
  remarks.addEventListener('input', () => remarks.classList.remove('invalid'));

  document.getElementById('deficiencyBtn').addEventListener('click', () => {
    if (!current) return;
    if (!canSign) { toastFn(signingMessage); return; }
    const name = current.dataset.name;
    closeReview();
    document.getElementById('defStudent').value = name;
    document.getElementById('record').scrollIntoView({ behavior: 'smooth', block: 'center' });
    document.getElementById('defDesc').focus({ preventScroll: true });
  });

  // Deficiencies
  Array.from(defBody.querySelectorAll('tr')).forEach(renderDeficiency);

  defBody.addEventListener('click', (e) => {
    const btn = e.target.closest('.resolve-btn');
    if (!btn) return;
    if (!canSign) { toastFn(signingMessage); return; }
    const row = btn.closest('tr');
    row.dataset.open = '0';
    renderDeficiency(row);
    recount();
    addActivity('Resolved deficiency for ' + row.children[0].textContent, 'ok');
    toastFn('Deficiency marked as resolved.');
  });

  document.getElementById('defForm').addEventListener('submit', (e) => {
    e.preventDefault();
    if (!canSign) { toastFn(signingMessage); return; }
    const student = document.getElementById('defStudent');
    const type = document.getElementById('defType');
    const desc = document.getElementById('defDesc');
    if (!student.value) { student.focus(); toastFn('Select a student first.'); return; }
    if (!desc.value.trim()) { desc.focus(); toastFn('Describe the deficiency.'); return; }

    const tr = document.createElement('tr');
    tr.dataset.open = '1';
    [student.value, type.value, desc.value.trim(), formatDate()].forEach((value, i) => {
      const td = document.createElement('td');
      if (i === 2) td.className = 'wrap-cell';
      td.textContent = value;
      tr.appendChild(td);
    });
    const statusTd = document.createElement('td');
    const pill = document.createElement('span');
    pill.className = 'mini-status';
    statusTd.appendChild(pill);
    const actionTd = document.createElement('td');
    actionTd.className = 'row-action';
    const resolve = document.createElement('button');
    resolve.type = 'button';
    resolve.className = 'btn btn-outline btn-sm resolve-btn';
    resolve.textContent = 'Resolve';
    actionTd.appendChild(resolve);
    tr.append(statusTd, actionTd);
    defBody.prepend(tr);
    renderDeficiency(tr);

    addActivity('Recorded deficiency for ' + student.value, 'warn');
    toastFn('Deficiency recorded for ' + student.value + '.');
    recount();
    e.target.reset();
  });

  rows.forEach(renderRow);
  recount();
  applyFilter();
})();

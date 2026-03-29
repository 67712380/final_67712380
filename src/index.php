<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Final Project 67712380</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --ink: #0f172a;
      --brand: #0f766e;
      --brand-soft: #ccfbf1;
      --surface: #ffffff;
      --line: #e2e8f0;
    }

    body {
      font-family: "Kanit", sans-serif;
      color: var(--ink);
    }

    .fade-up {
      animation: fadeUp 0.55s ease both;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 0.7rem;
      font-weight: 500;
      transition: all 0.2s ease;
      border: 1px solid transparent;
      cursor: pointer;
    }

    .btn:focus-visible {
      outline: none;
      box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.3);
    }

    .btn-primary {
      background: linear-gradient(135deg, #0f766e, #0e7490);
      color: #fff;
      box-shadow: 0 8px 20px rgba(15, 118, 110, 0.25);
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      filter: brightness(1.05);
    }

    .btn-edit {
      background: #f59e0b;
      color: #fff;
      box-shadow: 0 5px 12px rgba(245, 158, 11, 0.25);
    }

    .btn-edit:hover {
      background: #d97706;
      transform: translateY(-1px);
    }

    .btn-danger {
      background: #e11d48;
      color: #fff;
      box-shadow: 0 5px 12px rgba(225, 29, 72, 0.25);
    }

    .btn-danger:hover {
      background: #be123c;
      transform: translateY(-1px);
    }

    .btn-soft {
      background: #fff;
      color: #334155;
      border-color: #cbd5e1;
    }

    .btn-soft:hover {
      background: #f8fafc;
      border-color: #94a3b8;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(12px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-teal-50 to-cyan-100">
  <div class="fixed -top-20 -left-20 h-56 w-56 rounded-full bg-teal-200/60 blur-3xl"></div>
  <div class="fixed -bottom-24 -right-20 h-64 w-64 rounded-full bg-cyan-200/60 blur-3xl"></div>

  <main class="relative mx-auto max-w-7xl px-4 py-8 md:px-8 md:py-10">
    <section class="fade-up mb-6 rounded-3xl border border-[var(--line)] bg-[var(--surface)]/90 p-6 shadow-xl backdrop-blur md:p-8">
      <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <p class="inline-flex items-center rounded-full bg-[var(--brand-soft)] px-3 py-1 text-xs font-medium text-teal-800">Final 67712380</p>
          <h1 class="mt-3 text-3xl font-bold tracking-tight md:text-4xl">Member Management Dashboard</h1>
          <p class="mt-2 text-slate-600">Manage members with PHP PDO + AJAX</p>
        </div>
      </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1fr,1.4fr]">
      <div class="fade-up rounded-3xl border border-[var(--line)] bg-[var(--surface)] p-6 shadow-lg">
        <h2 class="text-xl font-semibold">Add Member</h2>
        <p class="mt-1 text-sm text-slate-500">Fill all fields before saving.</p>

        <form id="memberForm" class="mt-5 space-y-4">
          <label class="block">
            <span class="mb-1 block text-sm text-slate-600">Member ID</span>
            <input type="text" name="member_id" placeholder="e.g. 67712380" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 outline-none ring-teal-300 transition focus:ring" required>
          </label>
          <label class="block">
            <span class="mb-1 block text-sm text-slate-600">Full Name</span>
            <input type="text" name="fullname" placeholder="e.g. John Doe" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 outline-none ring-teal-300 transition focus:ring" required>
          </label>
          <label class="block">
            <span class="mb-1 block text-sm text-slate-600">Faculty</span>
            <input type="text" name="faculty" placeholder="e.g. Information Technology" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 outline-none ring-teal-300 transition focus:ring" required>
          </label>
          <button class="btn btn-primary w-full px-4 py-2.5" type="submit">Add Member</button>
        </form>
        <p id="message" class="mt-3 text-sm"></p>
      </div>

      <div class="fade-up rounded-3xl border border-[var(--line)] bg-[var(--surface)] p-6 shadow-lg">
        <div class="flex items-center justify-between">
          <h2 class="text-xl font-semibold">Members</h2>
          <button onclick="loadMembers()" class="btn btn-soft px-3 py-1.5 text-sm">Refresh</button>
        </div>

        <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200">
          <div class="max-h-[460px] overflow-auto">
            <table class="w-full text-sm">
              <thead class="sticky top-0 z-10 bg-slate-900 text-white">
                <tr>
                  <th class="p-3 text-left">ID</th>
                  <th class="p-3 text-left">Member ID</th>
                  <th class="p-3 text-left">Full Name</th>
                  <th class="p-3 text-left">Faculty</th>
                  <th class="p-3 text-left">Created</th>
                  <th class="p-3 text-left">Actions</th>
                </tr>
              </thead>
              <tbody id="memberTableBody" class="bg-white"></tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div id="editModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 p-4">
    <div class="mx-auto mt-16 w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
      <h3 class="text-xl font-semibold">Edit Member</h3>
      <form id="editForm" class="mt-4 space-y-3">
        <input type="hidden" name="id" id="edit_id">
        <input type="text" name="member_id" id="edit_member_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 outline-none ring-teal-300 transition focus:ring" required>
        <input type="text" name="fullname" id="edit_fullname" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 outline-none ring-teal-300 transition focus:ring" required>
        <input type="text" name="faculty" id="edit_faculty" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 outline-none ring-teal-300 transition focus:ring" required>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="closeEditModal()" class="btn btn-soft px-4 py-2">Cancel</button>
          <button type="submit" class="btn btn-primary px-4 py-2">Save Changes</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const memberForm = document.getElementById('memberForm');
    const editForm = document.getElementById('editForm');
    const message = document.getElementById('message');
    const tableBody = document.getElementById('memberTableBody');
    const editModal = document.getElementById('editModal');

    function showMessage(text, ok = true) {
      message.textContent = text;
      message.className = ok ? 'mt-3 text-sm text-emerald-700' : 'mt-3 text-sm text-red-600';
    }

    function escapeHtml(value) {
      return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
    }

    async function request(payload) {
      const res = await fetch('action/member_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams(payload)
      });
      return res.json();
    }

    function toEncoded(value) {
      return encodeURIComponent(String(value ?? ''));
    }

    async function loadMembers() {
      const result = await request({ action: 'list' });
      if (!result.success) {
        showMessage(result.message, false);
        return;
      }

      if (!result.data.length) {
        tableBody.innerHTML = '<tr><td colspan="6" class="p-6 text-center text-slate-500">No members found.</td></tr>';
        return;
      }

      tableBody.innerHTML = result.data.map(row => `
        <tr class="border-b border-slate-100 hover:bg-slate-50/70">
          <td class="p-3">${escapeHtml(row.id)}</td>
          <td class="p-3"><span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-700">${escapeHtml(row.member_id)}</span></td>
          <td class="p-3">${escapeHtml(row.fullname)}</td>
          <td class="p-3">${escapeHtml(row.faculty)}</td>
          <td class="p-3 text-slate-600">${escapeHtml(row.created_at ?? '-')}</td>
          <td class="space-x-1 p-3">
            <button class="btn btn-edit px-3 py-1" onclick="openEditModal(${row.id}, '${toEncoded(row.member_id)}', '${toEncoded(row.fullname)}', '${toEncoded(row.faculty)}')">Edit</button>
            <button class="btn btn-danger px-3 py-1" onclick="deleteMember(${row.id})">Delete</button>
          </td>
        </tr>
      `).join('');
    }

    memberForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = Object.fromEntries(new FormData(memberForm).entries());
      payload.action = 'insert';

      const result = await request(payload);
      showMessage(result.message, result.success);
      if (result.success) {
        memberForm.reset();
        loadMembers();
      }
    });

    function openEditModal(id, memberId, fullname, faculty) {
      document.getElementById('edit_id').value = id;
      document.getElementById('edit_member_id').value = decodeURIComponent(memberId);
      document.getElementById('edit_fullname').value = decodeURIComponent(fullname);
      document.getElementById('edit_faculty').value = decodeURIComponent(faculty);
      editModal.classList.remove('hidden');
    }

    function closeEditModal() {
      editModal.classList.add('hidden');
    }

    editForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = Object.fromEntries(new FormData(editForm).entries());
      payload.action = 'update';

      const result = await request(payload);
      showMessage(result.message, result.success);
      if (result.success) {
        closeEditModal();
        loadMembers();
      }
    });

    async function deleteMember(id) {
      if (!confirm('Confirm delete?')) return;
      const result = await request({ action: 'delete', id });
      showMessage(result.message, result.success);
      if (result.success) {
        loadMembers();
      }
    }

    loadMembers();
  </script>
</body>
</html>

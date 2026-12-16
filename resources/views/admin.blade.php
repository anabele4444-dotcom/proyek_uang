<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Admin - Catatan Keuangan</title>
<style>
  *{box-sizing:border-box}
  body{font-family:system-ui,sans-serif;background:#f3f4f6;margin:0;color:#111827}
  header{background:#111827;color:#fff;padding:12px 16px;display:flex;justify-content:space-between;align-items:center}
  header a{color:#fff;border:1px solid #fff;border-radius:6px;padding:5px 10px;text-decoration:none;font-size:13px}
  main{max-width:720px;margin:16px auto;padding:0 12px}
  .card{background:#fff;border-radius:12px;padding:16px;box-shadow:0 2px 10px rgba(0,0,0,.05)}
  table{width:100%;border-collapse:collapse;font-size:14px}
  th,td{text-align:left;padding:8px 6px;border-bottom:1px solid #f3f4f6}
  select{padding:5px;border-radius:6px;border:1px solid #d1d5db}
  .del{border:0;background:#fee2e2;color:#b91c1c;border-radius:6px;padding:5px 9px;cursor:pointer}
</style>
</head>
<body>
<header><b>Admin: kelola pengguna</b><a href="/">Kembali</a></header>
<main>
  <div class="card">
    <table>
      <thead><tr><th>Username</th><th>Role</th><th>Catatan</th><th></th></tr></thead>
      <tbody id="isi"></tbody>
    </table>
  </div>
</main>
<script>
  const CSRF = document.querySelector('meta[name=csrf-token]').content;
  const ME = {{ auth()->id() }};
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  async function api(url, method, body){
    const r = await fetch(url, {
      method: method || 'GET',
      headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
      body: body ? JSON.stringify(body) : undefined
    });
    const d = await r.json().catch(()=>({}));
    if (!r.ok) throw new Error(d.message || 'Gagal');
    return d;
  }

  async function muat(){
    const users = await api('/admin/users');
    document.getElementById('isi').innerHTML = users.map(u => {
      const diri = u.id === ME;
      return '<tr><td>' + esc(u.username) + (diri ? ' (kamu)' : '') + '</td>' +
        '<td><select ' + (diri ? 'disabled' : '') + ' onchange="ubahRole(' + u.id + ', this.value)">' +
        '<option value="user"' + (u.role === 'user' ? ' selected' : '') + '>user</option>' +
        '<option value="admin"' + (u.role === 'admin' ? ' selected' : '') + '>admin</option></select></td>' +
        '<td>' + u.cashflows_count + '</td>' +
        '<td>' + (diri ? '' : '<button class="del" onclick="hapus(' + u.id + ')">Hapus</button>') + '</td></tr>';
    }).join('');
  }

  async function ubahRole(id, role){
    try { await api('/admin/users/' + id + '/role', 'PUT', {role: role}); } catch(e) { alert(e.message); }
    muat();
  }

  async function hapus(id){
    if (!confirm('Hapus user ini beserta semua catatannya?')) return;
    try { await api('/admin/users/' + id, 'DELETE'); } catch(e) { alert(e.message); }
    muat();
  }

  muat();
</script>
</body>
</html>
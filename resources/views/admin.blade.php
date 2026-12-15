<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin · Catatan Keuangan</title>
  @include('partials.style')
</head>
<body>
<div class="wrap">
  <div class="row between"><h1>Kelola user</h1><a href="/">Kembali</a></div>
  <div class="card" id="list"></div>
  <div class="err" id="err"></div>
</div>
<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;
const ME = {{ auth()->id() }};
async function api(url, method='GET', body){
  const r = await fetch(url,{method,headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:body?JSON.stringify(body):undefined});
  const d = await r.json().catch(()=>({}));
  if(!r.ok) throw new Error(d.message || 'Gagal');
  return d;
}
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

async function muat(){
  const users = await api('/admin/users');
  document.getElementById('list').innerHTML = users.map(u => `
    <div class="hist">
      <div><b>${esc(u.username)}</b>${u.id===ME?' (kamu)':''}</div>
      <div class="row">
        <select data-role="${u.id}" ${u.id===ME?'disabled':''} style="width:auto;padding:8px">
          <option value="user" ${u.role==='user'?'selected':''}>user</option>
          <option value="admin" ${u.role==='admin'?'selected':''}>admin</option>
        </select>
        <button class="btn small" data-del="${u.id}" ${u.id===ME?'disabled':''}>Hapus</button>
      </div>
    </div>`).join('');
}
document.addEventListener('change', async e => {
  const id = e.target.dataset.role; if(!id) return;
  try { await api(`/admin/users/${id}/role`,'PUT',{role:e.target.value}); } catch(x){ document.getElementById('err').textContent = x.message; muat(); }
});
document.addEventListener('click', async e => {
  const id = e.target.dataset.del; if(!id) return;
  if(!confirm('Hapus user ini beserta semua catatannya?')) return;
  try { await api(`/admin/users/${id}`,'DELETE'); muat(); } catch(x){ document.getElementById('err').textContent = x.message; }
});
muat();
</script>
</body>
</html>

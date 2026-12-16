<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Catatan Keuangan - Masuk</title>
<style>
  *{box-sizing:border-box}
  body{font-family:system-ui,sans-serif;background:#f3f4f6;margin:0;display:flex;min-height:100vh;align-items:center;justify-content:center}
  .box{background:#fff;padding:28px;border-radius:12px;width:100%;max-width:360px;box-shadow:0 4px 20px rgba(0,0,0,.08)}
  h1{margin:0 0 16px;font-size:20px;text-align:center}
  .tabs{display:flex;margin-bottom:16px}
  .tabs button{flex:1;padding:10px;border:0;background:#e5e7eb;cursor:pointer;font-size:14px}
  .tabs button.on{background:#2563eb;color:#fff}
  input{width:100%;padding:10px;margin-bottom:10px;border:1px solid #d1d5db;border-radius:8px;font-size:14px}
  .go{width:100%;padding:11px;border:0;background:#2563eb;color:#fff;border-radius:8px;font-size:15px;cursor:pointer}
  #err{color:#dc2626;font-size:13px;margin-bottom:10px;min-height:16px}
</style>
</head>
<body>
<div class="box">
  <h1>Catatan Keuangan</h1>
  <div class="tabs">
    <button id="tMasuk" class="on" onclick="mode('login')">Masuk</button>
    <button id="tDaftar" onclick="mode('register')">Daftar</button>
  </div>
  <input id="u" placeholder="Username" autocomplete="username">
  <input id="p" type="password" placeholder="Password (min. 6 karakter)" autocomplete="current-password">
  <div id="err"></div>
  <button class="go" id="go" onclick="kirim()">Masuk</button>
</div>
<script>
  let m = 'login';
  const CSRF = document.querySelector('meta[name=csrf-token]').content;
  function mode(x){
    m = x;
    document.getElementById('tMasuk').className = x==='login' ? 'on' : '';
    document.getElementById('tDaftar').className = x==='register' ? 'on' : '';
    document.getElementById('go').textContent = x==='login' ? 'Masuk' : 'Daftar';
    document.getElementById('err').textContent = '';
  }
  async function kirim(){
    const err = document.getElementById('err');
    err.textContent = '';
    try {
      const r = await fetch('/' + m, {
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({username:document.getElementById('u').value, password:document.getElementById('p').value})
      });
      const d = await r.json().catch(()=>({}));
      if (!r.ok) {
        const first = d.errors ? Object.values(d.errors)[0][0] : null;
        err.textContent = first || d.message || 'Gagal';
        return;
      }
      location.href = '/';
    } catch(e) { err.textContent = 'Tidak bisa terhubung ke server'; }
  }
  document.addEventListener('keydown', e => { if (e.key === 'Enter') kirim(); });
</script>
</body>
</html>
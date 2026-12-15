<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>Masuk · Catatan Keuangan</title>
  <?php echo $__env->make('partials.style', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body>
<div class="wrap">
  <h1>Catatan Keuangan</h1>
  <div class="card">
    <div class="seg" style="grid-template-columns:1fr 1fr">
      <button class="on" data-t="income" id="tabMasuk">Masuk</button>
      <button data-t="income" id="tabDaftar">Daftar</button>
    </div>
    <label class="label mt" style="display:block">Username</label>
    <input id="username" autocomplete="username" maxlength="50">
    <label class="label mt" style="display:block">Password</label>
    <input id="password" type="password" autocomplete="current-password">
    <button class="btn on mt" style="width:100%" id="kirim">Masuk</button>
    <div class="err" id="err"></div>
  </div>
</div>
<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;
let mode = 'login';
const $ = id => document.getElementById(id);

function setMode(m){
  mode = m;
  $('tabMasuk').classList.toggle('on', m==='login');
  $('tabDaftar').classList.toggle('on', m==='register');
  $('kirim').textContent = m==='login' ? 'Masuk' : 'Buat akun';
  $('err').textContent = '';
}
$('tabMasuk').onclick = () => setMode('login');
$('tabDaftar').onclick = () => setMode('register');

$('kirim').onclick = async () => {
  $('err').textContent = '';
  const r = await fetch('/' + mode, {
    method:'POST',
    headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
    body: JSON.stringify({username:$('username').value.trim(), password:$('password').value})
  });
  const d = await r.json().catch(()=>({}));
  if (r.ok) { location.href = '/'; return; }
  $('err').textContent = d.errors ? Object.values(d.errors)[0][0] : (d.message || 'Gagal');
};
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel\tugas-pbweb\resources\views/login.blade.php ENDPATH**/ ?>
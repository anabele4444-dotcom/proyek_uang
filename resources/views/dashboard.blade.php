<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Catatan Keuangan</title>
<style>
  *{box-sizing:border-box}
  body{font-family:system-ui,sans-serif;background:#f3f4f6;margin:0;color:#111827}
  header{background:#2563eb;color:#fff;padding:12px 16px;display:flex;justify-content:space-between;align-items:center}
  header a,header button{color:#fff;background:none;border:1px solid #fff;border-radius:6px;padding:5px 10px;cursor:pointer;text-decoration:none;font-size:13px;margin-left:6px}
  main{max-width:720px;margin:16px auto;padding:0 12px}
  .card{background:#fff;border-radius:12px;padding:16px;margin-bottom:14px;box-shadow:0 2px 10px rgba(0,0,0,.05)}
  .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
  .stat small{color:#6b7280;display:block}
  .stat b{font-size:17px}
  .in{color:#16a34a}.out{color:#dc2626}
  input,select{padding:9px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;width:100%}
  .row{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px}
  .btn{padding:10px;border:0;border-radius:8px;color:#fff;background:#2563eb;cursor:pointer;width:100%;font-size:14px}
  .bar{background:#e5e7eb;border-radius:6px;height:8px;margin:3px 0 10px}
  .bar div{background:#2563eb;height:8px;border-radius:6px}
  .item{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f3f4f6;gap:8px}
  .item small{color:#6b7280;display:block}
  .item button{border:0;background:#e5e7eb;border-radius:6px;padding:4px 8px;cursor:pointer;margin-left:4px;font-size:12px}
  h3{margin:0 0 10px;font-size:15px}
  #msg{color:#dc2626;font-size:13px;min-height:16px;margin-bottom:6px}
</style>
</head>
<body>
<header>
  <b>Halo, {{ auth()->user()->username }}</b>
  <div>
    @if(auth()->user()->role === 'admin')<a href="/admin">Admin</a>@endif
    <button onclick="keluar()">Keluar</button>
  </div>
</header>
<main>
  <div class="card">
    <input type="month" id="bulan" onchange="muat()">
  </div>

  <div class="card grid">
    <div class="stat"><small>Masuk</small><b class="in" id="masuk">-</b></div>
    <div class="stat"><small>Keluar</small><b class="out" id="keluar">-</b></div>
    <div class="stat"><small>Saldo bulan ini</small><b id="saldo">-</b></div>
  </div>
  <div class="card stat"><small>Saldo total (semua bulan)</small><b id="saldoTotal">-</b></div>

  <div class="card">
    <h3>Catat transaksi</h3>
    <div id="msg"></div>
    <div class="row">
      <select id="status" onchange="isiKategori()">
        <option value="outcome">Pengeluaran</option>
        <option value="income">Pemasukan</option>
      </select>
      <select id="kategori"></select>
    </div>
    <div class="row">
      <input id="total" type="number" min="1" placeholder="Jumlah (Rp)">
      <input id="catatan" maxlength="100" placeholder="Catatan (opsional)">
    </div>
    <button class="btn" onclick="simpan()">Simpan</button>
  </div>

  <div class="card">
    <h3>Pengeluaran per kategori</h3>
    <div id="kat"></div>
  </div>

  <div class="card">
    <h3>Riwayat</h3>
    <div id="riwayat"></div>
  </div>
</main>

<script>
  const CSRF = document.querySelector('meta[name=csrf-token]').content;
  const KAT = @json(\App\Models\Cashflow::KATEGORI);
  const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  async function api(url, method, body){
    const r = await fetch(url, {
      method: method || 'GET',
      headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
      body: body ? JSON.stringify(body) : undefined
    });
    const d = await r.json().catch(()=>({}));
    if (!r.ok) {
      const first = d.errors ? Object.values(d.errors)[0][0] : null;
      throw new Error(first || d.message || 'Gagal');
    }
    return d;
  }

  function isiKategori(){
    const s = document.getElementById('status').value;
    document.getElementById('kategori').innerHTML = KAT[s].map(k => '<option>' + esc(k) + '</option>').join('');
  }

  async function muat(){
    const [t, b] = document.getElementById('bulan').value.split('-');
    const d = await api('/data?bulan=' + b + '&tahun=' + t);
    document.getElementById('masuk').textContent = rp(d.masuk);
    document.getElementById('keluar').textContent = rp(d.keluar);
    document.getElementById('saldo').textContent = rp(d.saldo);
    document.getElementById('saldoTotal').textContent = rp(d.saldo_total);

    document.getElementById('kat').innerHTML = d.per_kategori.length
      ? d.per_kategori.map(k =>
          '<div><span>' + esc(k.kategori) + '</span> <small>' + rp(k.jumlah) + ' (' + k.persen + '%)</small>' +
          '<div class="bar"><div style="width:' + k.persen + '%"></div></div></div>').join('')
      : '<small>Belum ada pengeluaran bulan ini.</small>';

    document.getElementById('riwayat').innerHTML = d.riwayat.length
      ? d.riwayat.map(c =>
          '<div class="item"><div><b>' + esc(c.kategori) + '</b><small>' + esc(c.tanggal) + (c.catatan ? ' - ' + esc(c.catatan) : '') + '</small></div>' +
          '<div><span class="' + (c.status === 'income' ? 'in' : 'out') + '">' + (c.status === 'income' ? '+' : '-') + rp(c.total) + '</span>' +
          '<button onclick=\'ubah(' + JSON.stringify(c).replace(/'/g, '&#39;') + ')\'>Edit</button>' +
          '<button onclick="hapus(' + c.id + ')">Hapus</button></div></div>').join('')
      : '<small>Belum ada catatan bulan ini.</small>';
  }

  async function simpan(){
    const msg = document.getElementById('msg');
    msg.textContent = '';
    try {
      await api('/cashflow', 'POST', {
        status: document.getElementById('status').value,
        kategori: document.getElementById('kategori').value,
        total: document.getElementById('total').value,
        catatan: document.getElementById('catatan').value || null
      });
      document.getElementById('total').value = '';
      document.getElementById('catatan').value = '';
      muat();
    } catch(e) { msg.textContent = e.message; }
  }

  async function ubah(c){
    const total = prompt('Jumlah baru (Rp):', c.total);
    if (total === null) return;
    const catatan = prompt('Catatan:', c.catatan || '');
    if (catatan === null) return;
    try {
      await api('/cashflow/' + c.id, 'PUT', {kategori: c.kategori, total: total, catatan: catatan || null, tanggal: c.tanggal});
      muat();
    } catch(e) { alert(e.message); }
  }

  async function hapus(id){
    if (!confirm('Hapus catatan ini?')) return;
    try { await api('/cashflow/' + id, 'DELETE'); muat(); } catch(e) { alert(e.message); }
  }

  async function keluar(){
    await api('/logout', 'POST');
    location.href = '/login';
  }

  const now = new Date();
  document.getElementById('bulan').value = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');
  isiKategori();
  muat();
</script>
</body>
</html>
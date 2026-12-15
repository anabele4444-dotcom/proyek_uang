<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>Catatan Keuangan</title>
  <?php echo $__env->make('partials.style', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body>
<div class="wrap" id="app">

  
  <div class="row between">
    <h1>Catatan Keuangan</h1>
    <div class="row">
      <?php if(auth()->user()->role === 'admin'): ?><a class="btn small" href="/admin">Admin</a><?php endif; ?>
      <button class="btn small" id="btnKeluar">Keluar (<?php echo e(auth()->user()->username); ?>)</button>
    </div>
  </div>

  
  <div class="row between mt">
    <div class="row" id="tabsBuku"></div>
    <div class="row">
      <button class="btn small" id="btnUbah">Ubah</button>
      <button class="btn small" id="btnSembunyi">Sembunyikan</button>
    </div>
  </div>

  
  <div class="card">
    <div class="row between">
      <button class="btn" id="prev" aria-label="Bulan sebelumnya">‹</button>
      <b id="judulBulan"></b>
      <button class="btn" id="next" aria-label="Bulan berikutnya">›</button>
    </div>
    <div class="label mt">SELISIH BULAN INI</div>
    <div class="big" id="selisih">Rp 0</div>
    <div class="row">
      <div class="box in"><span class="label" style="color:inherit">MASUK</span><b id="masuk">Rp 0</b></div>
      <div class="box out"><span class="label" style="color:inherit">KELUAR</span><b id="keluar">Rp 0</b></div>
    </div>
    <div class="row between mt label"><span id="labelSaldo">Saldo seluruh catatan</span><b class="mono" id="saldo">Rp 0</b></div>
  </div>

  
  <div class="card">
    <div class="label">PENGELUARAN PER KATEGORI</div>
    <div id="persen" class="mt"></div>
  </div>

  
  <div class="card">
    <div class="label">CATAT TRANSAKSI</div>
    <div class="seg mt" id="tipe">
      <button data-t="outcome" class="on">Pengeluaran</button>
      <button data-t="income">Pemasukan</button>
      <button data-t="transfer">Pindah</button>
    </div>

    <label class="label mt" style="display:block" for="jumlah">Jumlah</label>
    <input id="jumlah" class="amount" type="number" inputmode="numeric" min="0" placeholder="Rp 0">
    <div class="row mt2">
      <button class="chip mono" data-add="5000">+5rb</button>
      <button class="chip mono" data-add="10000">+10rb</button>
      <button class="chip mono" data-add="50000">+50rb</button>
      <button class="chip mono" data-add="100000">+100rb</button>
      <button class="chip mono" data-add="0">Kosongkan</button>
    </div>

    <div id="blokKategori">
      <label class="label mt" style="display:block">Kategori</label>
      <div class="row mt2" id="chipKategori"></div>
    </div>
    <div id="blokTujuan" hidden>
      <label class="label mt" style="display:block" for="tujuan">Pindah ke buku</label>
      <select id="tujuan"></select>
    </div>

    <div class="row mt" style="align-items:flex-start">
      <div style="flex:1;min-width:150px">
        <label class="label" style="display:block" for="tanggal">Tanggal</label>
        <input id="tanggal" type="date">
      </div>
      <div style="flex:1;min-width:150px">
        <label class="label" style="display:block" for="catatan">Catatan</label>
        <input id="catatan" maxlength="100" placeholder="Opsional">
      </div>
    </div>
    <button class="btn on mt" style="width:100%" id="simpan">Simpan</button>
    <div class="err" id="err"></div>
  </div>

  
  <div class="card">
    <div class="label">RIWAYAT BULAN INI</div>
    <div id="riwayat" class="mt"></div>
  </div>

  <div class="row mt" style="justify-content:center">
    <button class="btn small" id="btnCsv">Unduh CSV</button>
  </div>
</div>


<dialog id="dlgEdit">
  <div class="label">EDIT CATATAN</div>
  <label class="label mt" style="display:block">Jumlah</label>
  <input id="eTotal" class="amount" type="number" min="0">
  <label class="label mt" style="display:block">Kategori</label>
  <select id="eKategori"></select>
  <label class="label mt" style="display:block">Tanggal</label>
  <input id="eTanggal" type="date">
  <label class="label mt" style="display:block">Catatan</label>
  <input id="eCatatan" maxlength="100">
  <div class="err" id="eErr"></div>
  <div class="row mt" style="justify-content:flex-end">
    <button class="btn" id="eBatal">Batal</button>
    <button class="btn on" id="eSimpan">Simpan perubahan</button>
  </div>
</dialog>

<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;
const $ = id => document.getElementById(id);
const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const rp = n => (n<0?'-':'') + 'Rp ' + Math.abs(Number(n)).toLocaleString('id-ID');
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const hariIni = () => { const d = new Date(); d.setMinutes(d.getMinutes()-d.getTimezoneOffset()); return d.toISOString().slice(0,10); };

const S = { buku:[], kategori:[], bukuId:null, bulan:new Date().getMonth()+1, tahun:new Date().getFullYear(),
            tipe:'outcome', kat:null, items:[], editId:null };

async function api(url, method='GET', body){
  const r = await fetch(url, { method,
    headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
    body: body ? JSON.stringify(body) : undefined });
  const d = await r.json().catch(()=>({}));
  if (r.status === 401 || r.status === 419) { location.href = '/login'; throw new Error('Sesi habis'); }
  if (!r.ok) throw new Error(d.errors ? Object.values(d.errors)[0][0] : (d.message || 'Terjadi kesalahan'));
  return d;
}

/* ---------- Muat data ---------- */
async function init(){
  [S.buku, S.kategori] = await Promise.all([api('/buku'), api('/kategori')]);
  S.bukuId = S.buku[0]?.id ?? null;
  $('tanggal').value = hariIni();
  renderBuku(); renderKategori(); await refresh();
}

async function refresh(){
  const q = `buku_id=${S.bukuId}&bulan=${S.bulan}&tahun=${S.tahun}`;
  const [sum, items] = await Promise.all([api('/summary?'+q), api('/cashflow?'+q)]);
  S.items = items;
  $('judulBulan').textContent = `${BULAN[S.bulan-1]} ${S.tahun}`;
  $('selisih').textContent = rp(sum.selisih);
  $('masuk').textContent = rp(sum.masuk);
  $('keluar').textContent = rp(sum.keluar);
  $('saldo').textContent = rp(sum.saldo);
  $('labelSaldo').textContent = `Saldo seluruh catatan ${namaBuku()}`;

  $('persen').innerHTML = sum.per_kategori.length ? sum.per_kategori.map(k => `
    <div class="mt2" style="margin-bottom:12px">
      <div class="row between"><span>${esc(k.kategori)}</span><span class="mono">${k.persen}% · ${rp(k.jumlah)}</span></div>
      <div class="bar"><i style="width:${k.persen}%"></i></div></div>`).join('')
    : '<div class="empty">Belum ada pengeluaran bulan ini.</div>';

  renderRiwayat();
}

const namaBuku = () => S.buku.find(b => b.id === S.bukuId)?.nama ?? '';

/* ---------- Render ---------- */
function renderBuku(){
  $('tabsBuku').innerHTML = S.buku.map(b =>
    `<button class="btn ${b.id===S.bukuId?'on':''}" data-buku="${b.id}">${esc(b.nama)}</button>`).join('')
    + `<button class="btn dashed" id="btnBukuBaru">+ Buku</button>`;
  $('tujuan').innerHTML = S.buku.filter(b => b.id !== S.bukuId)
    .map(b => `<option value="${b.id}">${esc(b.nama)}</option>`).join('');
}

function renderKategori(){
  const daftar = S.kategori.filter(k => k.tipe === S.tipe);
  if (!daftar.find(k => k.nama === S.kat)) S.kat = daftar[0]?.nama ?? null;
  $('chipKategori').innerHTML = daftar.map(k =>
    `<button class="chip ${k.nama===S.kat?'on':''}" data-kat="${esc(k.nama)}">${esc(k.nama)}</button>`).join('')
    + `<button class="chip dashed" id="btnKatBaru">+ Kategori</button>`;
  $('blokKategori').hidden = S.tipe === 'transfer';
  $('blokTujuan').hidden = S.tipe !== 'transfer';
}

function renderRiwayat(){
  $('riwayat').innerHTML = S.items.length ? S.items.map(i => `
    <div class="hist">
      <div>
        <div><b>${i.is_transfer ? 'Pindah' : esc(i.kategori)}</b> <span class="label">${i.tanggal.slice(8)}/${i.tanggal.slice(5,7)}</span></div>
        <div class="label">${esc(i.catatan || '')}</div>
      </div>
      <div style="text-align:right">
        <div class="mono ${i.status==='income'?'in-t':'out-t'}">${i.status==='income'?'+':'-'}${rp(i.total)}</div>
        <div class="row mt2" style="justify-content:flex-end">
          ${i.is_transfer ? '' : `<button class="btn small" data-edit="${i.id}">Edit</button>`}
          <button class="btn small" data-hapus="${i.id}">Hapus</button>
        </div>
      </div>
    </div>`).join('')
    : `<div class="empty">Belum ada catatan di buku ${esc(namaBuku())}. Isi form di atas.</div>`;
}

/* ---------- Event ---------- */
document.addEventListener('click', async e => {
  const t = e.target.closest('button'); if (!t) return;
  try {
    if (t.dataset.buku) { S.bukuId = +t.dataset.buku; renderBuku(); await refresh(); }
    else if (t.id === 'btnBukuBaru') {
      const nama = prompt('Nama buku baru (contoh: Dompet)'); if (!nama) return;
      const b = await api('/buku','POST',{nama}); S.buku.push(b); S.bukuId = b.id; renderBuku(); await refresh();
    }
    else if (t.id === 'btnUbah') {
      const aksi = prompt(`Buku "${namaBuku()}"\nKetik nama baru untuk mengganti nama,\natau ketik HAPUS untuk menghapus buku beserta isinya.`);
      if (!aksi) return;
      if (aksi === 'HAPUS') { await api('/buku/'+S.bukuId,'DELETE'); S.buku = S.buku.filter(b=>b.id!==S.bukuId); S.bukuId = S.buku[0].id; }
      else { const b = await api('/buku/'+S.bukuId,'PUT',{nama:aksi}); S.buku.find(x=>x.id===b.id).nama = b.nama; }
      renderBuku(); await refresh();
    }
    else if (t.id === 'btnSembunyi') { $('app').classList.toggle('hide'); }
    else if (t.id === 'prev' || t.id === 'next') {
      S.bulan += t.id === 'next' ? 1 : -1;
      if (S.bulan < 1) { S.bulan = 12; S.tahun--; } if (S.bulan > 12) { S.bulan = 1; S.tahun++; }
      await refresh();
    }
    else if (t.dataset.t && t.closest('#tipe')) {
      S.tipe = t.dataset.t;
      document.querySelectorAll('#tipe button').forEach(b => b.classList.toggle('on', b === t));
      renderKategori();
    }
    else if (t.dataset.add !== undefined) {
      const add = +t.dataset.add; $('jumlah').value = add === 0 ? '' : (+$('jumlah').value || 0) + add;
    }
    else if (t.dataset.kat) { S.kat = t.dataset.kat; renderKategori(); }
    else if (t.id === 'btnKatBaru') {
      const nama = prompt('Nama kategori baru'); if (!nama) return;
      S.kategori.push(await api('/kategori','POST',{tipe:S.tipe,nama})); S.kat = nama; renderKategori();
    }
    else if (t.id === 'simpan') await simpan();
    else if (t.dataset.hapus) {
      if (!confirm('Hapus catatan ini?')) return;
      await api('/cashflow/'+t.dataset.hapus,'DELETE'); await refresh();
    }
    else if (t.dataset.edit) bukaEdit(+t.dataset.edit);
    else if (t.id === 'eBatal') $('dlgEdit').close();
    else if (t.id === 'eSimpan') await simpanEdit();
    else if (t.id === 'btnCsv') unduhCsv();
    else if (t.id === 'btnKeluar') { await api('/logout','POST'); location.href = '/login'; }
  } catch (x) { $('err').textContent = x.message; }
});

async function simpan(){
  $('err').textContent = '';
  const body = { status:S.tipe, buku_id:S.bukuId, total:+$('jumlah').value,
                 tanggal:$('tanggal').value || null, catatan:$('catatan').value || null };
  if (S.tipe === 'transfer') body.buku_tujuan_id = +$('tujuan').value || null; else body.kategori = S.kat;
  await api('/cashflow','POST',body);
  $('jumlah').value = ''; $('catatan').value = '';
  await refresh();
}

/* ---------- Edit ---------- */
function bukaEdit(id){
  const i = S.items.find(x => x.id === id); S.editId = id;
  $('eTotal').value = i.total; $('eTanggal').value = i.tanggal; $('eCatatan').value = i.catatan || ''; $('eErr').textContent = '';
  $('eKategori').innerHTML = S.kategori.filter(k => k.tipe === i.status)
    .map(k => `<option ${k.nama===i.kategori?'selected':''}>${esc(k.nama)}</option>`).join('');
  if (![...$('eKategori').options].some(o => o.value === i.kategori)) {
    $('eKategori').insertAdjacentHTML('afterbegin', `<option selected>${esc(i.kategori)}</option>`);
  }
  $('dlgEdit').showModal();
}
async function simpanEdit(){
  try {
    await api('/cashflow/'+S.editId,'PUT',{ total:+$('eTotal').value, kategori:$('eKategori').value,
      tanggal:$('eTanggal').value, catatan:$('eCatatan').value || null });
    $('dlgEdit').close(); await refresh();
  } catch (x) { $('eErr').textContent = x.message; }
}

/* ---------- CSV ---------- */
function unduhCsv(){
  const baris = [['Tanggal','Jenis','Kategori','Jumlah','Catatan'],
    ...S.items.map(i => [i.tanggal, i.status==='income'?'Masuk':'Keluar', i.kategori, i.total, i.catatan||''])];
  const csv = baris.map(r => r.map(c => `"${String(c).replace(/"/g,'""')}"`).join(',')).join('\n');
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob([csv], {type:'text/csv'}));
  a.download = `${namaBuku()}-${S.tahun}-${String(S.bulan).padStart(2,'0')}.csv`; a.click();
}

init().catch(x => { $('err').textContent = x.message; });
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel\tugas-pbweb\resources\views/dashboard.blade.php ENDPATH**/ ?>
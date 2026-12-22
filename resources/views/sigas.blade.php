<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SIGAS 3 KG – Cek stok gas sebelum berangkat</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;900&family=Archivo:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
:root{--bg:#dde5dc;--ink:#13211a;--soft:#4c5f54;--line:#b7c4b9;--card:#f3f6f1;--hijau:#1f8a4c;--kuning:#f0b323;--merah:#c8312b}
*{box-sizing:border-box;margin:0}
body{font:16px/1.5 Archivo,system-ui,sans-serif;background:var(--bg);color:var(--ink)}
button,input{font:inherit;color:inherit}
:focus-visible{outline:3px solid var(--ink);outline-offset:2px}
header{background:var(--hijau);color:#fff;padding:14px 18px;display:flex;align-items:center;gap:12px;position:sticky;top:0;z-index:1000;border-bottom:6px solid var(--ink)}
.logo{width:34px;height:44px;background:#fff;border-radius:10px 10px 6px 6px;position:relative;flex:none}
.logo:before{content:"";position:absolute;left:10px;top:-6px;width:14px;height:8px;background:#fff;border-radius:3px 3px 0 0}
.logo:after{content:"3";position:absolute;inset:12px 0 0;text-align:center;font:900 22px 'Big Shoulders Display';color:var(--hijau)}
h1{font:900 30px/1 'Big Shoulders Display';letter-spacing:.5px}
header small{display:block;font-size:13px;opacity:.9}
header button{margin-left:auto;background:none;border:2px solid #fff;color:#fff;border-radius:6px;padding:6px 12px;cursor:pointer}
main{display:grid;gap:16px;padding:16px;max-width:1100px;margin:auto}
@media(min-width:860px){main{grid-template-columns:420px 1fr;align-items:start}#map{position:sticky;top:96px;height:calc(100vh - 120px)!important}}
.tools{display:grid;gap:10px}
.search{width:100%;padding:12px 14px;border:2px solid var(--ink);border-radius:6px;background:#fff}
.chips{display:flex;gap:8px;flex-wrap:wrap}
.chips button{border:2px solid var(--ink);background:transparent;border-radius:99px;padding:4px 14px;cursor:pointer}
.chips button[aria-pressed=true]{background:var(--ink);color:#fff}
#list{display:grid;gap:12px;margin-top:4px}
.item{background:var(--card);border:2px solid var(--ink);border-radius:4px 14px 4px 14px;padding:14px 14px 12px 22px;position:relative;cursor:pointer}
.item:before{content:"";position:absolute;left:0;top:0;bottom:0;width:10px;background:var(--c)}
.item.t{--c:var(--hijau)}.item.b{--c:var(--kuning)}.item.h{--c:var(--merah)}
.item h2{font:700 22px/1.1 'Big Shoulders Display';padding-right:92px}
.item p{color:var(--soft);font-size:14px}
.stamp{position:absolute;right:12px;top:12px;transform:rotate(4deg);border:2px solid var(--c);color:var(--c);font:900 16px 'Big Shoulders Display';padding:1px 9px;border-radius:4px;background:#fff}
.item.b .stamp{color:#7a5600}
.age{font-size:13px;margin-top:6px}.age.lama{color:var(--merah);font-weight:600}
.kirim,.edit{display:flex;gap:6px;margin-top:10px;padding-top:10px;border-top:1px dashed var(--line)}
.tambah{display:flex;gap:6px;flex:1;min-width:0}
.kirim input,.tambah input{flex:1;min-width:0;padding:6px 10px;border:2px solid var(--ink);border-radius:6px;background:#fff}
.kirim button,.tambah button,.habis{flex:none;border:2px solid var(--ink);background:#fff;border-radius:6px;padding:6px 12px;cursor:pointer}
.kirim button,.tambah button{background:var(--hijau);color:#fff}
#map{height:320px;border:2px solid var(--ink);border-radius:4px 14px 4px 14px;z-index:0}
.pin{width:22px;height:22px;border-radius:50%;border:3px solid var(--ink);background:var(--c)}
dialog{border:2px solid var(--ink);border-radius:6px;padding:20px;width:min(360px,92vw);margin:auto;background:var(--card)}
dialog::backdrop{background:#13211a99}
dialog form{display:grid;gap:10px}
dialog input{padding:10px;border:2px solid var(--ink);border-radius:6px;background:#fff}
dialog .go{background:var(--hijau);color:#fff;border:2px solid var(--ink);border-radius:6px;padding:10px;cursor:pointer;font-weight:600}
.err{color:var(--merah);font-size:14px;min-height:20px}
.note{font-size:13px;color:var(--soft);padding:4px 2px 24px}
.kosong{padding:20px;border:2px dashed var(--soft);border-radius:8px;text-align:center}
</style>
</head>
<body>
<header>
  <div class="logo" aria-hidden="true"></div>
  <div><h1>SIGAS 3 KG</h1><small>Cek stok gas sebelum berangkat</small></div>
  <button id="btnAuth">Masuk</button>
</header>

<main>
  <section>
    <div class="tools">
      <input class="search" id="q" type="search" placeholder="Cari nama pangkalan atau kecamatan" aria-label="Cari penjual">
      <div class="chips" id="chips">
        <button aria-pressed="true" data-s="">Semua</button>
        <button aria-pressed="false" data-s="tersedia">Tersedia</button>
        <button aria-pressed="false" data-s="terbatas">Terbatas</button>
        <button aria-pressed="false" data-s="habis">Habis</button>
      </div>
    </div>
    <div id="list" aria-live="polite"></div>
    <p class="note">Status dihitung dari stok yang dicatat penjual dan pengantar. Lihat waktu pembaruan sebelum berangkat.</p>
  </section>
  <div id="map" role="img" aria-label="Peta lokasi penjual"></div>
</main>

<dialog id="dlg">
  <form id="frm">
    <h2 style="font:900 26px 'Big Shoulders Display'">Masuk</h2>
    <input name="email" type="email" placeholder="Email" required autocomplete="username">
    <input name="password" type="password" placeholder="Kata sandi" required autocomplete="current-password">
    <div class="err" id="err"></div>
    <button class="go">Masuk</button>
    <button type="button" id="tutup" style="background:none;border:0;cursor:pointer;color:var(--soft)">Batal</button>
  </form>
</dialog>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const $ = s => document.querySelector(s);
let csrf = document.querySelector('meta[name=csrf-token]').content;
const NAMA = {tersedia:'TERSEDIA', terbatas:'TERBATAS', habis:'HABIS'};
const KLS = {tersedia:'t', terbatas:'b', habis:'h'};
const WARNA = {tersedia:'#1f8a4c', terbatas:'#f0b323', habis:'#c8312b'};
let user = null, status = '', data = [];

const map = L.map('map').setView([-5.16, 119.43], 12);
// Ganti URL tile ini jika memakai Google Maps/Mapbox + MAP_API_KEY
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution: '© OpenStreetMap'}).addTo(map);
const layer = L.layerGroup().addTo(map);

async function api(url, method = 'GET', body) {
  const r = await fetch(url, {method, headers: {'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':csrf}, body: body && JSON.stringify(body)});
  if (!r.ok) throw new Error((await r.json().catch(()=>({}))).message || 'Terjadi kesalahan');
  return r.status === 204 ? null : r.json();
}
function ago(iso) {
  if (!iso) return {t:'Belum pernah diperbarui', lama:true};
  const m = Math.round((Date.now() - new Date(iso)) / 60000);
  const t = m < 1 ? 'baru saja' : m < 60 ? m + ' menit lalu' : m < 1440 ? Math.floor(m/60) + ' jam lalu' : Math.floor(m/1440) + ' hari lalu';
  return {t: 'Diperbarui ' + t, lama: m > 240};
}
const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));

function render() {
  layer.clearLayers();
  $('#list').innerHTML = data.length ? data.map(s => {
    const a = ago(s.stock_updated_at);
    const antar = user && ['pengantar','admin'].includes(user.role);
    const boleh = user && (user.role === 'admin' || user.id === s.user_id);
    L.marker([s.lat, s.lng], {icon: L.divIcon({className:'', html:`<div class="pin" style="--c:${WARNA[s.status]}"></div>`, iconSize:[22,22]})})
      .addTo(layer).bindPopup(`<b>${esc(s.name)}</b><br>${NAMA[s.status]}`);
    return `<article class="item ${KLS[s.status]}" data-lat="${s.lat}" data-lng="${s.lng}">
      <h2>${esc(s.name)}</h2><span class="stamp">${NAMA[s.status]}</span>
      <p>${esc(s.address)}, ${esc(s.area)}</p>
      <div class="age ${a.lama ? 'lama' : ''}">${a.t}${s.stock > 0 ? ' · stok ' + s.stock + ' tabung' : ''}</div>
      ${antar ? `<form class="kirim" data-id="${s.id}"><input type="number" min="1" max="500" placeholder="Jumlah tabung masuk" required aria-label="Jumlah tabung masuk"><button>Catat kirim</button></form>` : ''}
      ${boleh ? `<div class="edit"><form class="tambah" data-id="${s.id}"><input type="number" min="1" max="500" placeholder="Stok masuk" required aria-label="Stok masuk"><button>Tambah</button></form><button type="button" class="habis" data-id="${s.id}">Tandai habis</button></div>` : ''}
    </article>`;
  }).join('') : '<div class="kosong">Tidak ada penjual yang cocok. Coba kata kunci atau filter lain.</div>';
}
async function muat() { data = await api('/sellers?q=' + encodeURIComponent($('#q').value) + '&status=' + status); render(); }

$('#chips').onclick = e => { const b = e.target.closest('button'); if (!b) return;
  document.querySelectorAll('#chips button').forEach(x => x.setAttribute('aria-pressed', x === b)); status = b.dataset.s; muat(); };
let tmr; $('#q').oninput = () => { clearTimeout(tmr); tmr = setTimeout(muat, 250); };

// Form "Tambah" (penjual) dan "Catat kirim" (pengantar)
$('#list').onsubmit = async e => {
  e.preventDefault();
  const f = e.target;
  const n = +f.querySelector('input').value;
  try {
    if (f.classList.contains('tambah')) {
      await api('/sellers/' + f.dataset.id, 'PATCH', {tambah: n});
    } else {
      await api('/sellers/' + f.dataset.id + '/deliveries', 'POST', {qty: n});
    }
    await muat();
  } catch (x) { alert(x.message); }
};

$('#list').onclick = async e => {
  const b = e.target.closest('button.habis');
  if (b) {
    try { await api('/sellers/' + b.dataset.id, 'PATCH', {status: 'habis'}); await muat(); }
    catch (x) { alert(x.message); }
    return;
  }
  if (e.target.closest('.kirim, .edit')) return;
  const c = e.target.closest('.item');
  if (c) map.flyTo([c.dataset.lat, c.dataset.lng], 15);
};

function tombol() { $('#btnAuth').textContent = user ? 'Keluar (' + user.name.split(' ')[0] + ')' : 'Masuk'; }
$('#btnAuth').onclick = async () => {
  // Muat ulang setelah keluar agar token CSRF ikut diperbarui
  if (user) { await api('/logout', 'POST'); location.reload(); } else $('#dlg').showModal();
};
$('#tutup').onclick = () => $('#dlg').close();
$('#frm').onsubmit = async e => { e.preventDefault();
  try {
    await api('/login', 'POST', Object.fromEntries(new FormData(e.target)));
    // Muat ulang setelah masuk agar token CSRF ikut diperbarui
    location.reload();
  }
  catch (x) { $('#err').textContent = x.message; }
};

(async () => { const u = await api('/me'); user = u && u.id ? u : null; tombol(); muat(); })();
</script>
</body>
</html>
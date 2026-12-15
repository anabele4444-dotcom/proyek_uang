{{-- CSS bersama. Warna ada di :root supaya mudah diubah temanmu. Tema otomatis mengikuti HP/browser. --}}
<style>
:root{
  --bg:#0f1a19; --card:#18262400; --card2:#182624; --field:#101a19; --line:#2a3b38;
  --text:#e9f3f1; --muted:#8fa6a2; --accent:#5bc0d8; --accent-ink:#06232b;
  --in:#5fd08f; --in-bg:#183628; --out:#ff8a7a; --out-bg:#3f201a;
  --font:"Segoe UI",system-ui,-apple-system,Roboto,sans-serif; --mono:ui-monospace,Consolas,monospace;
}
@media (prefers-color-scheme: light){
  :root{ --bg:#eef4f3; --card2:#ffffff; --field:#f3f8f7; --line:#cfdcda; --text:#14312d; --muted:#5d7773;
    --accent:#1b8aa5; --accent-ink:#ffffff; --in:#1d8a52; --in-bg:#dff3e8; --out:#c2453a; --out-bg:#fbe5e1; }
}
*{box-sizing:border-box} html,body{margin:0}
body{background:var(--bg);color:var(--text);font-family:var(--font);padding:16px;display:flex;justify-content:center}
.wrap{width:100%;max-width:520px}
h1{font-size:26px;margin:0}
.row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.between{justify-content:space-between}
.card{background:var(--card2);border:1px solid var(--line);border-radius:20px;padding:20px;margin-top:14px}
.label{color:var(--muted);font-size:13px;letter-spacing:.04em}
.btn,.chip,.tab{font:inherit;color:var(--text);background:transparent;border:1px solid var(--line);border-radius:14px;padding:10px 16px;cursor:pointer}
.chip{border-radius:999px;padding:7px 14px;font-size:14px}
.btn:focus-visible,.chip:focus-visible,input:focus-visible,select:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.on{background:var(--accent);color:var(--accent-ink);border-color:var(--accent);font-weight:700}
.dashed{border-style:dashed;color:var(--accent)}
.small{font-size:12px;padding:6px 12px;border-radius:10px}
.seg{display:grid;grid-template-columns:repeat(3,1fr);background:var(--field);border-radius:16px;padding:4px;gap:4px}
.seg button{border:1px solid transparent;border-radius:12px;background:none;font:inherit;font-weight:600;padding:11px;color:var(--muted);cursor:pointer}
.seg button.on{background:var(--card2);border-color:var(--line)}
.seg button.on[data-t=outcome]{color:var(--out)} .seg button.on[data-t=income]{color:var(--in)} .seg button.on[data-t=transfer]{color:var(--accent)}
input,select{width:100%;font:inherit;color:var(--text);background:var(--field);border:1px solid var(--line);border-radius:14px;padding:13px 14px}
.amount{font-family:var(--mono);font-size:24px}
.mono{font-family:var(--mono)}
.big{font-family:var(--mono);font-size:44px;font-weight:700;margin:4px 0 14px}
.box{flex:1;border-radius:16px;padding:14px 16px;min-width:140px}
.box.in{background:var(--in-bg);color:var(--in)} .box.out{background:var(--out-bg);color:var(--out)}
.box b{display:block;font-family:var(--mono);font-size:20px;margin-top:4px}
.mt{margin-top:14px} .mt2{margin-top:6px}
.hist{display:flex;justify-content:space-between;gap:10px;align-items:center;padding:12px 0;border-top:1px solid var(--line)}
.hist:first-of-type{border-top:0}
.in-t{color:var(--in)} .out-t{color:var(--out)}
.bar{height:8px;border-radius:99px;background:var(--field);overflow:hidden;margin-top:6px}
.bar i{display:block;height:100%;background:var(--accent)}
.hide .mono,.hide .big,.hide .box b{filter:blur(8px)}
.err{color:var(--out);font-size:14px;min-height:20px;margin-top:8px}
.empty{text-align:center;color:var(--muted);padding:16px 0}
dialog{border:1px solid var(--line);border-radius:20px;background:var(--card2);color:var(--text);width:min(92vw,420px)}
dialog::backdrop{background:#0009}
a{color:var(--accent)}
</style>

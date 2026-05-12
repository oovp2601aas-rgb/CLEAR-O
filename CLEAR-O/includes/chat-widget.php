<?php
$isWarga = isset($_SESSION['role']) && $_SESSION['role'] === 'warga';
$quickReplies = $isWarga
    ? ['Cara bayar denda','Riwayat saya','Bantuan']
    : ['Statistik hari ini','CCTV aktif','Cara proses','Bantuan'];
?>
<style>
#chat-quick-scroll {
    display: flex;
    gap: 7px;
    overflow-x: auto;
    padding: 10px 14px;
    background: #fff;
    border-top: 1px solid #e2e8f0;
    scrollbar-width: none;
}
#chat-quick-scroll::-webkit-scrollbar { display: none; }
#chat-quick-scroll button {
    padding: 6px 14px;
    border: 1.5px solid #bfdbfe;
    border-radius: 999px;
    background: #fff;
    color: #2563eb;
    font-size: .78rem;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    white-space: nowrap;
    flex-shrink: 0;
    transition: background .15s;
}
#chat-quick-scroll button:hover { background: #eff6ff; }
</style>

<div id="chat-widget" style="position:fixed;bottom:24px;right:24px;z-index:9999;font-family:'Segoe UI',sans-serif;">

    <!-- Toggle Button -->
    <button onclick="toggleChat()" style="width:58px;height:58px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#06b6d4);border:none;color:#fff;cursor:pointer;box-shadow:0 8px 28px rgba(37,99,235,.5);position:relative;display:flex;align-items:center;justify-content:center;transition:transform .2s;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
        <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span style="position:absolute;top:4px;right:4px;width:12px;height:12px;background:#22c55e;border-radius:50%;border:2px solid #fff;"></span>
    </button>

    <!-- Chat Box -->
    <div id="chat-box" style="display:none;position:absolute;bottom:70px;right:0;width:390px;background:#f0f4f8;border-radius:20px;box-shadow:0 12px 48px rgba(0,0,0,.22);overflow:hidden;border:1px solid #e2e8f0;">

        <!-- Header -->
        <div style="background:linear-gradient(135deg,#1d4ed8 0%,#0ea5e9 100%);padding:15px 18px;display:flex;justify-content:space-between;align-items:center;">
            <div style="display:flex;align-items:center;gap:11px;color:#fff;">
                <div style="position:relative;width:42px;height:42px;background:rgba(255,255,255,.18);border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:1.45rem;flex-shrink:0;">
                    🤖
                    <span style="position:absolute;top:-5px;left:-5px;font-size:.7rem;">✨</span>
                </div>
                <div>
                    <div style="font-weight:700;font-size:.97rem;letter-spacing:.01em;">Asisten AI Clear-O</div>
                    <div style="font-size:.74rem;opacity:.88;margin-top:1px;">Siap membantu Anda</div>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div id="chat-messages" style="height:310px;overflow-y:auto;padding:18px 16px;display:flex;flex-direction:column;gap:12px;background:#f0f4f8;">
            <div style="display:flex;flex-direction:column;max-width:88%;">
                <div style="background:#fff;padding:13px 15px;border-radius:16px 16px 16px 3px;font-size:.875rem;line-height:1.55;box-shadow:0 1px 4px rgba(0,0,0,.07);color:#1e293b;">
                    Halo! Saya asisten AI Clear-O. Ada yang bisa saya bantu? Anda bisa tanya tentang pelanggaran, lokasi CCTV, laporan, atau ketik 'bantuan' untuk panduan.
                </div>
                <span style="font-size:.7rem;color:#94a3b8;margin-top:4px;padding-left:4px;" id="chat-init-time"></span>
            </div>
        </div>

        <!-- Quick replies scrollable -->
        <div id="chat-quick-scroll">
            <?php foreach($quickReplies as $qr): ?>
            <button onclick="sendQuick('<?= $qr ?>')"><?= $qr ?></button>
            <?php endforeach; ?>
        </div>

        <!-- Input -->
        <div style="padding:12px 14px;display:flex;gap:8px;align-items:center;background:#fff;border-top:1px solid #e9eef4;">
            <input id="chat-input" type="text" placeholder="Ketik pesan Anda..."
                style="flex:1;padding:11px 16px;border:1.5px solid #e2e8f0;border-radius:999px;font-size:.875rem;outline:none;font-family:inherit;background:#f8fafc;color:#1e293b;transition:border-color .15s,background .15s;"
                onkeydown="if(event.key==='Enter')sendMsg()"
                onfocus="this.style.borderColor='#3b82f6';this.style.background='#fff'"
                onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
            <button onclick="sendMsg()" style="background:linear-gradient(135deg,#3b82f6,#0ea5e9);color:#fff;border:none;border-radius:14px;width:44px;height:44px;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 12px rgba(37,99,235,.38);transition:transform .15s;" onmouseover="this.style.transform='scale(1.07)'" onmouseout="this.style.transform='scale(1)'">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>

    </div>
</div>

<script>
if(document.getElementById('chat-init-time'))
    document.getElementById('chat-init-time').textContent = new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'});

function toggleChat(){
    const b = document.getElementById('chat-box');
    const open = b.style.display === 'none';
    b.style.display = open ? 'block' : 'none';
    if(open) document.getElementById('chat-input').focus();
}

function sendQuick(t){ document.getElementById('chat-input').value = t; sendMsg(); }

function sendMsg(){
    const i = document.getElementById('chat-input'), t = i.value.trim();
    if(!t) return; i.value = '';
    addMsg(t, 'user');
    setTimeout(() => addMsg(getResponse(t.toLowerCase()), 'bot'), 650);
}

function addMsg(text, type){
    const m = document.getElementById('chat-messages');
    const time = new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'});
    const wrap = document.createElement('div');
    wrap.style.cssText = type === 'user'
        ? 'display:flex;flex-direction:column;align-items:flex-end;max-width:80%;align-self:flex-end;margin-left:auto;'
        : 'display:flex;flex-direction:column;max-width:88%;';
    const bubble = document.createElement('div');
    if(type === 'user'){
        bubble.style.cssText = 'background:linear-gradient(135deg,#2563eb,#0ea5e9);color:#fff;padding:11px 15px;border-radius:16px 16px 3px 16px;font-size:.875rem;line-height:1.55;box-shadow:0 2px 8px rgba(37,99,235,.25);';
    } else {
        bubble.style.cssText = 'background:#fff;padding:11px 15px;border-radius:16px 16px 16px 3px;font-size:.875rem;line-height:1.55;box-shadow:0 1px 4px rgba(0,0,0,.07);color:#1e293b;';
    }
    bubble.innerHTML = text.replace(/\n/g,'<br>');
    const ts = document.createElement('span');
    ts.style.cssText = 'font-size:.7rem;color:#94a3b8;margin-top:4px;padding-left:4px;padding-right:4px;';
    ts.textContent = time;
    wrap.appendChild(bubble);
    wrap.appendChild(ts);
    m.appendChild(wrap);
    m.scrollTop = m.scrollHeight;
}

function getResponse(q){
    if(q.includes('statistik')||q.includes('hari ini')) return 'Lihat Dashboard untuk data real-time pelanggaran hari ini.';
    if(q.includes('cctv'))   return 'Cek halaman CCTV Live untuk status kamera terkini.';
    if(q.includes('bayar')||q.includes('denda')) return 'Buka Laporan & Riwayat, lalu klik tombol Bayar Denda.';
    if(q.includes('riwayat')) return 'Riwayat pelanggaran ada di menu Laporan & Riwayat.';
    if(q.includes('laporan')) return 'Laporan tersedia di menu Laporan & Riwayat. Bisa export PDF/Excel.';
    if(q.includes('proses'))  return 'Pelanggaran diproses:\nBelum Diproses → Dikonfirmasi → Disanksi → Selesai.';
    if(q.includes('bantuan')||q.includes('help')) return 'Hubungi kami:\n📱 WA: 0812-3456-7890\n📧 support@dishub.jakarta.go.id';
    return 'Maaf, belum memahami. Coba tanya tentang "denda", "CCTV", "laporan", atau "bantuan".';
}
</script>
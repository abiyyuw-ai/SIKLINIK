document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.getElementById('seniorToggle');
 if(toggle){toggle.addEventListener('click',()=>{document.body.classList.toggle('senior-mode');localStorage.setItem('seniorMode',document.body.classList.contains('senior-mode')?'on':'off');});if(localStorage.getItem('seniorMode')==='on')document.body.classList.add('senior-mode');}
 const display=document.getElementById('liveDisplay');
 if(display){const refresh=()=>fetch('api/display_data.php').then(r=>r.json()).then(data=>{
   const current=document.getElementById('currentQueue'), poli=document.getElementById('currentPoli'), list=document.getElementById('queueList');
   if(current) current.textContent=data.current ? data.current.queue_no : '—';
   if(poli) poli.textContent=data.current ? data.current.poli : 'Belum ada pemanggilan';
   if(list) list.innerHTML=data.items.map(q=>`<div class="queue-row"><span><strong>${escapeHtml(q.queue_no)}</strong><br><small>${escapeHtml(q.poli)} · ${escapeHtml(q.category_label)}</small></span><span class="pill ${q.status}">${escapeHtml(q.status_label)}</span></div>`).join('') || '<p class="muted">Belum ada antrean hari ini.</p>';
 }).catch(()=>{});refresh();setInterval(refresh,5000);}
});
function escapeHtml(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}

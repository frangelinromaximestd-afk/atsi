<?php
// ...existing code...
?><!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Mini chat - Administrateur</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;background:#f5f7fb;margin:0;padding:20px}
        .chat{max-width:800px;margin:0 auto;background:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.08);overflow:hidden}
        header{background:#0366d6;color:#fff;padding:12px 16px}
        .messages{height:420px;overflow:auto;padding:16px;background:#f9fbff}
        .msg{margin-bottom:12px;padding:8px;border-radius:6px}
        .msg.user{background:#e6f7ff;border:1px solid #cfeefc}
        .msg.admin{background:#fff4e6;border:1px solid #ffe6b8}
        .meta{font-size:12px;color:#666;margin-bottom:6px}
        form{display:flex;gap:8px;padding:12px;border-top:1px solid #eee}
        input[type=text], input[type=password]{flex:0 0 150px;padding:8px;border:1px solid #ddd;border-radius:4px}
        select{padding:8px;border:1px solid #ddd;border-radius:4px}
        textarea{flex:1;padding:8px;border:1px solid #ddd;border-radius:4px;min-height:48px}
        button{background:#0366d6;color:#fff;border:none;padding:10px 14px;border-radius:4px;cursor:pointer}
        .small{font-size:12px;color:#999;text-align:center;padding:8px}
        .hidden{display:none;}
    </style>
</head>
<body>
    <div class="chat">
        <header>
            <h2>Plateforme de discussion</h2>
            <h1><a href="http://localhost/compte/index.php">EXIT</a></h1>
            <div class="small">Discutez directement avec l'administrateur — pas besoin d'ouvrir d'autres applications</div>
        </header>
        <div class="messages" id="messages"></div>
        <form id="chatForm" onsubmit="return false;">
            <input type="text" id="name" placeholder="Votre nom" value="">
            <select id="role">
                <option value="User">Utilisateur</option>
                <option value="Admin">Administrateur</option>
            </select>
            <input type="password" id="adminPass" class="hidden" placeholder="Mot de passe admin">
            <textarea id="message" placeholder="Écrire un message..."></textarea>
            <button id="send">Envoyer</button>
        </form>
    </div>

    <script>
        const messagesEl = document.getElementById('messages');
        const nameEl = document.getElementById('name');
        const roleEl = document.getElementById('role');
        const messageEl = document.getElementById('message');
        const sendBtn = document.getElementById('send');
        const adminPassEl = document.getElementById('adminPass');

        // Affiche le champ mot de passe si Administrateur
        roleEl.addEventListener('change', function(){
            if(roleEl.value === 'Admin'){
                adminPassEl.classList.remove('hidden');
            }else{
                adminPassEl.classList.add('hidden');
                adminPassEl.value = '';
            }
        });

        async function fetchMessages(){
            try{
                const res = await fetch('get_messages.php');
                const data = await res.json();
                renderMessages(data);
            }catch(e){
                console.error('Erreur fetch messages', e);
            }
        }

        function renderMessages(arr){
            if(!Array.isArray(arr)) return;
            messagesEl.innerHTML = arr.map(m => {
                const cls = (m.role && m.role.toLowerCase() === 'admin') ? 'admin' : 'user';
                return `<div class="msg ${cls}">
                    <div class="meta"><strong>${escapeHtml(m.name||'Anonyme')}</strong> · ${m.time}</div>
                    <div class="text">${escapeHtml(m.message)}</div>
                </div>`;
            }).join('');
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        function escapeHtml(str){
            if(!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        async function sendMessage(){
            const name = (nameEl.value || '').trim() || 'Anonyme';
            const role = roleEl.value || 'User';
            const message = (messageEl.value || '').trim();
            const adminPass = adminPassEl.value;
            if(!message) return;
            if(role === 'Admin' && !adminPass){
                alert('Veuillez entrer le mot de passe administrateur');
                return;
            }
            const fd = new FormData();
            fd.append('name', name);
            fd.append('role', role);
            fd.append('message', message);
            if(role === 'Admin'){
                fd.append('adminPass', adminPass);
            }

            try{
                const res = await fetch('save_message.php', { method: 'POST', body: fd });
                const json = await res.json();
                if(json.success){
                    messageEl.value = '';
                    fetchMessages();
                }else{
                    alert(json.error || 'Erreur lors de l envoi');
                }
            }catch(e){
                console.error('Erreur envoi', e);
            }
        }

        sendBtn.addEventListener('click', sendMessage);
        // Envoyer aussi avec Ctrl+Enter dans le textarea
        messageEl.addEventListener('keydown', function(e){
            if(e.key === 'Enter' && (e.ctrlKey || e.metaKey)){
                sendMessage();
            }
        });

        // Chargement initial + polling
        fetchMessages();
        setInterval(fetchMessages, 2000);
    </script>
</body>
</html>
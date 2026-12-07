'use strict';
const el = id => document.getElementById(id);
let socket, myId, name, typingTimeout;
const typing = new Map();

function message(d) {
    const row = document.createElement('article');
    row.className = d.type === 'system' ? 'system' : d.senderId === myId ? 'self' : 'other';
    const sender = document.createElement('strong'),
        body = document.createElement('p'),
        time = document.createElement('small');
    sender.textContent = d.sender || '';
    body.textContent = d.message;
    time.textContent = d.timestamp ? new Date(d.timestamp).toLocaleTimeString('ru-RU') : '';
    row.append(sender, body, time);
    el('messages').append(row);
    while (el('messages').children.length > 200) el('messages').firstChild.remove();
    el('messages').scrollTop = el('messages').scrollHeight;
}

function send(d) {
    if (socket?.readyState === WebSocket.OPEN) socket.send(JSON.stringify(d));
}

function renderTyping() {
    el('typing').textContent = [...typing.values()].map(x => x.name).join(', ') + (typing.size ?
        ' печатает…' : '');
}

function connect() {
    if (socket && socket.readyState < 2) return;
    el('status').textContent = 'Подключение…';
    socket = new WebSocket(`${location.protocol==='https:'?'wss':'ws'}://${location.host}`);
    socket.onopen = () => {
        send({
            type: 'join',
            name
        });
        el('status').textContent = 'Подключён';
        el('reconnect').hidden = true;
    };
    socket.onmessage = e => {
        let d;
        try {
            d = JSON.parse(e.data);
        } catch {
            return;
        }
        if (d.type === 'welcome') {
            myId = d.id;
            el('messages').replaceChildren();
            d.history.forEach(message);
            el('message').disabled = false;
            el('compose').querySelector('button').disabled = false;
            el('join').hidden = true;
            el('message').focus();
        } else if (d.type === 'message' || d.type === 'system') message(d);
        else if (d.type === 'error') el('status').textContent = d.message;
        else if (d.type === 'users') el('users').textContent = 'Онлайн: ' + d.users.map(x => x.name).join(
            ', ');
        else if (d.type === 'typing' && d.id !== myId) {
            clearTimeout(typing.get(d.id)?.timer);
            typing.delete(d.id);
            if (d.isTyping) typing.set(d.id, {
                name: d.name,
                timer: setTimeout(() => {
                    typing.delete(d.id);
                    renderTyping();
                }, 2100)
            });
            renderTyping();
        }
    };
    socket.onerror = () => el('status').textContent = 'Ошибка соединения';
    socket.onclose = () => {
        el('status').textContent = 'Отключён';
        el('message').disabled = true;
        el('compose').querySelector('button').disabled = true;
        el('reconnect').hidden = false;
        for (const x of typing.values()) clearTimeout(x.timer);
        typing.clear();
        renderTyping();
    };
}
el('join').onsubmit = e => {
    e.preventDefault();
    name = el('name').value.trim();
    if (name) connect();
};
el('reconnect').onclick = connect;
el('compose').onsubmit = e => {
    e.preventDefault();
    const text = el('message').value.trim();
    if (!text) return;
    send({
        type: 'message',
        message: text
    });
    el('message').value = '';
    send({
        type: 'typing',
        isTyping: false
    });
};
el('message').oninput = () => {
    send({
        type: 'typing',
        isTyping: true
    });
    clearTimeout(typingTimeout);
    typingTimeout = setTimeout(() => send({
        type: 'typing',
        isTyping: false
    }), 2000);
};
window.addEventListener('pagehide', () => socket?.close(1000, 'Leaving'));

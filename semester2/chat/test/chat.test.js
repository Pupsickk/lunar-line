const {
    test
} = require('node:test');
const assert = require('node:assert/strict');
const {
    WebSocket
} = require('ws');
const {
    createChat
} = require('../server');
const pause = ms => new Promise(r => setTimeout(r, ms));
async function client(url, name) {
    const ws = new WebSocket(url);
    const messages = [];
    ws.on('message', b => messages.push(JSON.parse(b)));
    await new Promise(r => ws.once('open', r));
    ws.send(JSON.stringify({
        type: 'join',
        name
    }));
    await pause(40);
    return {
        ws,
        messages
    };
}
test('join, identity, broadcast, typing timeout, history and leave', async () => {
    const app = createChat({
        port: 0
    });
    await app.listen();
    try {
        const url = `ws://127.0.0.1:${app.server.address().port}`;
        const a = await client(url, 'Одинаковое имя');
        const b = await client(url, 'Одинаковое имя');
        const id = a.messages.find(x => x.type === 'welcome').id;
        assert.notEqual(id, b.messages.find(x => x.type === 'welcome').id);
        a.ws.send(JSON.stringify({
            type: 'message',
            name: 'Подмена',
            message: '<script>alert(1)</script>'
        }));
        await pause(40);
        const msg = b.messages.find(x => x.type === 'message');
        assert.equal(msg.senderId, id);
        assert.equal(msg.sender, 'Одинаковое имя');
        assert.equal(msg.message, '<script>alert(1)</script>');
        a.ws.send(JSON.stringify({
            type: 'typing',
            isTyping: true
        }));
        await pause(40);
        assert.equal(b.messages.at(-1).isTyping, true);
        await pause(2100);
        assert.equal(b.messages.at(-1).isTyping, false);
        const c = await client(url, 'Новый');
        assert.equal(c.messages.find(x => x.type === 'welcome').history.length, 1);
        a.ws.close(1000);
        await pause(40);
        assert.ok(b.messages.some(x => x.type === 'system' && x.message.includes('покинул')));
        b.ws.close();
        c.ws.close();
    } finally {
        await app.close();
    }
});

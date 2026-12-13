/**
 * Skrip bantuan untuk membuat screenshot dokumentasi.
 * Jalankan: node tools/screenshots.mjs
 * (hanya dipakai saat menyiapkan laporan, bukan bagian dari aplikasi)
 */
import { spawn } from 'node:child_process';
import { mkdir, writeFile } from 'node:fs/promises';
import os from 'node:os';
import path from 'node:path';

const CHROME = 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const BASE = 'http://127.0.0.1:8000';
const OUT = path.resolve('docs/screenshots');
const PORT = 9333;
const PROFILE = path.join(os.tmpdir(), 'mygadget-chrome-screenshot-profile');

await mkdir(OUT, { recursive: true });

const chrome = spawn(CHROME, [
    '--headless=new',
    '--disable-gpu',
    '--hide-scrollbars',
    '--no-first-run',
    '--no-default-browser-check',
    `--remote-debugging-port=${PORT}`,
    `--user-data-dir=${PROFILE}`,
    'about:blank',
], { stdio: 'ignore' });

async function waitForDevtools() {
    for (let i = 0; i < 60; i++) {
        try {
            const res = await fetch(`http://127.0.0.1:${PORT}/json/version`);
            if (res.ok) return;
        } catch {
            // Chrome belum siap, coba lagi.
        }
        await new Promise((r) => setTimeout(r, 250));
    }
    throw new Error('Chrome DevTools tidak merespons.');
}

class Session {
    constructor(ws) {
        this.ws = ws;
        this.id = 0;
        this.pending = new Map();
        this.events = new Map();

        ws.addEventListener('message', (event) => {
            const msg = JSON.parse(event.data);
            if (msg.id && this.pending.has(msg.id)) {
                const { resolve, reject } = this.pending.get(msg.id);
                this.pending.delete(msg.id);
                msg.error ? reject(new Error(msg.error.message)) : resolve(msg.result);
            } else if (msg.method && this.events.has(msg.method)) {
                this.events.get(msg.method).forEach((fn) => fn(msg.params));
                this.events.delete(msg.method);
            }
        });
    }

    send(method, params = {}) {
        const id = ++this.id;
        return new Promise((resolve, reject) => {
            this.pending.set(id, { resolve, reject });
            this.ws.send(JSON.stringify({ id, method, params }));
        });
    }

    once(method) {
        return new Promise((resolve) => {
            const list = this.events.get(method) || [];
            list.push(resolve);
            this.events.set(method, list);
        });
    }
}

async function openPage(url) {
    const res = await fetch(`http://127.0.0.1:${PORT}/json/new?${encodeURIComponent(url)}`, { method: 'PUT' });
    const target = await res.json();
    const ws = new WebSocket(target.webSocketDebuggerUrl);
    await new Promise((resolve, reject) => {
        ws.addEventListener('open', resolve, { once: true });
        ws.addEventListener('error', reject, { once: true });
    });
    const session = new Session(ws);
    await session.send('Page.enable');
    await session.send('Runtime.enable');
    await session.send('Emulation.setDeviceMetricsOverride', {
        width: 1440,
        height: 1000,
        deviceScaleFactor: 1,
        mobile: false,
    });

    return { session, ws, targetId: target.id };
}

async function goto(session, url) {
    const loaded = session.once('Page.loadEventFired');
    await session.send('Page.navigate', { url });
    await loaded;
    await new Promise((r) => setTimeout(r, 900));
}

async function shoot(session, fileName, maxHeight = 5200) {
    const metrics = await session.send('Page.getLayoutMetrics');
    const size = metrics.cssContentSize;
    const width = Math.ceil(metrics.cssLayoutViewport.clientWidth) || 1440;
    const height = Math.min(Math.ceil(size.height), maxHeight);

    const { data } = await session.send('Page.captureScreenshot', {
        format: 'png',
        captureBeyondViewport: true,
        clip: { x: 0, y: 0, width, height, scale: 1 },
    });

    await writeFile(path.join(OUT, fileName), Buffer.from(data, 'base64'));
    console.log('saved', fileName);
}

try {
    await waitForDevtools();

    const { session } = await openPage('about:blank');

    await goto(session, `${BASE}/`);
    await shoot(session, '01-beranda.png');

    await goto(session, `${BASE}/katalog`);
    await shoot(session, '02-katalog.png');

    await goto(session, `${BASE}/katalog?q=iphone`);
    await shoot(session, '03-pencarian-iphone.png');

    await goto(session, `${BASE}/katalog?kategori=laptop`);
    await shoot(session, '04-filter-laptop.png');

    await goto(session, `${BASE}/katalog/samsung-galaxy-s24-ultra-512gb`);
    await shoot(session, '05-detail-produk.png');

    await goto(session, `${BASE}/tentang`);
    await shoot(session, '06-tentang-kami.png');

    await goto(session, `${BASE}/kontak`);
    await shoot(session, '07-kontak.png');

    await goto(session, `${BASE}/admin/login`);
    await shoot(session, '08-login-admin.png');

    // Login sebagai admin, lalu ambil screenshot panel.
    await session.send('Runtime.evaluate', {
        expression: `
            document.querySelector('#email').value = 'admin@mygadget.test';
            document.querySelector('#password').value = 'password';
            document.querySelector('form').requestSubmit();
            true;
        `,
    });
    await new Promise((r) => setTimeout(r, 2500));

    await goto(session, `${BASE}/admin/products`);
    await shoot(session, '09-kelola-produk.png');

    await goto(session, `${BASE}/admin/products/create`);
    await shoot(session, '10-tambah-produk.png');

    await goto(session, `${BASE}/admin/tampilan`);
    await shoot(session, '11-kelola-tampilan.png');

    // Tampilan smartphone.
    await session.send('Emulation.setDeviceMetricsOverride', {
        width: 390,
        height: 844,
        deviceScaleFactor: 2,
        mobile: true,
    });
    await goto(session, `${BASE}/katalog`);
    await shoot(session, '12-katalog-smartphone.png');

    // Keluar dulu agar tangkapan layar berikutnya menampilkan halaman login.
    await goto(session, `${BASE}/admin`);
    await session.send('Runtime.evaluate', {
        expression: "document.querySelector('form[action$=\"/admin/logout\"]').requestSubmit(); true;",
    });
    await new Promise((r) => setTimeout(r, 1200));

    await goto(session, `${BASE}/admin/login`);
    await shoot(session, '13-login-smartphone.png');

    // Menu navigasi mobile dalam keadaan terbuka.
    await goto(session, `${BASE}/`);
    await session.send('Runtime.evaluate', {
        expression: "document.querySelector('[data-nav-toggle]').click(); true;",
    });
    await new Promise((r) => setTimeout(r, 500));
    await shoot(session, '14-menu-smartphone.png', 844);
} finally {
    chrome.kill();
}

const PACK = window.SERVER_DATA || {
    nom_serveur: 'serveur',
    nom_pack: 'Pack',
    cpu_vcores: 2,
    ram_go: 4,
    stockage_go: 20,
    joueurs_recommandes: 5,
    adresse_ip: '',
    statut: 'actif',
};

const POLL_INTERVAL = 1000;
const HISTORY_SIZE  = 20;
const RAM_MIB       = PACK.ram_go * 1024;
const DISK_MIB      = PACK.stockage_go * 1024;

function pickIp() {
    if (PACK.adresse_ip && PACK.adresse_ip.trim() !== '') return PACK.adresse_ip;
    let seed = 0;
    for (const ch of PACK.nom_serveur) seed = (seed * 31 + ch.charCodeAt(0)) >>> 0;
    const b = (seed >> 4) % 256;
    const c = (seed >> 8) % 256;
    return `192.168.${b}.${c}`;
}
const SERVER_IP = pickIp();

const state = {
    phase: 'stopped',
    startedAt: null,
    uptime: 0,
    cpu: 0,
    memMib: 0,
    diskMib: DISK_MIB * 0.12,
    netUp: 0,
    netDown: 0,
    players: 0,
    bootStep: 0,
    bootTimer: null,
    tickTimer: null,
};

const history = {
    labels:  Array.from({ length: HISTORY_SIZE }, (_, i) => i + 1),
    cpu:     Array(HISTORY_SIZE).fill(null),
    memory:  Array(HISTORY_SIZE).fill(null),
    netUp:   Array(HISTORY_SIZE).fill(null),
    netDown: Array(HISTORY_SIZE).fill(null),
};

Chart.defaults.color       = '#9ca3af';
Chart.defaults.font.family = "'Inter', sans-serif";

const baseOptions = {
    responsive: true,
    maintainAspectRatio: false,
    animation: { duration: 400 },
    plugins: { legend: { display: false }, tooltip: { enabled: false } },
    scales: { x: { display: false }, y: { display: false, min: 0 } },
    elements: { point: { radius: 0 } },
};

function makeDataset(color, fill = true) {
    return {
        data: [],
        borderColor: color,
        backgroundColor: fill ? color.replace(')', ', 0.15)').replace('rgb', 'rgba') : 'transparent',
        borderWidth: 2,
        fill,
        tension: 0.3,
        spanGaps: false,
    };
}

const cpuChart = new Chart(document.getElementById('cpuChart').getContext('2d'), {
    type: 'line',
    data: { labels: [...history.labels], datasets: [makeDataset('rgb(0, 230, 230)')] },
    options: { ...baseOptions, scales: { ...baseOptions.scales, y: { display: false, min: 0, max: 100 } } },
});
const memoryChart = new Chart(document.getElementById('memoryChart').getContext('2d'), {
    type: 'line',
    data: { labels: [...history.labels], datasets: [makeDataset('rgb(0, 230, 230)')] },
    options: { ...baseOptions, scales: { ...baseOptions.scales, y: { display: false, min: 0, max: RAM_MIB } } },
});
const networkChart = new Chart(document.getElementById('networkChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: [...history.labels],
        datasets: [makeDataset('rgb(255, 204, 0)', false), makeDataset('rgb(0, 230, 230)', true)],
    },
    options: baseOptions,
});

function pushHistory(arr, v) { arr.push(v); if (arr.length > HISTORY_SIZE) arr.shift(); }
function updateChart(chart, ...series) {
    series.forEach((s, i) => { chart.data.datasets[i].data = [...s]; });
    chart.update('none');
}

function formatUptime(sec) {
    const h = Math.floor(sec / 3600);
    const m = Math.floor((sec % 3600) / 60);
    const s = sec % 60;
    return `${h}h ${m}m ${s}s`;
}

function timestamp() {
    const d = new Date();
    return `${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}:${String(d.getSeconds()).padStart(2, '0')}`;
}

function logLine(text, level = 'INFO') {
    const out = document.getElementById('console-output');
    if (!out) return;
    const div = document.createElement('div');
    div.className = 'console-line';
    const lvlClass = level === 'WARN' ? 'warn' : '';
    div.innerHTML = `<span class="time">[${timestamp()}]</span> <span class="thread">[Server thread/${level}]</span>: <span class="${lvlClass}">${text}</span>`;
    out.appendChild(div);
    while (out.childElementCount > 250) out.removeChild(out.firstChild);
    out.scrollTop = out.scrollHeight;
}

function clearConsole() {
    const out = document.getElementById('console-output');
    if (out) out.innerHTML = '';
}

function bootScript() {
    const ramMaxMb = RAM_MIB;
    return [
        `Starting net.minecraft.server.Main on port 25565`,
        `Using ${PACK.cpu_vcores} vCores allocated by Arcadia (${PACK.nom_pack})`,
        `Allocated heap: ${ramMaxMb} MiB / Storage: ${PACK.stockage_go} GiB`,
        `Loading libraries, please wait...`,
        `Starting minecraft server version 1.20.4`,
        `Loading properties`,
        `Default game type: SURVIVAL`,
        `Generating keypair`,
        `Starting Minecraft server on ${SERVER_IP}:25565`,
        `Using epoll channel type`,
        `Preparing level "${PACK.nom_serveur}"`,
        `Preparing start region for dimension minecraft:overworld`,
        `Preparing spawn area: 12%`,
        `Preparing spawn area: 38%`,
        `Preparing spawn area: 67%`,
        `Preparing spawn area: 94%`,
        `Time elapsed: 3214 ms`,
        `Preparing start region for dimension minecraft:the_nether`,
        `Preparing spawn area: 100%`,
        `Preparing start region for dimension minecraft:the_end`,
        `Preparing spawn area: 100%`,
        `Running delayed init tasks`,
        `Done (6.842s)! For help, type "help"`,
        `Server limit set to ${PACK.joueurs_recommandes} players (recommandé pour ${PACK.nom_pack})`,
    ];
}

function rand(min, max) { return Math.random() * (max - min) + min; }

function setStat(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
}

function refreshUi() {
    setStat('server-address', `${SERVER_IP}:25565`);

    if (state.phase === 'stopped') {
        setStat('uptime', '—');
        setStat('cpu', '—');
        setStat('memory', '—');
        setStat('disk', '—');
        setStat('cpu-chart-val', '—');
        setStat('mem-chart-val', '—');
        return;
    }

    setStat('uptime', formatUptime(state.uptime));
    setStat('cpu', state.cpu.toFixed(2));
    setStat('memory', state.memMib.toFixed(0));
    setStat('disk', `${(state.diskMib / 1024).toFixed(2)} / ${PACK.stockage_go} GiB`);
    setStat('cpu-chart-val', `${state.cpu.toFixed(1)}%`);
    setStat('mem-chart-val', `${state.memMib.toFixed(0)} MiB`);
}

function tick() {
    if (state.phase === 'stopped') return;
    state.uptime += 1;

    if (state.phase === 'starting') {
        state.cpu     = rand(55, 92);
        state.memMib  = Math.min(RAM_MIB * 0.55, state.memMib + RAM_MIB * 0.04);
        state.netUp   = rand(20, 80);
        state.netDown = rand(150, 600);
    } else {
        const playerLoad = (state.players / Math.max(PACK.joueurs_recommandes, 1));
        const cpuBase    = 4 + playerLoad * 25;
        const cpuJitter  = rand(-3, 6);
        state.cpu = Math.max(1, Math.min(100, cpuBase + cpuJitter + Math.sin(state.uptime / 7) * 4));

        const memTarget = RAM_MIB * (0.30 + 0.45 * playerLoad);
        state.memMib   = Math.max(RAM_MIB * 0.20,
                          Math.min(RAM_MIB * 0.95,
                              state.memMib + (memTarget - state.memMib) * 0.25 + rand(-30, 30)));

        state.netUp   = Math.max(5, 20 + state.players * rand(8, 22) + rand(-10, 25));
        state.netDown = Math.max(10, 60 + state.players * rand(40, 110) + rand(-30, 80));

        state.diskMib = Math.min(DISK_MIB, state.diskMib + rand(0.05, 0.25));

        if (state.uptime % 7 === 0) {
            const target = Math.round(rand(0, PACK.joueurs_recommandes * 1.1));
            if (target > state.players) {
                state.players++;
                logLine(`Player_${Math.floor(rand(1000, 9999))} joined the game`);
            } else if (target < state.players && state.players > 0) {
                state.players--;
                logLine(`Player_${Math.floor(rand(1000, 9999))} left the game`);
            }
        }
        if (state.uptime % 23 === 0) {
            logLine(`Saving chunks for level '${PACK.nom_serveur}'/minecraft:overworld`);
        }
        if (state.cpu > 85 && Math.random() < 0.3) {
            logLine(`Can't keep up! Is the server overloaded? Running ${Math.floor(rand(1500, 4500))}ms behind`, 'WARN');
        }
    }

    pushHistory(history.cpu,     state.cpu);
    pushHistory(history.memory,  state.memMib);
    pushHistory(history.netUp,   state.netUp);
    pushHistory(history.netDown, state.netDown);
    updateChart(cpuChart,    history.cpu);
    updateChart(memoryChart, history.memory);
    updateChart(networkChart, history.netUp, history.netDown);

    refreshUi();
}

function startBoot() {
    state.phase     = 'starting';
    state.startedAt = Date.now();
    state.uptime    = 0;
    state.memMib    = 0;
    state.players   = 0;
    state.bootStep  = 0;

    if (state.tickTimer) clearInterval(state.tickTimer);
    state.tickTimer = setInterval(tick, POLL_INTERVAL);

    const lines = bootScript();
    if (state.bootTimer) clearInterval(state.bootTimer);
    state.bootTimer = setInterval(() => {
        if (state.bootStep >= lines.length) {
            clearInterval(state.bootTimer);
            state.bootTimer = null;
            state.phase = 'running';
            return;
        }
        logLine(lines[state.bootStep++]);
    }, 350);
}

function stopServer(silent = false) {
    if (state.bootTimer) { clearInterval(state.bootTimer); state.bootTimer = null; }
    if (state.tickTimer) { clearInterval(state.tickTimer); state.tickTimer = null; }
    if (!silent && state.phase !== 'stopped') {
        logLine('Stopping server');
        logLine(`Saving chunks for level '${PACK.nom_serveur}'/minecraft:overworld`);
        logLine('ThreadedAnvilChunkStorage: All chunks are saved');
        logLine('Server stopped');
    }
    state.phase   = 'stopped';
    state.cpu     = 0;
    state.memMib  = 0;
    state.netUp   = 0;
    state.netDown = 0;
    state.players = 0;

    for (const k of ['cpu', 'memory', 'netUp', 'netDown']) {
        history[k] = Array(HISTORY_SIZE).fill(null);
    }
    updateChart(cpuChart,    history.cpu);
    updateChart(memoryChart, history.memory);
    updateChart(networkChart, history.netUp, history.netDown);

    refreshUi();
}

function serverAction(action) {
    if (action === 'start') {
        if (state.phase !== 'stopped') {
            logLine('Le serveur est déjà démarré.', 'WARN');
            return;
        }
        clearConsole();
        logLine(`Arcadia: démarrage du ${PACK.nom_pack} (${PACK.cpu_vcores} vCores, ${PACK.ram_go} GiB RAM)`);
        startBoot();
    } else if (action === 'restart') {
        logLine('Arcadia: redémarrage demandé');
        stopServer();
        setTimeout(() => {
            clearConsole();
            logLine(`Arcadia: redémarrage du ${PACK.nom_pack}`);
            startBoot();
        }, 600);
    } else if (action === 'stop') {
        if (state.phase === 'stopped') {
            logLine('Le serveur est déjà arrêté.', 'WARN');
            return;
        }
        stopServer();
    }
}
window.serverAction = serverAction;

refreshUi();
logLine(`Arcadia console — ${PACK.nom_pack} prêt. Cliquez sur Start pour démarrer.`);

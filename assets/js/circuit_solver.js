/*
 | Circuit calculation shared by both circuit builders.
 | It uses Kirchhoff's current law at every junction (nodal analysis), so series, parallel,
 | mixed circuits, several batteries, open switches and short circuits all work the same way.
 |
 | parts: [{id, kind, a, b, volts?, ohms?, closed?}]
 |        kind: battery | load | switch | ammeter | voltmeter.  a and b are junction names.
 |        A battery's positive side is b.
 | links: [{id, a, b}] (the wires)
 | Returns {state, reason, volts, amps, ohms, type, part: {id: {amps, volts}}, link: {id: amps}}
 |   state: 'none' (no battery) | 'open' | 'short' | 'ok'
 */
function solveCircuit(parts, links) {
    const R_WIRE = 1e-5, R_CONTACT = 1e-5, R_CELL = 1e-4, R_VOLTMETER = 1e7;
    const TINY = 5e-6; // less current than this counts as none (a voltmeter lets a tiny bit through)
    const out = { state: 'none', reason: 'Add a battery first', volts: 0, amps: 0, ohms: 0, type: '—', part: {}, link: {} };
    parts.forEach(p => { out.part[p.id] = { amps: 0, volts: 0 }; });
    links.forEach(l => { out.link[l.id] = 0; });
    const cells = parts.filter(p => p.kind === 'battery');
    if (!cells.length) return out;

    // Every path that can carry current, with its resistance
    const edges = [];
    parts.forEach(p => {
        if (p.kind === 'switch' && !p.closed) return;
        const r = { battery: R_CELL, switch: R_CONTACT, ammeter: R_CONTACT, voltmeter: R_VOLTMETER }[p.kind]
            ?? Math.max(R_CONTACT, Number(p.ohms) || 0);
        edges.push({ part: p, a: p.a, b: p.b, r, e: p.kind === 'battery' ? Number(p.volts) || 0 : 0 });
    });
    links.forEach(l => edges.push({ link: l, a: l.a, b: l.b, r: R_WIRE, e: 0 }));

    // Junctions, grouped into separate circuits. Each circuit gets one 0 V reference.
    const names = [...new Set([...parts.flatMap(p => [p.a, p.b]), ...links.flatMap(l => [l.a, l.b])])];
    const groups = pairs => {
        const up = Object.fromEntries(names.map(n => [n, n]));
        const find = n => { while (up[n] !== n) n = up[n] = up[up[n]]; return n; };
        pairs.forEach(e => { up[find(e.a)] = find(e.b); });
        return find;
    };
    const circuitOf = groups(edges);
    const unknown = names.filter(n => circuitOf(n) !== n);
    const at = Object.fromEntries(unknown.map((n, i) => [n, i]));

    // Build and solve G·V = I
    const N = unknown.length;
    const M = Array.from({ length: N }, () => new Float64Array(N + 1));
    edges.forEach(({ a, b, r, e }) => {
        const g = 1 / r, i = at[a], j = at[b];
        if (i !== undefined) { M[i][i] += g; M[i][N] -= e * g; }
        if (j !== undefined) { M[j][j] += g; M[j][N] += e * g; }
        if (i !== undefined && j !== undefined) { M[i][j] -= g; M[j][i] -= g; }
    });
    for (let c = 0; c < N; c++) {
        let best = c;
        for (let k = c + 1; k < N; k++) if (Math.abs(M[k][c]) > Math.abs(M[best][c])) best = k;
        [M[c], M[best]] = [M[best], M[c]];
        if (Math.abs(M[c][c]) < 1e-15) continue;
        for (let k = c + 1; k < N; k++) {
            const f = M[k][c] / M[c][c];
            if (f) for (let m = c; m <= N; m++) M[k][m] -= f * M[c][m];
        }
    }
    const V = new Float64Array(N);
    for (let c = N - 1; c >= 0; c--) {
        let s = M[c][N];
        for (let m = c + 1; m < N; m++) s -= M[c][m] * V[m];
        V[c] = Math.abs(M[c][c]) < 1e-15 ? 0 : s / M[c][c];
    }
    const volt = n => at[n] === undefined ? 0 : V[at[n]];
    const clean = x => Math.abs(x) < TINY ? 0 : x;

    edges.forEach(e => {
        e.amps = (volt(e.a) - volt(e.b) + e.e) / e.r; // from a to b
        if (e.link) out.link[e.link.id] = clean(Math.abs(e.amps));
        else out.part[e.part.id] = { amps: clean(Math.abs(e.amps)), volts: Math.abs(volt(e.b) - volt(e.a)) };
    });
    // An open switch shows the voltage across its gap only when both sides belong to one circuit
    parts.forEach(p => {
        if (p.kind === 'switch' && !p.closed && circuitOf(p.a) === circuitOf(p.b)) out.part[p.id].volts = Math.abs(volt(p.b) - volt(p.a));
    });

    // Short circuit: a battery sees almost no resistance
    const cellEdges = edges.filter(e => e.part && e.part.kind === 'battery');
    const working = cellEdges.filter(e => Math.abs(e.amps) >= TINY);
    if (working.some(e => Math.abs(e.amps) > 200)) {
        const same = working.length > 1 && working.some(e => e.amps < -200);
        return Object.assign(out, { state: 'short', type: 'Short circuit',
            reason: same ? 'Short circuit! The batteries push against each other' : 'Short circuit! The current has a path with no resistance' });
    }
    if (!working.length) {
        const hasOpen = parts.some(p => p.kind === 'switch' && !p.closed);
        const cancels = cells.length > 1 && loopExists();
        return Object.assign(out, { state: 'open',
            reason: cancels ? 'No current: the batteries cancel each other' : hasOpen ? 'Switch is open: the loop is broken' : 'Open circuit: the loop is not complete' });
    }

    // Batteries joined side by side act as one battery
    const junction = groups(edges.filter(e => e.link || ['switch', 'ammeter'].includes(e.part.kind)));
    const sources = {};
    working.forEach(e => {
        const x = junction(e.a), y = junction(e.b), key = [x, y].sort().join('|'), sign = x < y ? 1 : -1;
        (sources[key] ??= { amps: 0, volts: volt(y) - volt(x) });
        sources[key].amps += e.amps * sign;
        sources[key].volts = (volt(y) - volt(x)) * sign;
    });
    const list = Object.values(sources).filter(s => Math.abs(s.amps) >= TINY);
    const power = list.reduce((t, s) => t + s.volts * s.amps, 0);
    const near = (x, y) => Math.abs(x - y) <= 0.002 * Math.max(Math.abs(x), Math.abs(y), TINY);
    const inLine = list.every(s => near(Math.abs(s.amps), Math.abs(list[0].amps)));
    out.state = 'ok';
    out.reason = '';
    out.amps = inLine ? Math.abs(list[0].amps) : list.filter(s => s.volts * s.amps > 0).reduce((t, s) => t + Math.abs(s.amps), 0);
    out.volts = power / out.amps;
    out.ohms = out.volts / out.amps;

    // Series: the same current in every load. Parallel: every load between the same two junctions.
    const loads = edges.filter(e => e.part && e.part.kind === 'load' && Math.abs(e.amps) >= TINY);
    const ends = e => [junction(e.a), junction(e.b)].sort().join('|');
    out.type = loads.length < 2 ? 'Single load'
        : loads.every(e => ends(e) === ends(loads[0])) ? 'Parallel'
        : loads.every(e => near(Math.abs(e.amps), out.amps)) ? 'Series' : 'Mixed';
    return out;

    /* Is there a closed loop through a battery? (used only to explain why no current flows) */
    function loopExists() {
        const usable = edges.filter(e => !(e.part && e.part.kind === 'voltmeter'));
        return usable.some(e => e.part && e.part.kind === 'battery' && (() => {
            const find = groups(usable.filter(x => x !== e));
            return find(e.a) === find(e.b);
        })());
    }
}

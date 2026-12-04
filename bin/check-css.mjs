#!/usr/bin/env node
// Fails when a compiled stylesheet is over its budget (see README → CSS).
import fs from 'node:fs';
import zlib from 'node:zlib';

const BUDGETS = { 'assets/css/main.min.css': 22 * 1024, 'assets/css/editor.min.css': 14 * 1024 };
let failed = false;
for (const [file, budget] of Object.entries(BUDGETS)) {
	const buf = fs.readFileSync(new URL(`../${file}`, import.meta.url));
	const kb = (n) => (n / 1024).toFixed(1) + ' KB';
	const ok = buf.length <= budget;
	failed ||= !ok;
	console.log(`${ok ? 'ok  ' : 'OVER'} ${file}: ${kb(buf.length)} (gzip ${kb(zlib.gzipSync(buf).length)}), budget ${kb(budget)}`);
}
process.exit(failed ? 1 : 0);

#!/usr/bin/env node
/**
 * Translations without WP-CLI or gettext tools.
 *
 *   node bin/i18n.mjs pot    Extract strings into languages/vaedor-theme.pot and add
 *                            new strings (empty) to every languages/*.po file.
 *   node bin/i18n.mjs build  Compile every languages/{locale}.po into
 *                            {locale}.l10n.php (PHP, read by WordPress 6.5+) and the
 *                            JSON files that wp_set_script_translations() loads for JS.
 *
 * Edit the .po files (any text editor or Poedit), then run `npm run i18n:build`.
 */
import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const DOMAIN = 'vaedor-theme';
const LANG_DIR = path.join(ROOT, 'languages');
const POT = path.join(LANG_DIR, `${DOMAIN}.pot`);
const SKIP_DIRS = new Set(['node_modules', 'languages', 'bin', '.git', 'vendor']);

// ---------------------------------------------------------------- extraction

const STR = String.raw`('(?:[^'\\]|\\.)*'|"(?:[^"\\]|\\.)*")`;
const CALLS = [
	{ re: new RegExp(String.raw`\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*${STR}`, 'g'), map: (m) => ({ msgid: m[1] }) },
	{ re: new RegExp(String.raw`\b(?:_x|_ex|esc_html_x|esc_attr_x)\(\s*${STR}\s*,\s*${STR}`, 'g'), map: (m) => ({ msgid: m[1], msgctxt: m[2] }) },
	{ re: new RegExp(String.raw`\b_n\(\s*${STR}\s*,\s*${STR}`, 'g'), map: (m) => ({ msgid: m[1], plural: m[2] }) },
	{ re: new RegExp(String.raw`\b_nx\(\s*${STR}\s*,\s*${STR}\s*,[^,]+,\s*${STR}`, 'g'), map: (m) => ({ msgid: m[1], plural: m[2], msgctxt: m[3] }) },
];

function unquote(literal) {
	const quote = literal[0];
	const body = literal.slice(1, -1);
	if (quote === "'") return body.replace(/\\(['\\])/g, '$1');
	return body.replace(/\\(["\\$])/g, '$1').replace(/\\n/g, '\n').replace(/\\t/g, '\t');
}

function walk(dir, out = []) {
	for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
		if (entry.isDirectory()) {
			if (!SKIP_DIRS.has(entry.name)) walk(path.join(dir, entry.name), out);
		} else if (/\.(php|js)$/.test(entry.name) || entry.name === 'block.json') {
			out.push(path.join(dir, entry.name));
		}
	}
	return out;
}

function extract() {
	const entries = new Map();
	const add = (e, ref, comment) => {
		const key = (e.msgctxt ? e.msgctxt + '\u0004' : '') + e.msgid;
		const found = entries.get(key) ?? { ...e, refs: [], comments: new Set() };
		found.refs.push(ref);
		if (comment) found.comments.add(comment);
		entries.set(key, found);
	};

	for (const file of walk(ROOT)) {
		const rel = path.relative(ROOT, file).replace(/\\/g, '/');
		if (rel.endsWith('.min.js')) continue;
		const src = fs.readFileSync(file, 'utf8');
		const lineOf = (index) => src.slice(0, index).split('\n').length;

		if (rel.endsWith('block.json')) {
			const json = JSON.parse(src);
			if (json.title) add({ msgid: json.title, msgctxt: 'block title' }, rel);
			if (json.description) add({ msgid: json.description, msgctxt: 'block description' }, rel);
			for (const k of json.keywords ?? []) add({ msgid: k, msgctxt: 'block keyword' }, rel);
			continue;
		}

		if (rel.startsWith('patterns/')) {
			const title = src.match(/^\s*\*\s*Title:\s*(.+)$/m);
			const desc = src.match(/^\s*\*\s*Description:\s*(.+)$/m);
			if (title) add({ msgid: title[1].trim(), msgctxt: 'Pattern title' }, rel);
			if (desc) add({ msgid: desc[1].trim(), msgctxt: 'Pattern description' }, rel);
		}

		// Page templates: WordPress translates the name with the theme text domain, no context.
		const template = src.match(/^\s*\*\s*Template Name:\s*(.+)$/m);
		if (template) add({ msgid: template[1].trim() }, rel);

		for (const { re, map } of CALLS) {
			re.lastIndex = 0;
			let m;
			while ((m = re.exec(src))) {
				const raw = map(m);
				const e = {};
				for (const [k, v] of Object.entries(raw)) if (v) e[k] = unquote(v);
				const line = lineOf(m.index);
				// A "translators:" comment on the same or one of the two previous lines.
				const near = src.split('\n').slice(Math.max(0, line - 3), line).join('\n');
				const comment = near.match(/translators:\s*([^*\n]+?)\s*(?:\*\/|$)/m)?.[1];
				add(e, `${rel}:${line}`, comment ? `translators: ${comment}` : null);
			}
		}
	}
	return [...entries.values()].sort((a, b) => a.refs[0].localeCompare(b.refs[0], 'en', { numeric: true }));
}

// ---------------------------------------------------------------- PO read/write

const esc = (s) => s.replace(/\\/g, '\\\\').replace(/"/g, '\\"').replace(/\n/g, '\\n').replace(/\t/g, '\\t');
const unesc = (s) => s.replace(/\\(.)/g, (_, c) => ({ n: '\n', t: '\t' })[c] ?? c);

function parsePo(text) {
	const entries = [];
	let header = {};
	let cur = null;
	let field = null;
	const flush = () => {
		if (!cur) return;
		if (cur.msgid === '' && !cur.msgctxt) {
			for (const line of (cur.msgstr[0] ?? '').split('\n')) {
				const i = line.indexOf(':');
				if (i > 0) header[line.slice(0, i).trim()] = line.slice(i + 1).trim();
			}
		} else if (cur.msgid !== undefined) {
			entries.push(cur);
		}
		cur = null;
	};
	for (const rawLine of text.split(/\r?\n/)) {
		const line = rawLine.trim();
		if (line.startsWith('#~')) continue;
		if (line === '' ) { flush(); continue; }
		if (line.startsWith('#')) {
			if (cur && cur.msgid !== undefined) flush();
			cur ??= { msgstr: [], comments: [] };
			cur.comments.push(rawLine);
			continue;
		}
		const m = line.match(/^(msgctxt|msgid_plural|msgid|msgstr(?:\[(\d+)\])?)\s+"(.*)"$/);
		cur ??= { msgstr: [], comments: [] };
		if (m) {
			if (m[1] === 'msgctxt' && cur.msgid !== undefined) { flush(); cur = { msgstr: [], comments: [] }; }
			if (m[1] === 'msgid' && cur.msgid !== undefined) { flush(); cur = { msgstr: [], comments: [] }; }
			field = m[1].startsWith('msgstr') ? ['msgstr', Number(m[2] ?? 0)] : [m[1] === 'msgid_plural' ? 'plural' : m[1]];
			setField(cur, field, unesc(m[3]));
		} else if (line.startsWith('"') && field) {
			setField(cur, field, getField(cur, field) + unesc(line.slice(1, -1)));
		}
	}
	flush();
	return { header, entries };
}
const getField = (o, f) => (f[0] === 'msgstr' ? o.msgstr[f[1]] : o[f[0]]) ?? '';
const setField = (o, f, v) => { if (f[0] === 'msgstr') o.msgstr[f[1]] = v; else o[f[0]] = v; };

function poEntry(e, msgstr = ['']) {
	const lines = [];
	for (const c of e.comments ?? []) lines.push(`#. ${c}`);
	for (const r of e.refs ?? []) lines.push(`#: ${r}`);
	if (e.msgctxt) lines.push(`msgctxt "${esc(e.msgctxt)}"`);
	lines.push(`msgid "${esc(e.msgid)}"`);
	if (e.plural) {
		lines.push(`msgid_plural "${esc(e.plural)}"`);
		const forms = msgstr.length > 1 ? msgstr : ['', ''];
		forms.forEach((s, i) => lines.push(`msgstr[${i}] "${esc(s ?? '')}"`));
	} else {
		lines.push(`msgstr "${esc(msgstr[0] ?? '')}"`);
	}
	return lines.join('\n');
}

function headerBlock(fields) {
	return ['msgid ""', 'msgstr ""', ...Object.entries(fields).map(([k, v]) => `"${k}: ${esc(v)}\\n"`)].join('\n');
}

// ---------------------------------------------------------------- commands

function pot() {
	const strings = extract();
	fs.mkdirSync(LANG_DIR, { recursive: true });
	const version = JSON.parse(fs.readFileSync(path.join(ROOT, 'package.json'), 'utf8')).version;
	const head = headerBlock({
		'Project-Id-Version': `Vaedor Base ${version}`,
		'MIME-Version': '1.0',
		'Content-Type': 'text/plain; charset=UTF-8',
		'Content-Transfer-Encoding': '8bit',
		'X-Domain': DOMAIN,
	});
	const body = strings.map((e) => poEntry({ ...e, comments: [...e.comments] })).join('\n\n');
	fs.writeFileSync(POT, `${head}\n\n${body}\n`);
	console.log(`${path.relative(ROOT, POT)}: ${strings.length} strings`);

	// Sync every .po: keep translations, add new strings, drop ones no longer in the code.
	for (const file of fs.readdirSync(LANG_DIR).filter((f) => f.endsWith('.po'))) {
		const po = parsePo(fs.readFileSync(path.join(LANG_DIR, file), 'utf8'));
		const old = new Map(po.entries.map((e) => [(e.msgctxt ? e.msgctxt + '\u0004' : '') + e.msgid, e.msgstr]));
		let missing = 0;
		const out = strings.map((e) => {
			const key = (e.msgctxt ? e.msgctxt + '\u0004' : '') + e.msgid;
			const msgstr = old.get(key);
			if (!msgstr || !msgstr.some(Boolean)) missing++;
			return poEntry({ ...e, comments: [...e.comments] }, msgstr);
		});
		fs.writeFileSync(path.join(LANG_DIR, file), `${headerBlock(po.header)}\n\n${out.join('\n\n')}\n`);
		console.log(`languages/${file}: ${strings.length - missing} translated, ${missing} missing`);
	}
}

const phpString = (s) => `'${s.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`;

function build() {
	for (const file of fs.readdirSync(LANG_DIR).filter((f) => f.endsWith('.po'))) {
		const locale = file.replace(/\.po$/, '');
		const { header, entries } = parsePo(fs.readFileSync(path.join(LANG_DIR, file), 'utf8'));
		const pluralForms = header['Plural-Forms'] ?? 'nplurals=2; plural=(n != 1);';
		const messages = {};
		const byScript = {};

		for (const e of entries) {
			if (!e.msgstr.some(Boolean)) continue;
			const key = (e.msgctxt ? e.msgctxt + '\u0004' : '') + e.msgid;
			messages[key] = e.plural ? e.msgstr.join('\0') : e.msgstr[0];
			for (const c of e.comments) {
				const ref = c.match(/^#:\s*(.+?\.js)(?::\d+)?$/)?.[1];
				if (ref) (byScript[ref] ??= {})[key] = e.msgstr;
			}
		}

		// PHP translation file (WordPress 6.5+). Keys: "context\4original", plurals joined by \0.
		const php = [
			'<?php',
			'// Generated by bin/i18n.mjs from ' + file + '. Do not edit; edit the .po file.',
			'return array(',
			`\t'domain' => ${phpString(DOMAIN)},`,
			`\t'language' => ${phpString(locale)},`,
			`\t'plural-forms' => ${phpString(pluralForms)},`,
			"\t'messages' => array(",
			...Object.entries(messages).map(
				([k, v]) => `\t\t${phpString(k).replace(/\u0004/g, "' . \"\\4\" . '").replace(/\0/g, "' . \"\\0\" . '")} => ${phpString(v).replace(/\0/g, "' . \"\\0\" . '")},`
			),
			'\t),',
			');',
			'',
		].join('\n');
		fs.writeFileSync(path.join(LANG_DIR, `${locale}.l10n.php`), php);

		// JED JSON per script; file name uses md5 of the script path relative to the theme.
		for (const [script, strings] of Object.entries(byScript)) {
			const data = {
				domain: 'messages',
				locale_data: { messages: { '': { domain: 'messages', lang: locale, 'plural-forms': pluralForms }, ...strings } },
			};
			const name = `${DOMAIN}-${locale}-${crypto.createHash('md5').update(script).digest('hex')}.json`;
			fs.writeFileSync(path.join(LANG_DIR, name), JSON.stringify(data) + '\n');
		}
		console.log(`languages/${locale}: ${Object.keys(messages).length} strings, ${Object.keys(byScript).length} JS file(s)`);
	}
}

const command = process.argv[2];
if (command === 'pot') pot();
else if (command === 'build') build();
else {
	console.log('Usage: node bin/i18n.mjs pot|build');
	process.exit(1);
}

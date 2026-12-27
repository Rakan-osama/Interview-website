import { build } from 'esbuild';
import fs from 'node:fs';
const outdir = 'public/assets/notes';
const result = await build({
    entryPoints: ['editor', 'reader', 'library','catalog'].map((entry) => 'resources/js/notes/' + entry + '.ts'),
    bundle: true,
    splitting: true,
    format: 'esm',
    target: 'es2022',
    minify: true,
    legalComments: 'linked',
    outdir,
    chunkNames: 'chunks/[name]-[hash]',
    metafile: true,
});
const generated = new Set(Object.keys(result.metafile.outputs));
for (const file of fs.readdirSync(outdir + '/chunks')) {
    const path = outdir + '/chunks/' + file;
    if (/^[\w-]+-[A-Z0-9]{8}\.js(?:\.LEGAL\.txt)?$/.test(file) && !generated.has(path)) fs.unlinkSync(path);
}
const libraries = Object.keys(result.metafile.inputs)
    .filter((p) => p.startsWith('node_modules/'))
    .map((p) => p.match(/^node_modules\/(?:@[^/]+\/)?[^/]+/)[0]);
const notices = [];
for (const folder of [...new Set(libraries)].sort()) {
    const file = fs.readdirSync(folder).find((f) => /^licen[sc]e(\.txt|\.md)?$/i.test(f));
    if (file) notices.push(folder.slice(13) + '\n' + fs.readFileSync(folder + '/' + file, 'utf8'));
}
fs.writeFileSync(outdir + '/LICENSES.txt', notices.join('\n\n'));

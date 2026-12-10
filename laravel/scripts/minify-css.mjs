import { transform } from 'esbuild';
import {
    readdir,
    readFile,
    writeFile
} from 'node:fs/promises';

import path from 'node:path';

const root = 'public/css';

const files = (await readdir(root))
    .filter(name =>
        name.endsWith('.css') &&
        !name.endsWith('.min.css')
    )
    .sort();

let totalBefore = 0;
let totalAfter = 0;

const outputs = [];

for (const name of files) {
    const source = path.join(root, name);

    const target = path.join(
        root,
        name.replace(/\.css$/, '.min.css')
    );

    const css = await readFile(source, 'utf8');

    const result = await transform(css, {
        loader: 'css',
        minify: true,
        sourcefile: source,
        legalComments: 'inline'
    });

    if (result.warnings.length) {
        console.warn(name, result.warnings);
        throw new Error('CSS warning: ' + name);
    }

    const before = Buffer.byteLength(css);
    const after = Buffer.byteLength(result.code);

    totalBefore += before;
    totalAfter += after;

    outputs.push({
        target,
        code: result.code
    });

    console.log(
        name,
        '| BEFORE:', before,
        '| AFTER:', after,
        '| SAVED:',
        (100 * (1 - after / before)).toFixed(2) + '%'
    );
}

for (const output of outputs) {
    await writeFile(
        output.target,
        output.code,
        'utf8'
    );
}

console.log('='.repeat(60));
console.log('TOTAL FILES:', files.length);
console.log('BEFORE:', totalBefore, 'bytes');
console.log('AFTER:', totalAfter, 'bytes');
console.log(
    'SAVED:',
    (100 * (1 - totalAfter / totalBefore))
        .toFixed(2) + '%'
);

console.log('PASS: CSS MINIFICATION');

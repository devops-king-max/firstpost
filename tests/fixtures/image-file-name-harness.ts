/**
 * Runs `parseImageFileName()` of `resources/js/lib/imageFileName.ts` over a corpus of file names and prints, for each,
 * the parsed parts and the reason it failed as JSON, so `ImageFileNameParityTest.php` can diff them against
 * `ParseImageFileName`.
 *
 * Node strips type annotations, so the source is loaded as-is.
 */
import fs from 'node:fs';
import path from 'node:path';
import { pathToFileURL } from 'node:url';

const [libFile, corpusFile] = process.argv.slice(2);

const { parseImageFileName } = await import(pathToFileURL(path.resolve(libFile)).href);

const answers = (JSON.parse(fs.readFileSync(corpusFile, 'utf8')) as string[]).map((name) => {
    const result = parseImageFileName(name);

    return { parts: result.parts, failure: result.failure };
});

console.log(JSON.stringify(answers));

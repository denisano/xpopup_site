import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

// Копирует PHP-эндпоинты демо (../data) в собранный сайт (dist/data).
// На PHP-хостинге статика из dist/ отдаётся вместе с этими эндпоинтами.
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const srcDir = path.resolve(root, '..', 'data');
const destDir = path.resolve(root, 'dist', 'data');

if (!fs.existsSync(srcDir)) {
  console.error('Legacy data directory not found:', srcDir);
  process.exit(1);
}

fs.mkdirSync(path.join(root, 'dist'), { recursive: true });
fs.cpSync(srcDir, destDir, { recursive: true });
console.log('Copied demo endpoints to dist/data');

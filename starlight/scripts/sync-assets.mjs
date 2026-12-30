import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

// Копирует статические ресурсы старого сайта (родительский каталог) в public/.
// Пока старый PHP-сайт и submodule assets/xpopup живут рядом, это единый
// источник ассетов: public/ генерируется при dev/build и не коммитится.
const starlightRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const legacyRoot = path.resolve(starlightRoot, '..');
const publicDir = path.join(starlightRoot, 'public');

function copyDir(src, dest) {
  if (!fs.existsSync(src)) {
    console.error('Missing legacy asset:', src);
    process.exit(1);
  }
  fs.mkdirSync(path.dirname(dest), { recursive: true });
  fs.cpSync(src, dest, { recursive: true, force: true });
}

fs.mkdirSync(publicDir, { recursive: true });

copyDir(path.join(legacyRoot, 'vendor'), path.join(publicDir, 'vendor'));
copyDir(path.join(legacyRoot, 'assets', 'images'), path.join(publicDir, 'assets', 'images'));
copyDir(path.join(legacyRoot, 'assets', 'resources'), path.join(publicDir, 'assets', 'resources'));
copyDir(path.join(legacyRoot, 'assets', 'js'), path.join(publicDir, 'assets', 'js'));
copyDir(
  path.join(legacyRoot, 'assets', 'xpopup', 'src'),
  path.join(publicDir, 'assets', 'xpopup', 'src')
);
copyDir(
  path.join(legacyRoot, 'assets', 'xpopup', 'dist'),
  path.join(publicDir, 'assets', 'xpopup', 'dist')
);
copyDir(path.join(legacyRoot, 'favicons'), path.join(publicDir, 'favicons'));

for (const file of ['favicon.ico', 'logo.svg', 'site.webmanifest']) {
  const src = path.join(legacyRoot, file);
  if (fs.existsSync(src)) {
    fs.copyFileSync(src, path.join(publicDir, file));
  }
}

// В старых page-JS пути ассетов относительные; на вложенных роутах Starlight
// они бы ломались. Переписываем на абсолютные (как и в сконвертированных md).
function rewriteJsFile(file) {
  const src = fs.readFileSync(file, 'utf8');
  let out = src
    .replace(/(["'`])(assets|data|favicons)\//g, '$1/$2/')
    .replace(/(["'`])(logo\.svg|favicon\.ico|site\.webmanifest)/g, '$1/$2')
    .replace(
      /index\.php\?page=([a-z0-9_\-\/]+)(#[^"'\s<]*)?/gi,
      (m, page, hash) => (page === 'home' ? '/' + (hash || '') : '/' + page + '/' + (hash || ''))
    );
  if (out !== src) fs.writeFileSync(file, out);
}

function walkJs(dir) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const p = path.join(dir, entry.name);
    if (entry.isDirectory()) walkJs(p);
    else if (p.endsWith('.js')) rewriteJsFile(p);
  }
}

walkJs(path.join(publicDir, 'assets', 'js'));

console.log('Synced legacy assets to public/');

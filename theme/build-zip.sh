#!/usr/bin/env bash
# Produit theme/dist/odlp-theme.zip, prêt pour Apparence › Thèmes › Ajouter › Téléverser.
# Usage : ./theme/build-zip.sh   (depuis n'importe quel dossier)
set -euo pipefail

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SRC="$HERE/odlp-theme"
DIST="$HERE/dist"
OUT="$DIST/odlp-theme.zip"

# 1. Vérification de la syntaxe PHP si php est disponible.
if command -v php >/dev/null 2>&1; then
  echo "Vérification PHP…"
  while IFS= read -r -d '' f; do
    php -l "$f" >/dev/null || { echo "Erreur de syntaxe : $f" >&2; exit 1; }
  done < <(find "$SRC" -name '*.php' -print0)
fi

# 2. Archive : le dossier racine du zip doit s'appeler odlp-theme/.
mkdir -p "$DIST"
rm -f "$OUT"
cd "$HERE"
if command -v zip >/dev/null 2>&1; then
  zip -rq -X "$OUT" odlp-theme \
    -x '*/.DS_Store' -x '*/.git*' -x '*/node_modules/*' -x '*/Thumbs.db'
else
  # Repli sans la commande zip (PHP ZipArchive).
  php -r '
    $src = $argv[1]; $out = $argv[2];
    $z = new ZipArchive();
    if ($z->open($out, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) { exit(1); }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
      $rel = "odlp-theme/" . substr($f->getPathname(), strlen($src) + 1);
      if (preg_match("#/(\.DS_Store|\.git.*|Thumbs\.db)$#", $rel)) { continue; }
      $z->addFile($f->getPathname(), $rel);
    }
    $z->close();
  ' "$SRC" "$OUT"
fi

echo "Créé : $OUT ($(du -h "$OUT" | cut -f1))"

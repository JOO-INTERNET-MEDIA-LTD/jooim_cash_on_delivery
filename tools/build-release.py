from pathlib import Path
import hashlib
import zipfile

root = Path(__file__).resolve().parent.parent
files = [root / 'jooim_cash_on_delivery.php', root / 'index.php', root / 'LICENSE']
for directory in ('classes', 'controllers', 'views', 'translations', 'upgrade'):
    if (root / directory).exists():
        files += [p for p in (root / directory).rglob('*') if p.is_file()]
output = root / 'dist' / 'jooim_cash_on_delivery-v1.00.00.zip'
output.parent.mkdir(exist_ok=True)
with zipfile.ZipFile(output, 'w', zipfile.ZIP_DEFLATED) as archive:
    for path in sorted(files):
        archive.write(path, 'jooim_cash_on_delivery/' + path.relative_to(root).as_posix())
output.with_suffix('.zip.sha256').write_text(hashlib.sha256(output.read_bytes()).hexdigest() + '  ' + output.name + '\n')
print(output)

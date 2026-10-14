"""Fetch only official tagged sources into the ignored native-test cache.

Run tests/upstream.php afterwards to verify its pinned SHA256 hashes and execute
selected native code. No full shop, database or production dependency is installed.
"""
from pathlib import Path
import subprocess

root = Path(__file__).resolve().parent.parent
for version in ('8.0.0', '8.2.0', '9.0.0', '9.1.5', '9.2.0'):
    for source in ('classes/Cart.php', 'classes/Translate.php', 'controllers/front/OrderController.php'):
        target = root / '.local/upstream' / version / source
        if not target.is_file():
            url = 'https://raw.githubusercontent.com/PrestaShop/PrestaShop/' + version + '/' + source
            body = subprocess.check_output(['curl', '--fail', '--silent', '--show-error', '--location', '--max-time', '20', url])
            if not body.startswith(b'<?php'):
                raise RuntimeError('Unexpected official source response: ' + source)
            target.parent.mkdir(parents=True, exist_ok=True)
            target.write_bytes(body)
        print(version + '/' + source)

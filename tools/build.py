"""Allowlisted, reproducible PrestaShop installation ZIP and SHA-256."""
import hashlib
import json
from pathlib import Path
import re
import sys
import zipfile
root = Path(__file__).resolve().parents[1]
# Static configuration explanations must match the reviewed sources.
import subprocess
subprocess.run(['python3', str(root/'tools/manual/build.py')], check=True)
subprocess.run(['php', str(root/'tools/manual/test.php')], check=True)
version = re.search(r"\$this->version = '([0-9.]+)'", (root/'jooim_cookie_banner.php').read_text()).group(1)
files = [root/name for name in ['jooim_cookie_banner.php','index.php','README.md','LICENSE','config.xml','logo.png']]
for directory in ['classes', 'controllers', 'views', 'translations', 'gtm', 'upgrade']:
    files.extend(p for p in (root/directory).rglob('*') if p.is_file() and p.suffix in ['.php','.tpl','.css','.svg','.js','.json', '.xlf','.md'])
files.extend(root.glob('README.*.md'))
dist = root/'dist'/('audit-candidate' if '--candidate' in sys.argv else '')
dist.mkdir(parents=True, exist_ok=True)
archive = dist/('jooim_cookie_banner-'+version+'.zip')
with zipfile.ZipFile(archive,'w',zipfile.ZIP_DEFLATED) as output:
    for source in sorted(files):
        assert not source.is_symlink()
        item = zipfile.ZipInfo('jooim_cookie_banner/'+source.relative_to(root).as_posix(), (2026,1,1,0,0,0))
        item.compress_type = zipfile.ZIP_DEFLATED
        item.external_attr = 0o100644 << 16
        output.writestr(item, source.read_bytes())
with zipfile.ZipFile(archive) as check:
    assert check.testzip() is None
    assert all(name.startswith('jooim_cookie_banner/') and not any(part in name.split('/') for part in ['docs','dist','.git','tests','tools']) for name in check.namelist())
digest = hashlib.sha256(archive.read_bytes()).hexdigest()
(archive.with_suffix('.zip.sha256')).write_text(digest+'  '+archive.name+'\n')
print(archive.name+'  '+digest)

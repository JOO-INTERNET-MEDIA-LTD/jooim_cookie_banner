#!/usr/bin/env python3
"""Ensure documentation quality gates reject intentionally damaged synthetic copies."""
import contextlib,importlib.util,io,json,shutil,tempfile
from pathlib import Path
here=Path(__file__).resolve().parent
spec=importlib.util.spec_from_file_location('validator',here/'check.py');validator=importlib.util.module_from_spec(spec);spec.loader.exec_module(validator)
root=validator.ROOT
with tempfile.TemporaryDirectory(prefix='joobox-doc-check-') as directory:
 copy=Path(directory)
 for file in list(root.glob('README*.md'))+[root/'LICENSE',root/'config.xml']:shutil.copyfile(file,copy/file.name)
 for name in ['translations','views/manual','gtm']:
  if (root/name).exists():shutil.copytree(root/name,copy/name)
 def passed():
  with contextlib.redirect_stdout(io.StringIO()):return validator.check(copy)
 assert passed(),'Undamaged fixture must pass'
 guide=copy/'README.sk.md';original=guide.read_text();manual=copy/'views/manual/sk.json';manual_original=manual.read_text()
 mutations=[lambda s:s.replace('<!-- user-guide:overview -->','',1),lambda s:s.replace('(README.fr.md)','(missing-guide.md)',1),lambda s:s.replace(validator.make.VERSION,'99.88.77',1),lambda s:s.replace(validator.make.MODULE,'wrong_module',1),lambda s:s+'\n\ufffd\n']
 for mutate in mutations:
  guide.write_text(mutate(original));assert not passed(),'Damaged README accepted';guide.write_text(original)
 guide.unlink();assert not passed(),'Missing README accepted';guide.write_text(original)
 payload=json.loads(manual_original);payload['sections'][0]['text']='Incorrect documentation';manual.write_text(json.dumps(payload));assert not passed(),'Divergent Manual accepted';manual.write_text(manual_original)
 assert passed(),'Restored fixture must pass'
 print('PASS 9 documentation-validator positive/negative checks')

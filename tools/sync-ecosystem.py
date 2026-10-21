"""Synchronize or check the explicitly shared protocol/provider/UI files. No Git operations."""
from pathlib import Path
import argparse,hashlib
p=argparse.ArgumentParser();p.add_argument('--write',action='store_true');p.add_argument('--check',action='store_true');args=p.parse_args()
root=Path(__file__).resolve().parents[1];base=root.parent
repos=['jooim_cookie_banner','jooim_ga4_v2','jooim_facebook_pixel','jooim_heureka_conversion']
files=['classes/JooboxTranslations.php','views/js/admin.js','views/js/consent-provider.js','classes/JooboxAdminUi.php','docs/ecosystem/consent-contract.md','docs/ecosystem/ui-standard.md']
for repo in repos:
 for name in files:
  source=root/name;target=base/repo/name
  if args.write and source!=target:target.parent.mkdir(parents=True,exist_ok=True);target.write_bytes(source.read_bytes())
  if not target.exists() or source.read_bytes()!=target.read_bytes():raise SystemExit('OUT OF SYNC: '+repo+'/'+name)
print('PASS: protocol 2.1 and shared sources synchronized in four repositories')

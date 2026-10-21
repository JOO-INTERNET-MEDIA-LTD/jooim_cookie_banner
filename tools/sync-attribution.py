"""Check/synchronize the vendored standalone footer attribution manager. No Git operations."""
from pathlib import Path
import argparse
parser=argparse.ArgumentParser();parser.add_argument('--write',action='store_true');parser.add_argument('--check',action='store_true');args=parser.parse_args()
root=Path(__file__).resolve().parents[1]
modules=['jooim_cash_on_delivery','jooim_cookie_banner','jooim_dbcleaner','jooim_facebook_pixel','jooim_facebook_xmlfeed','jooim_ga4_v2','jooim_google_xmlfeed','jooim_gpwebpay','jooim_heureka_conversion','jooim_heureka_xmlfeed','jooim_withdrawal','jooim_socialfloat']
relative='views/templates/hook/joobox-attribution-script.tpl'
source=(root/relative).read_bytes()
for name in modules:
 target=root.parent/name/relative
 if args.write and name!=root.name:target.parent.mkdir(parents=True,exist_ok=True);target.write_bytes(source)
 if not target.exists() or target.read_bytes()!=source:raise SystemExit('OUT OF SYNC: '+name)
print('PASS: one attribution manager synchronized across '+str(len(modules))+' independently installed modules')

"""Exercise real CSV export and ensure an interrupted DB read cannot emit a success CSV."""
from pathlib import Path
import csv,io,json,subprocess
r=Path(__file__).resolve().parents[1]
p=subprocess.run(['php','tests/export-fixture.php'],cwd=r,check=True,capture_output=True)
assert not p.stderr,p.stderr
text=p.stdout.decode('utf-8-sig');rows=list(csv.DictReader(io.StringIO(text)))
assert len(rows)==1
row=rows[0];assert row['shop_id']=='1' and row['customer_id_at_receipt']=='23'
assert row['analytics']=='1' and row['marketing']=='0'
assert json.loads(row['policy_snapshot_json'])['texts']['message']=='Synthetic, quoted "policy"\nSecond line'
failed=subprocess.run(['php','tests/export-fixture.php','--failure'],cwd=r,check=True,capture_output=True)
assert not failed.stderr,failed.stderr
assert not failed.stdout.startswith(b'\xef\xbb\xbf')
assert b'Unable to export records' in failed.stdout
print('PASS: actual CSV export, UTF-8/quote/newline roundtrip, choices, policy snapshot and failure atomicity')

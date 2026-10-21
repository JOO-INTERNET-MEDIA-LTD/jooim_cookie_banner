"""Validate catalogs and report unchanged English values without claiming linguistic review."""
from pathlib import Path
import json,re,xml.etree.ElementTree as ET
root=Path(__file__).resolve().parents[1]
def unique(pairs):
 result={}
 for k,v in pairs:
  if k in result:raise ValueError('Duplicate JSON key: '+k)
  result[k]=v
 return result
english=json.loads((root/'translations/en.json').read_text(encoding='utf-8'),object_pairs_hook=unique)
report={}
placeholder=re.compile(r'%(?:[a-zA-Z_][a-zA-Z_0-9]*%|(?:\d+\$)?[sdif])')
for p in sorted((root/'translations').glob('*.json')):
 data=json.loads(p.read_text(encoding='utf-8'),object_pairs_hook=unique)
 assert set(data)==set(english),(p.name,'Key mismatch')
 for key,source in english.items():
  assert isinstance(data[key],str) and data[key],(p.name,key,'Empty/non-string')
  assert sorted(placeholder.findall(source))==sorted(placeholder.findall(data[key])),(p.name,key,'Placeholder mismatch')
 report[p.stem]={'keys':len(data),'unchanged_english_keys':[k for k,v in english.items() if data[k]==v]}
for p in (root/'translations').rglob('*.xlf'):
 doc=ET.parse(str(p));ns={'x':'urn:oasis:names:tc:xliff:document:1.2'}
 units=doc.findall('.//x:trans-unit',ns);assert units,p
 assert len(set(x.get('resname') for x in units))==len(units),p
 for unit in units:
  assert unit.find('x:source',ns).text and unit.find('x:target',ns).text,p
out=root/'docs/appearance-localization';out.mkdir(parents=True,exist_ok=True)
(out/'validated-coverage.json').write_text(json.dumps(report,ensure_ascii=False,indent=2)+'\n')
print('PASS: UTF-8, unique keys, complete key sets, placeholders and XLIFF structure; '+str(len(report))+' catalogs. Unchanged English values are listed locally; this is not linguistic certification.')

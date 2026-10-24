#!/usr/bin/env python3
"""Documentation freshness, link, locale, structure and technical-contract checks. No network."""
import collections,csv,hashlib,importlib.util,json,re,subprocess,sys
from pathlib import Path
from urllib.parse import unquote,urlsplit
HERE=Path(__file__).resolve().parent
spec=importlib.util.spec_from_file_location('readme_make',HERE/'make.py');make=importlib.util.module_from_spec(spec);spec.loader.exec_module(make)
ROOT=make.ROOT
REQUIRED='en fr de pl cs sk es it pt nl lb da sv nb fi uk bg hr et el hu ga lv lt mt ro sl is'.split()
TOKENS={'jooim_cookie_banner':['Google Consent Mode v2','Basic','Advanced','Cookiebot','CSV','GTM','ad_user_data','ad_personalization'], 'jooim_ga4_v2':['GA4','G-…','Basic','Advanced','Cookiebot','DebugView','User-ID','refund','scroll','user_engagement'], 'jooim_heureka_conversion':['Heureka.sk','Heureka.cz','OCM v2','36','Basic/Base64','ITEM_ID','XML','?hgtid=test','HTTP 201','HTTP 401']}
def check(root=ROOT):
 data=json.loads((HERE/'locales.json').read_text());errors=[];rows=[]
 english={k:v for k,v in data['en'].items() if k!='source_revision'}
 revision=hashlib.sha256(json.dumps(english,ensure_ascii=False,sort_keys=True).encode()).hexdigest()
 def require(ok,msg):
  if not ok:errors.append(msg)
 require(set(data)==set(REQUIRED),'Required canonical language set mismatch')
 import xml.etree.ElementTree as ET
 require(ET.parse(str(root/'config.xml')).getroot().findtext('version')==make.VERSION,'Module/config.xml version mismatch')
 for lang,entry in data.items():
  start_errors=len(errors)
  require(entry.get('source_revision')==revision,'Translation source revision needs review: '+lang)
  path=root/make.target(lang)
  if not path.exists():
   errors.append('Missing '+path.name);rows.append({'module':make.MODULE,'locale':lang,'canonical':lang,'readme':path.name,'sections':'0/15','status':'FAIL'});continue
  text=path.read_text();guide=text.split('<a id="technical-reference">',1)[0]
  expected=make.render(data,lang)
  require(guide.rstrip()==expected.rstrip(),'README differs from source: '+lang)
  payload=json.loads((root/'views/manual'/(lang+'.json')).read_text()) if (root/'views/manual'/(lang+'.json')).exists() else None
  require(payload==make.manual_payload(data,lang),'Manual differs from README source: '+lang)
  markers=re.findall(r'<!-- user-guide:([a-z]+) -->',guide)
  require(markers==make.SECTIONS+['example'],'Missing/duplicate sections: '+lang)
  require('`'+make.MODULE+'` · `'+make.VERSION+'`' in guide,'Wrong module/version: '+lang)
  for token in TOKENS[make.MODULE]:require(token in guide,'Missing technical token '+token+': '+lang)
  require('\ufffd' not in text and '\x00' not in text,'Invalid encoding: '+lang)
  require(not any(x in text for x in ['Ã©','â€™','Ð¡']),'Possible mojibake: '+lang)
  for code in data:require(']('+make.target(code)+')' in guide,'Missing language navigation '+lang+'→'+code)
  for section in make.SECTIONS:
   current=entry['modules'][make.MODULE].get(section,entry['common'].get(section,''))
   english=data['en']['modules'][make.MODULE].get(section,data['en']['common'].get(section,''))
   require(bool(current.strip()),'Empty section '+lang+':'+section)
   if lang!='en':require(current!=english,'Untranslated whole section '+lang+':'+section)
  for method in re.findall(r'JooboxConsent\.([A-Za-z]+)\(',guide):require(method in ['getState','allowed','register','subscribe','receipt','diagnostics','open','withdraw'],'Unknown consent method '+method)
  # Validate all local links in the complete README, including the preserved English reference.
  for href in re.findall(r'\]\(([^)\s]+)\)',text):
   if urlsplit(href).scheme or href.startswith('//'):continue
   rel,_,anchor=unquote(href).partition('#');target=(path.parent/rel).resolve() if rel else path
   require(target.is_file(),'Broken local link '+path.name+': '+href)
   if anchor and target.is_file():
    target_text=target.read_text()
    ids=set(re.findall(r'id="([^"]+)"',target_text))
    for heading in re.findall(r'^#+\s+(.+)',target_text,re.M):
     slug=re.sub(r'[^\w\- ]','',heading.replace('`','').lower()).replace(' ','-');ids.add(slug)
    require(anchor in ids,'Broken anchor '+path.name+': '+href)
  rows.append({'module':make.MODULE,'locale':lang,'canonical':lang,'readme':path.name,'sections':'15/15','status':'PASS' if len(errors)==start_errors else 'FAIL'})
 # Include regional variants actually documented by the installed catalogs, not just common languages.
 locales=set(make.ALIASES)
 for file in (root/'translations').glob('*.json'):locales.add(file.stem.lower())
 for file in (root/'translations').rglob('*.xlf'):
  if re.fullmatch('[a-z]{2,3}(?:-[A-Z]{2})?',file.parent.name):locales.add(file.parent.name.lower())
 for locale in sorted(locales-set(data)):
  canonical=make.ALIASES.get(locale,locale.split('-')[0]);canonical={'no':'nb','nn':'nb'}.get(canonical,canonical)
  require(canonical in data,'Missing documented locale '+locale)
  rows.append({'module':make.MODULE,'locale':locale,'canonical':canonical,'readme':make.target(canonical),'sections':'15/15','status':'ALIAS'})
 out=root/'docs';out.mkdir(exist_ok=True)
 with (out/'readme-coverage.csv').open('w') as f:
  writer=csv.DictWriter(f,fieldnames=['module','locale','canonical','readme','sections','status']);writer.writeheader();writer.writerows(rows)
 report={'module':make.MODULE,'version':make.VERSION,'canonical_languages':len(data),'locale_rows':len(rows),'errors':errors,'native_speaker_review':False,'linguistic_certification':False,'source_sha256':hashlib.sha256((HERE/'locales.json').read_bytes()).hexdigest()}
 (out/'readme-validation.json').write_text(json.dumps(report,ensure_ascii=False,indent=2)+'\n')
 print(json.dumps(report,ensure_ascii=False))
 return not errors
if __name__=='__main__':sys.exit(0 if check() else 1)

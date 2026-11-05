#!/usr/bin/env python3
"""Render public multilingual user guides from reviewed local documentation messages."""
import json,re,sys
from pathlib import Path
ROOT=Path(__file__).resolve().parents[2]
DATA=Path(__file__).with_name('locales.json')
SECTIONS=['overview','features','requirements','platforms','installation','configuration','consent','usage','verification','troubleshooting','limitations','faq','updates','license','support']
NAMES={'jooim_cookie_banner':'GDPR Cookie Consent & Google Consent Mode v2','jooim_ga4_v2':'Google Analytics 4 – Ecommerce Tracking','jooim_heureka_conversion':'Heureka Conversion Tracking'}
MODULE=next(n for n in NAMES if (ROOT/(n+'.php')).exists())
VERSION=re.search(r"\$this->version = '([^']+)'",(ROOT/(MODULE+'.php')).read_text()).group(1)
ALIASES={'en-us':'en','en-ca':'en','en-ie':'en','fr-fr':'fr','fr-be':'fr','fr-ca':'fr','fr-lu':'fr','de-de':'de','de-be':'de','de-lu':'de','nl-nl':'nl','nl-be':'nl','lb-lu':'lb','nb-no':'nb','no':'nb','nn':'nb','nn-no':'nb','is-is':'is'}
def target(lang):return 'README.md' if lang=='en' else 'README.'+lang+'.md'
def render(data,lang):
 entry=data[lang];common=entry['common'];specific=entry['modules'][MODULE];nav=' · '.join('['+data[code]['name']+']('+target(code)+')' for code in data)
 regional=' · '.join('`'+code+'` → ['+data[lang]['name']+']('+target(lang)+')' for code,lang in ALIASES.items())
 lines=['# '+NAMES[MODULE],'',nav,'',regional,'','`'+MODULE+'` · `'+VERSION+'`','',common['scope'],'']
 for i,key in enumerate(SECTIONS):
  lines+=['<!-- user-guide:'+key+' -->','## '+entry['headings'][i],'']
  body=specific.get(key,common.get(key,''))
  if key=='platforms':body=common['platforms']
  if key=='support':body+='\n\n[JOO INTERNET MEDIA LTD](https://joobox.eu/) · [Joobox](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/'+MODULE+')'
  if key=='license':body+='\n\n[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)'
  lines += [body,'']
 # Technical examples deliberately identical in every language. Never grant on page load.
 lines+=['<!-- user-guide:example -->','```text','PrestaShop 8.x / 9.x',MODULE+' '+VERSION,'```','']
 if MODULE=='jooim_cookie_banner':lines+=['```js',"window.JooboxConsent.getState('analytics');",'window.JooboxConsent.open();','window.JooboxConsent.withdraw();','```','']
 elif MODULE=='jooim_ga4_v2':lines+=['```js','window.jooboxGa4.diagnostics();','```','', '`page_view` · `view_item` · `view_cart` · `begin_checkout` · `add_to_cart` · `remove_from_cart` · `purchase`','']
 else:lines+=['```text','?hgtid=test',"heureka('authenticate', CONVERSION_KEY)",'HTTP 201 / HTTP 401','ITEM_ID','```','']
 lines+=['[English](README.md#technical-reference)','']
 return '\n'.join(lines)
def overview_manual_payload(data,lang):
 entry=data[lang];common=entry['common'];specific=entry['modules'][MODULE]
 return {'language':lang,'title':entry['manual'],'settings':entry['settings'],
         'scope':common['scope'],'examples':{'jooim_cookie_banner':"window.JooboxConsent.getState('analytics');\nwindow.JooboxConsent.open();\nwindow.JooboxConsent.withdraw();",'jooim_ga4_v2':'window.jooboxGa4.diagnostics();','jooim_heureka_conversion':"?hgtid=test\nheureka('authenticate', CONVERSION_KEY)\nHTTP 201 / HTTP 401\nITEM_ID"}[MODULE],'sections':[{'id':key,'title':entry['headings'][i],
         'text':specific.get(key,common.get(key,''))} for i,key in enumerate(SECTIONS)]}
def manual_payload(data,lang):
 import importlib.util
 spec=importlib.util.spec_from_file_location('setting_manual',ROOT/'tools/manual/build.py')
 builder=importlib.util.module_from_spec(spec);spec.loader.exec_module(builder)
 result=overview_manual_payload(data,lang)
 result['configuration']=builder.payload(ROOT,MODULE,lang)
 return result

def main():
 data=json.loads(DATA.read_text());check='--check' in sys.argv
 for lang in data:
  path=ROOT/target(lang);content=render(data,lang)
  if lang=='en':
   previous=path.read_text()
   marker='<!-- preserved-technical-reference -->'
   if marker in previous:previous=previous.split(marker,1)[1].lstrip('\n')
   content+='\n<a id="technical-reference"></a>\n\n'+marker+'\n\n'+previous
  payload=ROOT/'views'/'manual'/(lang+'.json')
  serialized=json.dumps(manual_payload(data,lang),ensure_ascii=False,indent=2)+'\n'
  if check:
   assert payload.exists() and payload.read_text()==serialized,'Stale Manual: '+payload.name
  else:
   payload.parent.mkdir(parents=True,exist_ok=True);payload.write_text(serialized)
  if check:
   assert path.exists() and path.read_text()==content,'Stale generated user guide: '+path.name
  else:path.write_text(content)
 print(('PASS' if check else 'Rendered')+' '+str(len(data))+' user guides for '+MODULE)
if __name__=='__main__':main()

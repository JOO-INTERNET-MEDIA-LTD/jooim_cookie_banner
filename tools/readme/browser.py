#!/usr/bin/env python3
"""Real rendered admin tabs, synthetic PHP services; no vendor requests."""
from pathlib import Path
import html,json,re,subprocess,tempfile
root=Path(__file__).resolve().parents[2]
subprocess.run(['php','tools/readme/preview.php'],cwd=root,check=True)
body=(root/'docs/manual-admin-preview.html').read_text()
# Inline only local admin scripts. No consent/tracking/vendor engine executes here.
body=re.sub(r'<script[^>]*src="([^"]+)"[^>]*>\s*</script>',lambda m:'<script>'+Path(m.group(1).split('?',1)[0].replace('file://','')).read_text()+'</script>',body)
check='''
window.addEventListener('load',()=>{try{
let n=0;const check=(v,s)=>{n++;if(!v)throw Error(s)};
let tabs=[...document.querySelectorAll('[role=tab]')];let manual=tabs.find(t=>t.textContent==='Manuál');
check(!!manual,'Localized Manual tab');
check(getComputedStyle(manual).borderRadius==='0px','Underline tabs, not rounded action buttons');
manual.click();let panel=document.getElementById(manual.getAttribute('aria-controls'));
check(!panel.hidden&&manual.getAttribute('aria-selected')==='true','Manual active');
check(panel.querySelectorAll('h4').length===15,'All Manual sections');
check(panel.querySelector('h3').textContent==='Manuál','Translated heading');
check(!panel.querySelector('form,input,button[type=submit]'),'Read-only documentation');
check(!document.querySelector('form form'),'No nested forms');
let ids=[...document.querySelectorAll('[id]')].map(x=>x.id);check(ids.length===new Set(ids).size,'Unique IDs');
manual.dispatchEvent(new KeyboardEvent('keydown',{key:'Home',bubbles:true}));
check(tabs[0].getAttribute('aria-selected')==='true'&&panel.hidden,'Keyboard returns to settings');
check(document.documentElement.scrollWidth<=innerWidth,'No page overflow');
document.getElementById('result').textContent=JSON.stringify({pass:true,checks:n});
}catch(e){document.getElementById('result').textContent=JSON.stringify({pass:false,error:e.message})}});
'''
chrome='/Applications/Google Chrome.app/Contents/MacOS/Google Chrome'
for width in [1440,390]:
 path=root/'docs'/('manual-browser-'+str(width)+'.html');path.write_text(body+'<pre id="result"></pre><script>'+check+'</script>')
 with tempfile.TemporaryDirectory(prefix='manual-browser-') as profile:
  run=subprocess.run([chrome,'--headless','--no-sandbox','--no-first-run','--disable-background-networking','--user-data-dir='+profile,'--window-size='+str(width)+',1400','--virtual-time-budget=1500','--dump-dom',path.as_uri()],capture_output=True,text=True,timeout=45)
  match=re.search(r'<pre id="result">(.*?)</pre>',run.stdout);result=json.loads(html.unescape(match.group(1))) if match else {'pass':False,'error':'No result'}
  print(root.name,width,json.dumps(result));assert result['pass']

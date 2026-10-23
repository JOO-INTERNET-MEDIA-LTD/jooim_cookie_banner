"""Validate real ecosystem footer sources and exercise them together in local Chrome.

No storefront, network, tracking or Git mutations. Browser fixtures stay in ignored docs.
"""
from pathlib import Path
import hashlib
import html
import json
import re
import subprocess
import tempfile

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / 'docs/footer-fixes'
MANAGER = 'views/templates/hook/joobox-attribution-script.tpl'
FILES = {
    'cash_on_delivery': 'footer_attribution.tpl', 'dbcleaner': 'footer_attribution.tpl',
    'facebook_pixel': 'footer_attribution.tpl', 'facebook_xmlfeed': 'footer.tpl',
    'ga4_v2': 'footer.tpl', 'gpwebpay': 'footer_attribution.tpl',
    'heureka_conversion': 'footer.tpl', 'heureka_xmlfeed': 'footer.tpl',
    'withdrawal': 'footer-attribution.tpl', 'cookie_banner': 'consent.tpl',
    'socialfloat': 'footer_attribution.tpl',
}
canonical = (ROOT / MANAGER).read_text()
blocks, scripts = {}, {}
for suffix in list(FILES) + ['google_xmlfeed']:
    name = 'jooim_' + suffix
    repo = ROOT.parent / name
    assert (repo / MANAGER).read_text() == canonical, name + ': manager mismatch'
    scripts[name] = canonical.replace('{literal}', '').replace('{/literal}', '').replace('<script>', '').replace('</script>', '')
    source = (repo / ('views/templates/hook/' + FILES[suffix])).read_text() if suffix in FILES else (repo / (name + '.php')).read_text()
    match = re.search(r'<(div|p|span)\b[^>]*data-jooim-attribution="' + name + r'"[^>]*>.*?</\1>', source, re.S)
    assert match, name + ': dedicated credit missing'
    block = match.group(0)
    assert 'jooim-joobox-attribution' in block, name + ': shared class missing'
    assert 'href="https://joobox.eu/" target="_blank" rel="noopener noreferrer"' in block, name + ': link mismatch'
    assert 'opacity:' not in block, name + ': reduced legibility'
    assert 'views/templates/hook/joobox-attribution-script.tpl' in source, name + ': manager not included'
    if suffix == 'google_xmlfeed':
        # Only evaluate the HTML fragments surrounding this fixed translation call.
        block = block.replace("'\n            . $this->jt('PrestaShop module by') . '", 'PrestaShop modul od')
        block = block.replace("'\n            . '", '')
    else:
        block = re.sub(r"\{l s='PrestaShop module by'[^}]*\}", 'PrestaShop modul od', block)
        block = re.sub(r'\{\$(?:joobox_ga4_footer|jooim_hc_attribution|joobox_credit|joo_labels.attribution)[^}]*\}', 'PrestaShop modul od', block)
    assert '{' not in block and '$this' not in block, name + ': unresolved test markup'
    blocks[name] = block

# Ensure the new English source resolves through the correct legacy template domain.
key = hashlib.md5(b'PrestaShop module by').hexdigest()
for name in ['jooim_dbcleaner', 'jooim_gpwebpay']:
    for locale, expected in [('en', 'PrestaShop module by'), ('sk', 'PrestaShop modul od')]:
        catalog = (ROOT.parent / name / 'translations' / (locale + '.php')).read_text()
        assert re.search(r'footer_attribution_' + key + r"'\] = '" + expected + "';", catalog), (name, locale)

# Run only the actual GP webpay footer methods inside harmless platform doubles.
gp = (ROOT.parent / 'jooim_gpwebpay/jooim_gpwebpay.php').read_text()
methods = gp[gp.index('    private function registerFooterAttributionHook()'):gp.index('    protected function getJooboxSupportUrl()')]
fixture = '''<?php
class Hook { public static function getIdByName($name) { return 1; } }
class AttributionProbe {
 public $active = true; public $context; public $hooks = [];
 public function registerHook($name) { $this->hooks[] = $name; return true; }
 public function display($file, $template) { return 'credit'; }
 public function register() { return $this->registerFooterAttributionHook(); }
''' + methods + '''}
class SmartyProbe { public function assign($values) {} }
foreach ([false, true] as $afterFirst) {
 $p = new AttributionProbe(); $p->context = (object)['smarty' => new SmartyProbe()];
 if (!$p->register() || $p->hooks !== ['displayFooter']) { exit(1); }
 $first = $afterFirst ? $p->hookDisplayFooterAfter([]) : $p->hookDisplayFooter([]);
 $second = $afterFirst ? $p->hookDisplayFooter([]) : $p->hookDisplayFooterAfter([]);
 if ($first !== 'credit' || $second !== '') { exit(2); }
}
$p = new AttributionProbe(); $p->active = false;
if ($p->hookDisplayFooter([]) !== '') { exit(3); }
echo "PASS GP footer registration, hook order, inactive state and server duplicate guard\\n";
'''
OUT.mkdir(parents=True, exist_ok=True)
php = OUT / 'gp-footer-probe.php'
php.write_text(fixture)
subprocess.run(['php', str(php)], check=True)

js = '''
const blocks=BLOCKS, scripts=SCRIPTS, names=Object.keys(blocks);
let checks=0;function check(ok,label){checks++;if(!ok)throw Error(label);}
const fixture=document.getElementById('fixture');
function visible(n){for(let e=n;e;e=e.parentElement){const s=getComputedStyle(e);if(e.hidden||s.display==='none'||s.visibility==='hidden')return false;}return true;}
function credits(){return [...fixture.querySelectorAll('[data-jooim-attribution]')].filter(visible);}
for(let i=0;i<names.length;i++){
 const order=names.slice(i).concat(names.slice(0,i));
 fixture.innerHTML=order.map(n=>blocks[n]).join('')+'<button id="control">Cookie settings</button>';
 order.forEach(n=>new Function(scripts[n])());
 JooboxAttribution.reconcile();
 check(credits().length===1,'One visible actual module credit, order '+i);
 check(credits()[0].dataset.jooimAttribution===order[0],'Deterministic owner '+i);
 check(credits()[0].textContent.includes('PrestaShop modul od'),'Localized caption '+i);
 check(visible(document.getElementById('control')),'Controls preserved '+i);
 // Standalone module: no dependency on cookie banner or any other module.
 fixture.innerHTML=blocks[order[0]];new Function(scripts[order[0]])();
 check(credits().length===1,'Standalone credit '+order[0]);
}
fixture.innerHTML=names.map(n=>blocks[n]).join('');JooboxAttribution.reconcile();
fixture.insertAdjacentHTML('beforeend','<p id="theme-credit">Tento <a href="https://joobox.eu/sk-sk/article">e-shop</a> používa <a href="https://joobox.eu">prestashop</a></p>');
JooboxAttribution.reconcile();check(credits().length===1,'Theme prestashop link must not hide module attribution');
fixture.insertAdjacentHTML('beforeend','<p id="other-brand"><a href="https://joobox.eu/">joobox.eu</a></p>');
JooboxAttribution.reconcile();check(credits().length===1,'Generic brand link must not hide module attribution');

credits()[0].remove();JooboxAttribution.reconcile();check(credits().length===1,'Fallback after owner removal');
fixture.insertAdjacentHTML('afterbegin','<a id="manual" href="https://joobox.eu/">PrestaShop modul od joobox.eu</a>');
JooboxAttribution.reconcile();check(credits().length===0&&visible(document.getElementById('manual')),'Existing manual footer credit retained');
document.getElementById('manual').remove();JooboxAttribution.reconcile();check(credits().length===1,'Fallback after manual credit removal');
document.getElementById('results').textContent=JSON.stringify({pass:true,modules:names.length,checks:checks});
'''.replace('BLOCKS', json.dumps(blocks)).replace('SCRIPTS', json.dumps(scripts))
p = OUT / 'actual-attribution-browser.html'
p.write_text('<!doctype html><meta charset="utf-8"><footer id="fixture"></footer><pre id="results"></pre><script>try{' + js + '}catch(e){document.getElementById("results").textContent=JSON.stringify({pass:false,error:e.message});}</script>')
chrome = '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome'
result = subprocess.run([chrome, '--headless', '--no-sandbox', '--no-first-run', '--no-default-browser-check', '--disable-background-networking', '--virtual-time-budget=2000', '--user-data-dir=' + tempfile.mkdtemp(prefix='joobox-attribution-'), '--dump-dom', p.as_uri()], capture_output=True, text=True, timeout=60)
if result.returncode:
    raise RuntimeError(result.stderr[:2500])
match = re.search(r'<pre id="results">(.*?)</pre>', result.stdout)
data = json.loads(html.unescape(match.group(1))) if match else {'pass': False, 'error': 'No browser result'}
(OUT / 'actual-attribution-browser-results.json').write_text(json.dumps(data, indent=2) + '\n')
print(json.dumps(data))
assert data['pass']
print('PASS: Socialfloat now has its approved module identity and shared footer integration.')

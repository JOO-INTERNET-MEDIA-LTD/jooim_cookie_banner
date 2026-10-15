"""Run consent state tests using macOS JavaScriptCore; no browser is simulated beyond this fixture."""
import ctypes
from pathlib import Path
lib=ctypes.CDLL('/System/Library/Frameworks/JavaScriptCore.framework/JavaScriptCore')
ptr=ctypes.c_void_p
lib.JSGlobalContextCreate.argtypes=[ptr]; lib.JSGlobalContextCreate.restype=ptr
lib.JSStringCreateWithUTF8CString.argtypes=[ctypes.c_char_p]; lib.JSStringCreateWithUTF8CString.restype=ptr
lib.JSEvaluateScript.argtypes=[ptr,ptr,ptr,ptr,ctypes.c_int,ctypes.POINTER(ptr)];lib.JSEvaluateScript.restype=ptr
lib.JSValueToStringCopy.argtypes=[ptr,ptr,ctypes.POINTER(ptr)];lib.JSValueToStringCopy.restype=ptr
lib.JSStringGetMaximumUTF8CStringSize.argtypes=[ptr];lib.JSStringGetMaximumUTF8CStringSize.restype=ctypes.c_size_t
lib.JSStringGetUTF8CString.argtypes=[ptr,ctypes.c_char_p,ctypes.c_size_t]
lib.JSStringRelease.argtypes=[ptr];lib.JSGlobalContextRelease.argtypes=[ptr]
root=Path(__file__).resolve().parents[1]
fixture=(root/'tests/consent.js').read_text()
source=(root/'views/js/consent.js').read_text()
tests='''
check(!banner.hidden, 'Initial banner visible');
check(!window.JooboxConsent.allowed('analytics'),'Default denied');
check(!window.JooboxConsent.allowed('unknown'),'Unknown category denied');
var starts=0,stops=0;
window.JooboxConsent.register('analytics',function(){starts++;},function(){stops++;});
check(starts===0,'No start before consent');
click('reject'); check(starts===0 && banner.hidden,'Reject stays denied');
click('accept'); check(starts===1 && window.JooboxConsent.allowed('analytics'),'Explicit acceptance');
check(JSON.parse(decodeURIComponent(cookieJar.split('=')[1])).shop==='1','Shop-scoped receipt');
window.JooboxConsent.open(); check(dialog.open && inputs[1].checked,'Reopen preferences');
inputs[1].checked=false; click('save');
check(stops===1 && reloads===1 && !window.JooboxConsent.allowed('analytics'),'Selective revocation cleans and reloads: '+stops+' / '+reloads+' / '+window.JooboxConsent.allowed('analytics'));
click('accept'); window.JooboxConsent.withdraw();
check(stops===2 && !window.JooboxConsent.allowed('marketing'),'Withdrawal denies every optional category');
click('accept'); var detached=window.JooboxConsent.receipt(); detached.analytics=false;
check(window.JooboxConsent.allowed('analytics'),'Receipt copy cannot mutate state');
cookieJar=''; timer(); check(!window.JooboxConsent.allowed('analytics') && !banner.hidden,'External withdrawal detected');
'''
scenarios=[('',tests),
("cookieJar='joo_consent_1=broken';", "check(!window.JooboxConsent.allowed('analytics')&&!banner.hidden,'Malformed receipt');"),
("cookieJar='joo_consent_1='+encodeURIComponent(JSON.stringify({shop:'2',revision:1,time:Date.now(),preferences:true,analytics:true,marketing:true}));", "check(!window.JooboxConsent.allowed('analytics'),'Other shop denied');"),
("cookieJar='joo_consent_1='+encodeURIComponent(JSON.stringify({shop:'1',revision:2,time:Date.now(),preferences:true,analytics:true,marketing:true}));", "check(!window.JooboxConsent.allowed('analytics'),'Different revision denied');"),
("cookieJar='joo_consent_1='+encodeURIComponent(JSON.stringify({shop:'1',revision:1,time:Date.now()-181*86400000,preferences:true,analytics:true,marketing:true}));", "check(!window.JooboxConsent.allowed('analytics'),'Expired receipt denied');")]
for setup,checks in scenarios:
 context=lib.JSGlobalContextCreate(None)
 script=lib.JSStringCreateWithUTF8CString((fixture+setup+'\n'+source+'\n'+checks).encode())
 error=ptr();lib.JSEvaluateScript(context,script,None,None,1,ctypes.byref(error))
 if error.value:
  string=lib.JSValueToStringCopy(context,error,None)
  size=lib.JSStringGetMaximumUTF8CStringSize(string);buf=ctypes.create_string_buffer(size)
  lib.JSStringGetUTF8CString(string,buf,size)
  raise RuntimeError(buf.value.decode())
 lib.JSStringRelease(script);lib.JSGlobalContextRelease(context)
print('PASS: consent defaults, acceptance, rejection, selective save, withdrawal, cleanup, reload, receipt validation and shop/revision/expiry isolation')

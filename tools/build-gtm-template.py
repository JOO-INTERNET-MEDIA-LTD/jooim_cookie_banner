"""Generate the importable GTM template from the audited sandbox source."""
import json
from pathlib import Path
root=Path(__file__).resolve().parents[1]
def value(item):
 if isinstance(item,bool):return {'type':8,'boolean':item}
 return {'type':1,'string':item}
def row(data):
 return {'type':3,'mapKey':[value(k) for k in data],'mapValue':[value(v) for v in data.values()]}
def permission(name,key,items):
 return {'instance':{'key':{'publicId':name,'versionId':'1'},'param':[{'key':key,'value':{'type':2,'listItem':items}}]},'clientAnnotations':{'isEditedByUser':True},'isRequired':True}
signals=['analytics_storage','ad_storage','ad_user_data','ad_personalization','functionality_storage','personalization_storage','security_storage']
permissions=[
 permission('access_consent','consentTypes',[row({'consentType':s,'read':False,'write':True}) for s in signals]),
 permission('access_globals','keys',[row({'key':k,'read':r,'write':False,'execute':e}) for k,r,e in [('JooboxConsent.settings',True,False),('JooboxConsent.version',True,False),('JooboxConsent.onGoogleConsent',False,True)]]),
 permission('write_data_layer','keyPatterns',[value(s) for s in ['ads_data_redaction','url_passthrough']])]
info={'type':'TAG','id':'cvt_JOOBOX_CONSENT_V2','version':1,'displayName':'Joobox Consent Mode v2','description':'Native Google consent bridge for Joobox Cookie Banner 1.1.0+. Fire on Consent Initialization – All Pages.','containerContexts':['WEB']}
sections=[('INFO',json.dumps(info,ensure_ascii=False,indent=2)),('TEMPLATE_PARAMETERS','[]'),('SANDBOXED_JS_FOR_WEB_TEMPLATE',(root/'gtm/consent-template.js').read_text()),('WEB_PERMISSIONS',json.dumps(permissions,indent=2)),('TESTS','scenarios: []'),('NOTES','JOO INTERNET MEDIA LTD. See module LICENSE. Validate in GTM Preview before publication.')]
(root/'gtm/joobox-consent.tpl').write_text('\n\n'.join('___'+name+'___\n'+body for name,body in sections)+'\n')
print('Generated gtm/joobox-consent.tpl')

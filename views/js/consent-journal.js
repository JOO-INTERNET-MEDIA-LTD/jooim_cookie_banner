/* First-party explicit-decision journal and opt-in module integration helpers. */
(function(w,d){
 'use strict';
 var root=d.getElementById('joo-consent'),api=w.JooboxConsent;if(!root||!api||root.dataset.journalBound)return;root.dataset.journalBound='1';
 var mapping={};try{mapping=JSON.parse(root.dataset.modules||'{}');}catch(ignored){}
 var registrations=[];
 var nativeCategories={jooim_ga4_v2:'analytics',jooim_facebook_pixel:'marketing',jooim_heureka_conversion:'analytics'};
 function allowedModule(name){var category=mapping[name];if(nativeCategories[name]&&!api.allowed(nativeCategories[name]))return false;return category==='necessary'||api.allowed(category);}
 if(!w.JooboxConsentModules)w.JooboxConsentModules=Object.freeze({
  category:function(name){return Object.prototype.hasOwnProperty.call(mapping,name)?mapping[name]:'unassigned';},
  allowed:allowedModule,
  register:function(name,start,stop){
   if(typeof start!=='function'||typeof stop!=='function')throw new TypeError('Start and cleanup callbacks are required.');
   var existing=registrations.find(function(item){return item.name===name&&item.start===start&&item.stop===stop;});if(existing)return existing.remove;
   var active=false,remove=api.subscribe(function(){var next=allowedModule(name);if(next===active)return;active=next;try{(active?start:stop)();}catch(ignored){}});
   var item={name:name,start:start,stop:stop};item.remove=function(){remove();registrations=registrations.filter(function(other){return other!==item;});if(active){active=false;try{stop();}catch(ignored){}}};registrations.push(item);return item.remove;
  }
 });
 if(!root.dataset.journalUrl||!api.source||api.source.id!=='joobox')return;
 var url=root.dataset.journalUrl,hash=root.dataset.policyHash,key='joo_cb_journal:'+root.dataset.shop+':'+root.dataset.path,queue=[],busy=false,token=null;
 var status=root.querySelector('[data-joo-audit-status]'),retry=root.querySelector('[data-joo-audit-retry]');
 function message(failed){try{w.sessionStorage.setItem(key+':failed',failed?'1':'0');}catch(ignored){}if(status)status.hidden=!failed;if(retry)retry.hidden=!failed;}
 function persist(){try{w.sessionStorage.setItem(key,JSON.stringify(queue));}catch(ignored){}}
 function request(body){return Promise.resolve().then(function(){return w.fetch(url,{method:'POST',credentials:'same-origin',cache:'no-store',keepalive:true,headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});}).then(function(response){return response.json().then(function(data){if(!response.ok||data.ok!==true){var error=new Error('Journal unavailable');error.status=response.status;throw error;}return data;});});}
 function flush(){
  if(busy||!queue.length)return;if(typeof w.fetch!=='function'){message(true);return;}busy=true;
  var ready=token?Promise.resolve({token:token}):request({action:'token'});
  ready.then(function(data){token=data.token;if(typeof token!=='string'||!/^[a-f0-9]{64}$/.test(token))throw new Error('Invalid nonce');return request(Object.assign({},queue[0],{token:token}));}).then(function(){queue.shift();persist();message(false);busy=false;flush();}).catch(function(error){if(error.status===403)token=null;if(error.status===409){queue.shift();persist();}busy=false;message(true);});
 }
 var discarded=false;try{var saved=JSON.parse(w.sessionStorage.getItem(key));if(Array.isArray(saved))queue=saved.slice(-20).filter(function(e){var valid=e&&e.policy_hash===hash&&e.receipt&&e.receipt.time>Date.now()-86400000;if(!valid)discarded=true;return valid;});}catch(ignored){}
 w.addEventListener('joobox:decision',function(event){
  var detail=event.detail;if(!detail||!detail.receipt||!w.crypto||typeof w.crypto.getRandomValues!=='function'){message(true);return;}
  var bytes=new Uint8Array(16);w.crypto.getRandomValues(bytes);var id=Array.prototype.map.call(bytes,function(n){return ('0'+n.toString(16)).slice(-2);}).join('');
  if(queue.length>=20){message(true);return;}
  queue.push({event_id:id,action:detail.action,policy_hash:hash,receipt:JSON.parse(JSON.stringify(detail.receipt))});persist();flush();
 });
 if(retry)retry.addEventListener('click',function(){if(queue.length)flush();else api.open();});
 try{if(discarded||w.sessionStorage.getItem(key+':failed')==='1')message(true);}catch(ignored){}
 w.addEventListener('online',flush);persist();flush();
})(window,document);

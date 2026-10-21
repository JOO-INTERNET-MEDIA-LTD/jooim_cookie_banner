/* Sandboxed, network-disabled presentation only: never load the consent engine or tracking. */
(function(){
 'use strict';var root=document.getElementById('joo-consent');if(!root)return;
 var banner=document.getElementById('joo-banner'),dialog=document.getElementById('joo-dialog');
 var overlay=document.createElement('div');overlay.className='joo-preview-overlay';document.body.insertBefore(overlay,root);
 var style=document.createElement('style');style.textContent='.joo-footer{display:none}body{min-height:100vh;background:#edf2f6}#joo-dialog[open]{position:relative;z-index:2;margin:18px auto}.joo-preview-overlay{position:fixed;inset:0;background:var(--preview-overlay,#0007);display:none}';document.head.appendChild(style);
 document.addEventListener('click',function(e){if(e.target.closest('a,button'))e.preventDefault();});
 window.addEventListener('message',function(event){
  if(event.source!==parent||!event.data||event.data.type!=='joo-appearance')return;
  var data=event.data,settings=data.settings||{};
  Object.keys(settings).forEach(function(key){if(/^[a-z_]+$/.test(key)&&/^#[a-f0-9]{6}$/i.test(settings[key]))root.style.setProperty('--joo-'+key.replace(/_/g,'-'),settings[key]);});
  ['radius','button_radius','border_width'].forEach(function(key){var value=Number(settings[key]);if(Number.isInteger(value)&&value>=0&&value<=32)root.style.setProperty('--joo-'+key.replace(/_/g,'-'),value+'px');});
  ['position','layout','spacing','buttons','mobile_buttons'].forEach(function(key){if(/^(top|bottom|bar|card|compact|standard|wrap|stack)$/.test(settings[key]))root.setAttribute('data-'+key.replace(/_/g,'-'),settings[key]);});
  var color=settings.dialog_overlay;if(/^#[a-f0-9]{6}$/i.test(color)){var opacity=Math.min(90,Math.max(0,Number(settings.overlay_opacity)||0))/100;document.body.style.setProperty('--preview-overlay',color+Math.round(opacity*255).toString(16).padStart(2,'0'));}
  banner.hidden=data.surface==='dialog';dialog.open=data.surface==='dialog';overlay.style.display=dialog.open?'block':'none';
  root.querySelectorAll('button,a').forEach(function(button){button.classList.toggle('joo-preview-hover',data.state==='hover');button.classList.toggle('joo-preview-focus',data.state==='focus');});
 });
 parent.postMessage({type:'joo-preview-ready'},'*');
})();

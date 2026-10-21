(function(w,d){
 'use strict';var form=d.querySelector('[data-joo-appearance]'),node=d.getElementById('joo-appearance-data');if(!form||!node)return;
 var config;try{config=JSON.parse(node.textContent);}catch(e){return;}
 var frame=form.querySelector('[data-joo-preview]'),preset=form.querySelector('[name="joo_appearance[preset]"]'),warning=form.querySelector('[data-joo-contrast]');
 function values(){var result={};form.querySelectorAll('[name^="joo_appearance["]').forEach(function(input){result[input.name.slice(15,-1)]=input.value;});return result;}
 function luminance(hex){var rgb=hex.slice(1).match(/../g).map(function(x){var c=parseInt(x,16)/255;return c<=.04045?c/12.92:Math.pow((c+.055)/1.055,2.4);});return rgb[0]*.2126+rgb[1]*.7152+rgb[2]*.0722;}
 function ratio(a,b){var x=luminance(a),y=luminance(b);return (Math.max(x,y)+.05)/(Math.min(x,y)+.05);}
 function update(){
  var settings=values(),bad=[];
  function check(a,b,min){if(/^#[a-f0-9]{6}$/i.test(settings[a])&&/^#[a-f0-9]{6}$/i.test(settings[b])&&ratio(settings[a],settings[b])<min)bad.push((config.labels[a]||a)+' / '+(config.labels[b]||b));}
  ['banner','dialog'].forEach(function(kind){['text','secondary','heading'].forEach(function(part){check(kind+'_'+part,kind+'_bg',4.5);});});check('dialog_category','dialog_bg',4.5);
  ['accept','reject','save','open','close'].forEach(function(kind){check(kind+'_text',kind+'_bg',4.5);check(kind+'_hover_text',kind+'_hover_bg',4.5);check(kind+'_focus',kind+'_bg',3);check(kind+'_border',kind+'_bg',3);check(kind+'_hover_border',kind+'_hover_bg',3);});check('link','banner_bg',4.5);check('link','dialog_bg',4.5);check('link_hover','banner_bg',4.5);check('link_hover','dialog_bg',4.5);check('link_focus','banner_bg',3);check('link_focus','dialog_bg',3);check('control_border','dialog_bg',3);check('control_focus','dialog_bg',3);
  warning.hidden=false;warning.textContent=bad.length?config.contrastWarning+' '+bad.join(', '):config.contrastPass;warning.classList.toggle('alert-warning',bad.length>0);warning.classList.toggle('alert-success',!bad.length);
  frame.style.width=form.querySelector('[data-joo-preview-size]').value==='mobile'?'360px':'100%';
  frame.contentWindow.postMessage({type:'joo-appearance',settings:settings,surface:form.querySelector('[data-joo-preview-surface]').value,state:form.querySelector('[data-joo-preview-state]').value},'*');
 }
 function set(settings){Object.keys(settings).forEach(function(key){var input=form.querySelector('[name="joo_appearance['+key+']"]');if(input)input.value=settings[key];var picker=form.querySelector('[data-joo-color="'+key+'"]');if(picker)picker.value=settings[key];});}
 preset.addEventListener('change',function(){if(preset.value!=='custom'){var palette={};Object.keys(config[preset.value]).forEach(function(key){if(key==='preset'||/^#[a-f0-9]{6}$/i.test(config[preset.value][key]))palette[key]=config[preset.value][key];});set(palette);}update();});
 form.querySelectorAll('[data-joo-color]').forEach(function(picker){picker.addEventListener('input',function(){form.querySelector('[data-joo-hex="'+picker.dataset.jooColor+'"]').value=picker.value.toUpperCase();preset.value='custom';update();});});
 form.querySelectorAll('[data-joo-hex]').forEach(function(input){input.addEventListener('input',function(){if(/^#[a-f0-9]{6}$/i.test(input.value))form.querySelector('[data-joo-color="'+input.dataset.jooHex+'"]').value=input.value;input.setCustomValidity('');preset.value='custom';update();});});
 form.querySelectorAll('[data-joo-reset]').forEach(function(button){button.addEventListener('click',function(){var key=button.dataset.jooReset,value=config.light[key];form.querySelector('[data-joo-hex="'+key+'"]').value=value;form.querySelector('[data-joo-color="'+key+'"]').value=value;preset.value='custom';update();});});
 form.addEventListener('change',update);form.querySelector('[data-joo-confirm]').addEventListener('click',function(event){if(!w.confirm(this.dataset.jooConfirm))event.preventDefault();});
 w.addEventListener('message',function(event){if(event.source===frame.contentWindow&&event.data&&event.data.type==='joo-preview-ready')update();});frame.addEventListener('load',update);update();
})(window,document);

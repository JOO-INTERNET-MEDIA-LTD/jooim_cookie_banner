/* Click/keyboard category assignment; native selects remain the submitted source of truth. */
(function(d){
 'use strict';var form=d.querySelector('[data-joo-modules]');if(!form||form.dataset.modulesReady)return;
 var cards=Array.prototype.slice.call(form.querySelectorAll('[data-module-card]')),lanes=Array.prototype.slice.call(form.querySelectorAll('[data-module-lane]')),selected=null;
 var status=form.querySelector('[data-module-status]'),unsaved=form.querySelector('[data-module-unsaved]'),search=form.querySelector('[data-module-search]');
 function decodeLabel(value){
  var decoder=d.createElement('textarea'),result=value;
  for(var i=0;i<8;i++){
   var next=result.replace(/&(?:[a-zA-Z][a-zA-Z0-9]{1,31}|#[0-9]{1,7}|#[xX][0-9a-fA-F]{1,6});/g,function(entity){decoder.innerHTML=entity;return decoder.value;});
   if(next===result)break;result=next;
  }
  return result;
 }
 function choice(card){return card.querySelector('select');}
 function refresh(){
  cards.forEach(function(card){card.querySelector('[data-module-select]').setAttribute('aria-pressed',String(card===selected));var remove=card.querySelector('[data-module-remove]');if(remove)remove.hidden=choice(card).value==='unassigned';});
  lanes.forEach(function(lane){var members=Array.prototype.slice.call(lane.querySelectorAll('[data-module-card]'));lane.querySelector('[data-module-count]').textContent='('+members.length+')';lane.querySelector('[data-module-empty]').hidden=members.some(function(card){return !card.hidden;});lane.querySelector('[data-module-move]').disabled=!selected||choice(selected).value===lane.dataset.moduleLane;});
 }
 function move(category){
  if(!selected||selected.hasAttribute('data-module-locked'))return;
  var input=choice(selected),lane=lanes.find(function(item){return item.dataset.moduleLane===category;});if(!lane||input.value===category)return;
  input.value=category;lane.querySelector('[data-module-items]').appendChild(selected);unsaved.hidden=false;
  status.textContent=selected.dataset.moduleLabel+' → '+lane.querySelector('h4').textContent;refresh();selected.querySelector('[data-module-select]').focus();
 }
 cards.forEach(function(card){
  var label=card.querySelector('strong');
  if(label){var name=decodeLabel(label.textContent);label.textContent=name;card.dataset.moduleLabel=name;var removeLabel=card.querySelector('[data-module-remove]');if(removeLabel){var aria=removeLabel.getAttribute('aria-label');if(aria)removeLabel.setAttribute('aria-label',decodeLabel(aria));}}
  var button=card.querySelector('[data-module-select]');
  button.addEventListener('click',function(){selected=selected===card?null:card;status.textContent=selected?card.dataset.moduleLabel:'';refresh();});
  button.addEventListener('keydown',function(event){if(event.key==='Escape'){selected=null;status.textContent='';refresh();}if(event.key==='ArrowRight'&&selected===card){var target=form.querySelector('[data-module-move]:not(:disabled)');if(target){event.preventDefault();target.focus();}}});
  var remove=card.querySelector('[data-module-remove]');if(remove)remove.addEventListener('click',function(){selected=card;move('unassigned');});
  var image=card.querySelector('[data-module-icon]');function fallback(){if(image.dataset.fallback&&image.getAttribute('src')!==image.dataset.fallback)image.src=image.dataset.fallback;}
  image.addEventListener('error',fallback);if(image.complete&&image.naturalWidth===0)fallback();
 });
 lanes.forEach(function(lane){lane.querySelector('[data-module-move]').addEventListener('click',function(){move(lane.dataset.moduleLane);});});
 search.addEventListener('input',function(){var query=search.value.trim().toLocaleLowerCase();cards.forEach(function(card){card.hidden=(card.dataset.moduleLabel+' '+card.dataset.moduleName).toLocaleLowerCase().indexOf(query)===-1;});if(selected&&selected.hidden){selected=null;status.textContent='';}refresh();});
 form.dataset.modulesReady='1';refresh();
})(document);

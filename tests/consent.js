/* Behavioral tests with a minimal DOM. Executed by JavaScriptCore. */
var listeners = {}, timer, cookieJar = '', reloads = 0;
var inputs = ['preferences','analytics','marketing'].map(function (key) { return {dataset:{category:key},checked:false}; });
var banner = {hidden:true};
var dialog = {open:false,showModal:function(){this.open=true;},close:function(){this.open=false;}};
var root = {dataset:{shop:'1',path:'/shop/',revision:'1'},
 querySelectorAll:function(){return inputs;},
 querySelector:function(s){return inputs.find(function(i){return s.indexOf(i.dataset.category)!==-1;});},
 addEventListener:function(k,f){listeners['root:'+k]=f;},contains:function(){return true;}};
var document = {activeElement:null,getElementById:function(id){return id==='joo-consent'?root:id==='joo-banner'?banner:dialog;}};
Object.defineProperty(document,'cookie',{get:function(){return cookieJar;},set:function(v){cookieJar=v.split(';')[0];}});
var location = {protocol:'https:',reload:function(){reloads++;}};
var window = {addEventListener:function(k,f){listeners[k]=f;},dispatchEvent:function(e){if(listeners[e.type])listeners[e.type](e);},setInterval:function(f){timer=f;}};
function CustomEvent(type,options){this.type=type;this.detail=options&&options.detail;}
function check(value,label){if(!value)throw Error(label);}
function click(action){var button={dataset:{joo:action}};listeners['root:click']({target:{closest:function(){return button;}}});}

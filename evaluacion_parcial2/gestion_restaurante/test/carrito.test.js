const fs=require('fs'),vm=require('vm'),assert=require('assert'),path=require('path');
class El {constructor(){this.children=[];this.dataset={};this.listeners={};this.value='';this.textContent=''} replaceChildren(){this.children=[]}append(...x){this.children.push(...x)}setAttribute(k,v){this[k]=v}addEventListener(k,v){this.listeners[k]=v}click(){this.listeners.click?.()} }
const els={};for(const n of ['cart-form','cart-items','cart-fields','cart-count','cart-badge','cart-total','confirm-order'])els[n]=new El();
els['cart-form'].elements={cliente_id:new El()};
const btns=[['1','Yaguarlocro','3.00'],['2','Churrasco','5.00'],['3','Fritada','4.00']].map(([id,name,price])=>{const b=new El();b.dataset={id,name,price};return b});
const document={getElementById:id=>els[id],querySelectorAll:()=>btns,createElement:()=>new El()};
vm.runInNewContext(fs.readFileSync(path.join(__dirname,'../public/assets/carrito.js'),'utf8'),{document,Map,Number,String,Math});
assert.equal(els['cart-total'].textContent,'$0.00');assert.equal(els['confirm-order'].disabled,true);
btns[0].click();btns[1].click();assert.equal(els['cart-total'].textContent,'$8.00');assert.equal(els['cart-count'].textContent,'2');
els['cart-form'].elements.cliente_id.value='1';els['cart-form'].elements.cliente_id.listeners.change();assert.equal(els['confirm-order'].disabled,false);
els['cart-items'].children[0].children[2].children[2].click();assert.equal(els['cart-total'].textContent,'$11.00');
els['cart-items'].children[0].children[2].children[0].click();els['cart-items'].children[0].children[2].children[0].click();assert.equal(els['cart-total'].textContent,'$5.00');assert.equal(els['cart-fields'].children[0].name,'cantidad[2]');
console.log('Pruebas del carrito superadas');

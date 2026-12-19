(() => {
  const form=document.getElementById('cart-form');
  if (!form) return;
  const items=document.getElementById('cart-items'), fields=document.getElementById('cart-fields');
  const cart=new Map();
  const currency=cents=>'$'+(cents/100).toFixed(2);
  const button=(label,desc,action)=>{
    const b=document.createElement('button');b.type='button';b.textContent=label;
    b.setAttribute('aria-label',desc);b.addEventListener('click',action);return b;
  };
  function render(){
    items.replaceChildren();fields.replaceChildren();
    let total=0,count=0;
    for(const [id,item] of cart){
      count+=item.qty;total+=item.cents*item.qty;
      const row=document.createElement('div');row.className='cart-row';
      const title=document.createElement('b');title.textContent=item.name;
      const subtotal=document.createElement('strong');subtotal.textContent=currency(item.cents*item.qty);
      const controls=document.createElement('div');controls.className='quantity-controls';
      const qty=document.createElement('span');qty.textContent=String(item.qty);
      controls.append(button('−','Quitar una unidad de '+item.name,()=>{if(--item.qty===0)cart.delete(id);render()}),qty,
        button('+','Añadir una unidad de '+item.name,()=>{if(item.qty<100)item.qty++;render()}));
      row.append(title,subtotal,controls);items.append(row);
      const input=document.createElement('input');input.type='hidden';input.name='cantidad['+id+']';input.value=String(item.qty);fields.append(input);
    }
    if(count===0){const empty=document.createElement('p');empty.className='cart-empty';empty.textContent='El carrito está vacío.';items.append(empty)}
    document.getElementById('cart-count').textContent=String(count);
    document.getElementById('cart-badge').textContent=String(count);
    document.getElementById('cart-total').textContent=currency(total);
    document.getElementById('confirm-order').disabled=count===0||!form.elements.cliente_id.value;
  }
  document.querySelectorAll('.add-cart').forEach(b=>b.addEventListener('click',()=>{
    const id=b.dataset.id;
    if(!cart.has(id))cart.set(id,{name:b.dataset.name,cents:Math.round(Number(b.dataset.price)*100),qty:0});
    const item=cart.get(id);if(item.qty<100)item.qty++;
    render();
  }));
  form.elements.cliente_id.addEventListener('change',render);
  form.addEventListener('submit',e=>{if(!cart.size||!form.elements.cliente_id.value)e.preventDefault()});
  render();
})();

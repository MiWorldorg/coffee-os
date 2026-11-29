<script>
const links=[["⌂","Overview"],["＋","Point of sale"],["▤","Orders"],["◈","Products"],["▦","Inventory"],["◎","Customers"],["↗","Analytics"]];
let active=$state("Overview"),search=$state(""),menu=$state(false);
let products=$state([]),orders=$state([]),cart=$state([]),loading=$state(false),error=$state(""),notice=$state("");
let modal=$state(false),editing=$state(null),name=$state(""),price=$state(""),description=$state(""),image=$state(null),saving=$state(false),submitting=$state(false);
let orderPage=$state(1),orderLastPage=$state(1);
let inventory=$state([]),movements=$state([]),stockProduct=$state(null),stockType=$state("received"),stockQty=$state("1"),stockReason=$state(""),stockSaving=$state(false);
let cards=$state([["Revenue","—"],["Orders","—"],["Products","—"],["Customers","—"]]),dataLoaded=$state(false);
const csrf=()=>document.querySelector('meta[name="csrf-token"]')?.content||"";
const money=value=>new Intl.NumberFormat(undefined,{style:"currency",currency:"USD"}).format(Number(value||0));
const orderTotal=()=>cart.reduce((sum,item)=>sum+Number(item.price)*item.quantity,0);
async function request(url,options={}){const response=await fetch(url,{...options,headers:{Accept:"application/json","X-CSRF-TOKEN":csrf(),...(options.headers||{})}});if(!response.ok){let message="Request failed.";try{const data=await response.json();message=Object.values(data.errors||{}).flat().join(" ")||data.message||message}catch{}throw new Error(message)}return response.status===204?{}:response.json()}
async function loadSummary(){try{const d=await request("/admin/coffeeos-data");cards=[["Revenue",money(d.summary.revenue)],["Orders",String(d.summary.orders)],["Products",String(d.summary.products)],["Customers",String(d.summary.customers)]];dataLoaded=true}catch{dataLoaded=false}}
async function loadProducts(){loading=true;error="";try{let page=1,last=1,all=[];do{const d=await request("/admin/coffeeos-products?page="+page);all=all.concat(d.data||[]);last=d.last_page||1;page++}while(page<=last);products=all}catch(e){error=e.message}finally{loading=false}}
async function loadOrders(page=1){loading=true;error="";try{const d=await request("/admin/coffeeos-orders?page="+page);orders=d.data||[];orderPage=d.current_page||1;orderLastPage=d.last_page||1}catch(e){error=e.message}finally{loading=false}}
function openCreate(){editing=null;name="";price="";description="";image=null;error="";modal=true}
function openEdit(p){editing=p;name=p.name;price=String(p.price);description=p.description||"";image=null;error="";modal=true}
async function saveProduct(){saving=true;error="";const fd=new FormData();fd.append("name",name);fd.append("price",price);fd.append("description",description);if(image)fd.append("image",image);if(editing)fd.append("_method","PUT");try{await request(editing?"/admin/coffeeos-products/"+editing.id:"/admin/coffeeos-products",{method:"POST",body:fd});modal=false;notice="Product saved.";await loadProducts();await loadSummary()}catch(e){error=e.message}finally{saving=false}}
async function deleteProduct(p){if(!confirm("Delete "+p.name+"?"))return;try{await request("/admin/coffeeos-products/"+p.id,{method:"DELETE"});notice="Product deleted.";await loadProducts();await loadSummary()}catch(e){error=e.message}}
function addToCart(p){const found=cart.find(item=>item.id===p.id);if((found?.quantity||0)>=Number(p.stock_quantity||0)){error="Not enough stock for "+p.name+".";return}error="";if(found){cart=cart.map(item=>item.id===p.id?{...item,quantity:item.quantity+1}:item)}else{cart=[...cart,{id:p.id,name:p.name,price:Number(p.price),quantity:1,available:Number(p.stock_quantity||0)}]}}
function changeQuantity(id,delta){cart=cart.map(item=>item.id===id?{...item,quantity:item.quantity+delta}:item).filter(item=>item.quantity>0)}
async function submitOrder(){if(!cart.length)return;submitting=true;error="";try{const d=await request("/admin/coffeeos-orders",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({items:cart.map(item=>({product_id:item.id,quantity:item.quantity}))})});cart=[];notice="Order #"+d.data.id+" created.";await loadSummary();await loadOrders(1);active="Orders"}catch(e){error=e.message}finally{submitting=false}}
async function setOrderStatus(order,status){try{await request("/admin/coffeeos-orders/"+order.id+"/status",{method:"PATCH",headers:{"Content-Type":"application/json"},body:JSON.stringify({status})});notice="Order status updated.";await loadOrders(orderPage);await loadSummary()}catch(e){error=e.message}}
async function loadInventory(){loading=true;error="";try{const [stock,history]=await Promise.all([request("/admin/coffeeos-inventory"),request("/admin/coffeeos-inventory/movements")]);let page=1,last=stock.last_page||1,all=stock.data||[];while(page<last){page++;const next=await request("/admin/coffeeos-inventory?page="+page);all=all.concat(next.data||[])}inventory=all;movements=history.data||[]}catch(e){error=e.message}finally{loading=false}}
async function adjustStock(){if(!stockProduct||!stockQty)return;stockSaving=true;error="";try{await request("/admin/coffeeos-inventory/"+stockProduct.id+"/adjust",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({type:stockType,quantity:Number(stockQty),reason:stockReason})});notice="Stock updated for "+stockProduct.name+".";stockProduct=null;stockQty="1";stockReason="";await loadInventory();await loadProducts()}catch(e){error=e.message}finally{stockSaving=false}}
function navigate(label){active=label;menu=false;error="";notice="";if(label==="Products"||label==="Point of sale")loadProducts();if(label==="Orders")loadOrders(1);if(label==="Inventory")loadInventory()}
$effect(()=>{loadSummary()});
</script>
<svelte:head><title>CoffeeOS</title></svelte:head>
<div class="co-shell">
<aside class:co-open={menu} class="co-sidebar">
<a class="co-brand" href="/admin/svelte-preview"><span class="co-logo">☕</span><span><strong>CoffeeOS</strong><small>SHOP MANAGEMENT</small></span></a>
<div class="co-shop"><span class="co-shop-logo">B</span><span><strong>Bean & Bloom</strong><small>Downtown café</small></span></div>
<p class="co-label">WORKSPACE</p>
{#each links as link}<button class:co-active={active===link[1]} class="co-link" onclick={()=>navigate(link[1])}><span>{link[0]}</span>{link[1]}</button>{/each}
<div class="co-sidebar-bottom"><button class="co-link" onclick={()=>navigate("Settings")}>⚙ Settings</button><div class="co-help"><strong>CoffeeOS</strong><p>Workspace preview</p></div><small>Admin · Administrator</small></div>
</aside>
<main class="co-main">
<header class="co-top"><button class="co-mobile" onclick={()=>menu=!menu}>☰</button><span>Workspace / <strong>{active}</strong></span><input placeholder="Search..." bind:value={search}/></header>
<div class="co-content">
{#if notice}<p class="co-preview" role="status">{notice}</p>{/if}
{#if error}<p class="co-error" role="alert">{error}</p>{/if}
{#if active==="Products"}
<div class="co-heading"><div><small>CATALOG</small><h1>Products</h1><p>Manage your café's product catalog.</p></div><button class="co-primary" onclick={openCreate}>＋ Add product</button></div>
{#if loading}<p>Loading products…</p>{:else}
<section class="co-stats"><article><small>Total products</small><strong>{products.length}</strong></article></section>
<section class="co-panel"><div class="co-table-wrap"><table><thead><tr><th>Product</th><th>Description</th><th>Price</th><th>Actions</th></tr></thead><tbody>
{#each products.filter(p=>[p.name,p.description||""].some(v=>v.toLowerCase().includes(search.toLowerCase()))) as p}
<tr><td>{p.name}</td><td>{p.description||"—"}</td><td>{money(p.price)}</td><td><button class="co-text-button" onclick={()=>openEdit(p)}>Edit</button> <button class="co-text-button" onclick={()=>deleteProduct(p)}>Delete</button></td></tr>
{/each}</tbody></table></div>{#if products.length===0}<p>No products yet. Add your first product.</p>{/if}</section>{/if}
{:else if active==="Point of sale"}
<div class="co-heading"><div><small>CHECKOUT</small><h1>Point of sale</h1><p>Select products, adjust quantities, and create an order.</p></div><span class="co-pos-count">{cart.reduce((n,item)=>n+item.quantity,0)} items</span></div>
{#if loading}<p>Loading catalog…</p>{:else}
<div class="co-pos-layout">
<section class="co-panel co-catalog"><div class="co-section-heading"><h2>Menu</h2><span>{products.length} products</span></div>
<div class="co-product-grid">{#each products.filter(p=>[p.name,p.description||""].some(v=>v.toLowerCase().includes(search.toLowerCase()))) as p}
<button class="co-menu-item" disabled={Number(p.stock_quantity||0)<=0 || (cart.find(item=>item.id===p.id)?.quantity||0)>=Number(p.stock_quantity||0)} onclick={()=>addToCart(p)}><span class="co-menu-icon">☕</span><strong>{p.name}</strong><small>{money(p.price)} · {p.stock_quantity||0} available</small><span class="co-add">{Number(p.stock_quantity||0)>0?"Add to order +":"Out of stock"}</span></button>
{/each}</div>{#if products.length===0}<p>No products available. Add products in the catalog first.</p>{/if}</section>
<aside class="co-panel co-cart"><div class="co-section-heading"><h2>Current order</h2><button class="co-text-button" onclick={()=>cart=[]}>Clear</button></div>
{#if cart.length===0}<p class="co-empty">Your order is empty. Select an item from the menu.</p>{:else}
<div class="co-cart-lines">{#each cart as item}<div class="co-cart-line"><div><strong>{item.name}</strong><small>{money(item.price)} each</small></div><div class="co-quantity"><button aria-label="Decrease quantity" onclick={()=>changeQuantity(item.id,-1)}>−</button><span>{item.quantity}</span><button aria-label="Increase quantity" onclick={()=>changeQuantity(item.id,1)}>+</button></div><strong>{money(item.price*item.quantity)}</strong></div>{/each}</div>
<div class="co-cart-total"><span>Total</span><strong>{money(orderTotal())}</strong></div>
<button class="co-primary co-checkout" disabled={submitting||cart.length===0} onclick={submitOrder}>{submitting?"Creating order…":"Create order"}</button>
{/if}</aside>
</div>{/if}
{:else if active==="Orders"}
<div class="co-heading"><div><small>SALES</small><h1>Orders</h1><p>Review orders and update their status.</p></div><button class="co-primary" onclick={()=>navigate("Point of sale")}>＋ New order</button></div>
{#if loading}<p>Loading orders…</p>{:else}
<section class="co-panel co-orders"><div class="co-order-heading"><div><h2>Order history</h2><p>{orders.length} orders on this page</p></div><button onclick={()=>loadOrders(orderPage)}>Refresh</button></div>
<div class="co-table-wrap"><table><thead><tr><th>Order</th><th>Customer / Staff</th><th>Items</th><th>Total</th><th>Status</th><th>Created</th><th>Action</th></tr></thead><tbody>
{#each orders.filter(o=>String(o.id).includes(search)||String(o.user?.name||"").toLowerCase().includes(search.toLowerCase())) as order}
<tr><td>#{order.id}</td><td>{order.user?.name||"—"}</td><td>{(order.items||[]).reduce((n,item)=>n+Number(item.quantity||0),0)} items</td><td>{money(Number(order.total_price||0)/100)}</td><td><span class:co-done={Number(order.status)===1} class="co-status">{Number(order.status)===1?"Completed":"Pending"}</span></td><td>{order.created_at?new Date(order.created_at).toLocaleString():"—"}</td><td><button class="co-text-button" onclick={()=>setOrderStatus(order,Number(order.status)===1?0:1)}>{Number(order.status)===1?"Reopen":"Complete"}</button></td></tr>
{/each}</tbody></table></div>
{#if orders.length===0}<p class="co-empty">No orders found. Create your first order from the POS.</p>{/if}
<div class="co-pagination"><button disabled={orderPage<=1} onclick={()=>loadOrders(orderPage-1)}>Previous</button><span>Page {orderPage} of {orderLastPage}</span><button disabled={orderPage>=orderLastPage} onclick={()=>loadOrders(orderPage+1)}>Next</button></div>
</section>{/if}
{:else if active==="Inventory"}
<div class="co-heading"><div><small>STOCK CONTROL</small><h1>Inventory</h1><p>Track on-hand quantities and record stock movements.</p></div></div>
{#if loading}<p>Loading inventory…</p>{:else}
<section class="co-stats"><article><small>Tracked products</small><strong>{inventory.length}</strong></article><article><small>Low stock</small><strong>{inventory.filter(p=>Number(p.stock_quantity)<=Number(p.low_stock_threshold)).length}</strong></article><article><small>Units on hand</small><strong>{inventory.reduce((sum,p)=>sum+Number(p.stock_quantity||0),0)}</strong></article></section>
<section class="co-panel"><div class="co-section-heading"><h2>Stock levels</h2><span>Low stock threshold is product-specific</span></div><div class="co-table-wrap"><table><thead><tr><th>Product</th><th>On hand</th><th>Low stock at</th><th>Status</th><th>Action</th></tr></thead><tbody>
{#each inventory.filter(p=>p.name.toLowerCase().includes(search.toLowerCase())) as p}
<tr><td>{p.name}</td><td><strong>{p.stock_quantity}</strong></td><td>{p.low_stock_threshold}</td><td><span class:co-done={Number(p.stock_quantity)>Number(p.low_stock_threshold)} class="co-status">{Number(p.stock_quantity)<=Number(p.low_stock_threshold)?"Low stock":"In stock"}</span></td><td><button class="co-text-button" onclick={()=>{stockProduct=p;stockType="received";stockQty="1";stockReason=""}}>Adjust stock</button></td></tr>
{/each}</tbody></table></div>{#if inventory.length===0}<p class="co-empty">No products to track. Add products first.</p>{/if}</section>
<section class="co-panel co-orders"><div class="co-section-heading"><h2>Recent stock movements</h2></div><div class="co-table-wrap"><table><thead><tr><th>Product</th><th>Movement</th><th>Change</th><th>Before → After</th><th>Reason</th><th>Date</th></tr></thead><tbody>
{#each movements as m}<tr><td>{m.product?.name||m.product_name||"Deleted product"}</td><td>{m.type}</td><td>{m.quantity_change>0?"+":""}{m.quantity_change}</td><td>{m.quantity_before} → {m.quantity_after}</td><td>{m.reason||"—"}</td><td>{m.created_at?new Date(m.created_at).toLocaleString():"—"}</td></tr>{/each}
</tbody></table></div>{#if movements.length===0}<p class="co-empty">No stock movements recorded yet.</p>{/if}</section>
{/if}
{:else}
<div class="co-heading"><div><small>COFFEEOS WORKSPACE</small><h1>{active==="Overview"?"Dashboard":active}</h1><p>Workspace overview and management.</p></div><button class="co-primary" onclick={()=>navigate("Point of sale")}>＋ New sale</button></div>
<div class="co-preview"> <strong>{dataLoaded?"Connected to Laravel":"Data connection"}</strong> — {dataLoaded?"Summary values loaded from the database.":"Summary data unavailable."}</div>
<section class="co-stats">{#each cards as card}<article><small>{card[0]}</small><strong>{card[1]}</strong></article>{/each}</section>
<div class="co-panels"><section class="co-panel"><h2>Get started</h2><p>Use the point of sale to create orders, or manage your product catalog.</p><button class="co-primary" onclick={()=>navigate("Point of sale")}>Open point of sale</button></section><section class="co-panel"><h2>Quick actions</h2><p>Review recent orders or update the catalog.</p><button class="co-primary" onclick={()=>navigate("Orders")}>View orders</button></section></div>
{/if}
<footer>© 2026 CoffeeOS <span>Workspace</span></footer>
</div></main></div>
{#if stockProduct}<div class="co-modal-backdrop"><section class="co-modal"><h2>Adjust stock · {stockProduct.name}</h2><label>Movement type<select bind:value={stockType}><option value="received">Receive stock</option><option value="used">Record usage / waste</option><option value="adjustment">Set exact quantity</option></select></label><label>{stockType==="adjustment"?"New on-hand quantity":"Quantity"}<input type="number" min={stockType==="adjustment"?0:1} step="1" bind:value={stockQty}/></label><label>Reason<input bind:value={stockReason} placeholder="Delivery, waste, stock count…"/></label><div class="co-modal-actions"><button onclick={()=>stockProduct=null}>Cancel</button><button class="co-primary" disabled={stockSaving||stockQty===""||Number(stockQty)<(stockType==="adjustment"?0:1)} onclick={adjustStock}>{stockSaving?"Saving…":"Save adjustment"}</button></div></section></div>{/if}
{#if modal}<div class="co-modal-backdrop"><section class="co-modal"><h2>{editing?"Edit product":"Add product"}</h2><label>Name<input bind:value={name} required/></label><label>Price<input type="number" min="0" step="0.01" bind:value={price} required/></label><label>Description<textarea bind:value={description}></textarea></label><label>Image<input type="file" accept="image/*" onchange={e=>image=e.currentTarget.files?.[0]||null}/></label>{#if error}<p class="co-error">{error}</p>{/if}<div class="co-modal-actions"><button onclick={()=>modal=false}>Cancel</button><button class="co-primary" disabled={saving||!name||price===""} onclick={saveProduct}>{saving?"Saving…":"Save product"}</button></div></section></div>{/if}
<style>
.co-modal-backdrop{position:fixed;inset:0;background:#0008;display:flex;align-items:center;justify-content:center;z-index:50;padding:1rem}.co-modal{background:white;color:#282a25;padding:1.5rem;border-radius:1rem;width:min(560px,100%);display:flex;flex-direction:column;gap:1rem;max-height:90vh;overflow:auto}.co-modal label{display:flex;flex-direction:column;gap:.4rem;font-size:12px}.co-modal input,.co-modal textarea{padding:.7rem;border:1px solid #ddd;border-radius:.5rem}.co-modal-actions{display:flex;justify-content:flex-end;gap:.75rem}.co-modal button{padding:.65rem 1rem;border-radius:.6rem}.co-error{background:#fff0ee;color:#a33;padding:12px;border-radius:9px;font-size:12px}.co-text-button{border:0;background:none;color:#52745d;cursor:pointer;font-size:11px}.co-pos-layout{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(280px,1fr);gap:16px;align-items:start}.co-catalog,.co-cart{min-width:0}.co-section-heading{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}.co-section-heading h2{font-size:14px;margin:0}.co-section-heading span,.co-section-heading button{font-size:11px;color:#858d82}.co-product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(145px,1fr));gap:10px}.co-menu-item{display:flex;flex-direction:column;align-items:flex-start;gap:7px;text-align:left;padding:13px;border:1px solid #e8ebe4;background:#fff;border-radius:11px;cursor:pointer;color:#30372f}.co-menu-item:hover{border-color:#8ba491;background:#f8faf7}.co-menu-item:disabled{opacity:.45;cursor:not-allowed}.co-menu-icon{font-size:20px;background:#f0f4ee;border-radius:8px;padding:7px}.co-menu-item strong{font-size:12px}.co-menu-item small{font-size:11px;color:#667365}.co-add{font-size:10px;color:#52745d}.co-pos-count{font-size:12px;color:#667365}.co-empty{font-size:12px;color:#8a9187;padding:18px 0}.co-cart-lines{display:flex;flex-direction:column;gap:12px}.co-cart-line{display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:10px;align-items:center;border-bottom:1px solid #eff0ec;padding:10px 0}.co-cart-line>div:first-child{min-width:0}.co-cart-line strong{font-size:11px}.co-cart-line small{display:block;color:#858d82;font-size:10px;margin-top:4px}.co-quantity{display:flex;align-items:center;gap:7px}.co-quantity button{border:1px solid #e2e7df;background:#f8faf7;border-radius:6px;width:25px;height:25px;cursor:pointer}.co-quantity span{font-size:11px;min-width:12px;text-align:center}.co-cart-total{display:flex;justify-content:space-between;align-items:center;padding:18px 0;font-size:13px}.co-cart-total strong{font-size:19px}.co-checkout{width:100%}.co-primary:disabled,.co-pagination button:disabled{opacity:.45;cursor:not-allowed}.co-modal select{padding:.7rem;border:1px solid #ddd;border-radius:.5rem;background:white}.co-pagination{display:flex;align-items:center;justify-content:flex-end;gap:12px;padding:15px;font-size:11px;color:#777}.co-pagination button{border:1px solid #e5e8e1;background:white;border-radius:7px;padding:7px 10px;cursor:pointer;font-size:11px}
@media(max-width:900px){.co-pos-layout{grid-template-columns:1fr}.co-cart{order:-1}} 
</style>


/* Invoice Generator client-side logic */
(function(){
  const currencyEl = document.getElementById('currency');
  const itemsBody = document.getElementById('items-body');
  const addItemBtn = document.getElementById('add-item');
  const totalsEls = {
    sub: document.getElementById('subtotal'),
    tax: document.getElementById('tax-amount'),
    discount: document.getElementById('discount-amount'),
    total: document.getElementById('grand-total')
  };

  const fields = [
    'from_name','from_email','from_phone','from_address',
    'to_name','to_email','to_phone','to_address',
    'invoice_number','invoice_date','due_date','currency','notes','tax_percent','discount_value','discount_type'
  ];

  function fmt(n){
    const c = currencyEl.value || 'USD';
    try { return new Intl.NumberFormat(undefined,{style:'currency',currency:c}).format(+n||0); }
    catch(e){ return (c + ' ' + (Math.round(n*100)/100).toFixed(2)); }
  }

  function calc(){
    let sub = 0;
    itemsBody.querySelectorAll('tr').forEach(tr=>{
      const qty = +tr.querySelector('.qty').value || 0;
      const price = +tr.querySelector('.price').value || 0;
      const total = qty*price;
      tr.querySelector('.line-total').textContent = fmt(total);
      sub += total;
    });
    const taxPercent = +document.getElementById('tax_percent').value || 0;
    const discountType = document.getElementById('discount_type').value;
    const discountValue = +document.getElementById('discount_value').value || 0;
    const tax = sub * (taxPercent/100);
    const discount = discountType === 'percent' ? sub*(discountValue/100) : discountValue;
    const grand = Math.max(0, sub + tax - discount);
    totalsEls.sub.textContent = fmt(sub);
    totalsEls.tax.textContent = fmt(tax);
    totalsEls.discount.textContent = '- ' + fmt(discount);
    totalsEls.total.textContent = fmt(grand);
    saveDraft();
  }

  function addRow(item={description:'', qty:1, price:0}){
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td><input class="desc" placeholder="Description" value="${item.description}"></td>
      <td><input class="qty" type="number" min="0" step="1" value="${item.qty}"></td>
      <td><input class="price" type="number" min="0" step="0.01" value="${item.price}"></td>
      <td class="line-total small"></td>
      <td style="width:40px"><button type="button" class="btn danger remove">×</button></td>
    `;
    itemsBody.appendChild(tr);
    tr.querySelectorAll('input').forEach(i=>i.addEventListener('input', calc));
    tr.querySelector('.remove').addEventListener('click', ()=>{ tr.remove(); calc(); });
    calc();
  }

  addItemBtn.addEventListener('click', ()=>addRow());

  // Draft in localStorage
  const DRAFT_KEY = 'invoice_draft_v1';
  function saveDraft(){
    const data = {};
    fields.forEach(f=> data[f] = document.getElementById(f)?.value || '');
    data.items = [...itemsBody.querySelectorAll('tr')].map(tr=>({
      description: tr.querySelector('.desc').value,
      qty: tr.querySelector('.qty').value,
      price: tr.querySelector('.price').value
    }));
    localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
  }
  function loadDraft(){
    try{
      const raw = localStorage.getItem(DRAFT_KEY);
      if(!raw) return;
      const d = JSON.parse(raw);
      fields.forEach(f=>{ if(document.getElementById(f)) document.getElementById(f).value = d[f] || ''; });
      (d.items||[]).forEach(addRow);
      calc();
    }catch(e){}
  }

  document.getElementById('clear-draft').addEventListener('click', ()=>{
    localStorage.removeItem(DRAFT_KEY);
    location.reload();
  });

  // Initial rows
  addRow({description:'Consulting', qty:1, price:100});
  loadDraft();

  // Live calc on fields
  document.querySelectorAll('#invoice-form input, #invoice-form select, #invoice-form textarea').forEach(el=>{
    el.addEventListener('input', calc);
    el.addEventListener('change', calc);
  });

  // PDF export (client-side) via html2canvas + jsPDF
  document.getElementById('download-pdf').addEventListener('click', async ()=>{
    const prev = document.getElementById('preview');
    const { jsPDF } = window.jspdf;
    const canvas = await html2canvas(prev, {scale:2, useCORS:true});
    const img = canvas.toDataURL('image/png');
    const pdf = new jsPDF('p','pt','a4');
    const pageW = pdf.internal.pageSize.getWidth();
    const pageH = pdf.internal.pageSize.getHeight();
    // scale to width
    const ratio = Math.min(pageW / canvas.width, pageH / canvas.height);
    const w = canvas.width * ratio;
    const h = canvas.height * ratio;
    const x = (pageW - w)/2;
    const y = 24;
    pdf.addImage(img, 'PNG', x, y, w, h, '', 'FAST');
    const file = `Invoice_${document.getElementById('invoice_number').value||'draft'}.pdf`;
    pdf.save(file);
  });

  // Submit to PHP to save
  const form = document.getElementById('invoice-form');
  form.addEventListener('submit', (e)=>{
    // build item payload
    const items = [...itemsBody.querySelectorAll('tr')].map(tr=>({
      description: tr.querySelector('.desc').value,
      qty: tr.querySelector('.qty').value,
      price: tr.querySelector('.price').value
    }));
    document.getElementById('items_json').value = JSON.stringify(items);
  });

})();

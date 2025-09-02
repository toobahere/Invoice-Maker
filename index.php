<?php
// index.php - Invoice Generator form
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice Generator</title>
  <link rel="stylesheet" href="assets/style.css">
  <!-- html2canvas & jsPDF (for client-side PDF) -->
  <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
</head>
<body><div class="company-banner">
  <h1 class="company-name">TL Foundation</h1>
  <p class="tagline">Luxury. Speed. Reliability.</p>
</div>


  <div class="container">
    <div class="header">
      <h1>Invoice Generator</h1>
      <div class="badge">Simple • Fast • Free</div>
    </div>
    <form id="invoice-form" class="grid" method="POST" action="save_invoice.php">
      <div class="card">
        <h3>From (Your Info)</h3>
        <div class="row"><div>
          <label>Business / Your Name</label>
          <input id="from_name" name="from_name" class="input" required>
        </div><div>
          <label>Email</label>
          <input id="from_email" name="from_email" type="email" class="input">
        </div></div>
        <div class="row"><div>
          <label>Phone</label>
          <input id="from_phone" name="from_phone" class="input">
        </div><div>
          <label>Address</label>
          <input id="from_address" name="from_address" class="input">
        </div></div>
      </div>

      <div class="card">
        <h3>Bill To (Client)</h3>
        <div class="row"><div>
          <label>Client Name</label>
          <input id="to_name" name="to_name" class="input" required>
        </div><div>
          <label>Client Email</label>
          <input id="to_email" name="to_email" type="email" class="input">
        </div></div>
        <div class="row"><div>
          <label>Client Phone</label>
          <input id="to_phone" name="to_phone" class="input">
        </div><div>
          <label>Client Address</label>
          <input id="to_address" name="to_address" class="input">
        </div></div>
      </div>

      <div class="card">
        <h3>Invoice Details</h3>
        <div class="row"><div>
          <label>Invoice #</label>
          <input id="invoice_number" name="invoice_number" class="input" placeholder="INV-001" required>
        </div><div>
          <label>Date</label>
          <input id="invoice_date" name="invoice_date" type="date" class="input" required>
        </div></div>
        <div class="row"><div>
          <label>Due Date</label>
          <input id="due_date" name="due_date" type="date" class="input">
        </div><div>
          <label>Currency</label>
          <select id="currency" name="currency" class="input">
            <option value="USD">USD — $</option>
            <option value="EUR">EUR — €</option>
            <option value="GBP">GBP — £</option>
            <option value="PKR" selected>PKR — ₨</option>
            <option value="AED">AED — د.إ</option>
            <option value="SAR">SAR — ر.س</option>
            <option value="INR">INR — ₹</option>
          </select>
        </div></div>
      </div>

      <div class="card" style="grid-column:1/-1">
        <h3>Items</h3>
        <table class="table">
          <thead>
            <tr>
              <th style="width:50%">Description</th>
              <th style="width:15%">Qty</th>
              <th style="width:20%">Price</th>
              <th style="width:15%">Line Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="items-body"></tbody>
        </table>
        <div class="actions">
          <button type="button" id="add-item" class="accent">+ Add Item</button>
          <button type="button" id="clear-draft" class="danger">Clear Draft</button>
        </div>
      </div>

      <div class="card">
        <h3>Totals</h3>
        <div class="row">
          <div>
            <label>Tax (%)</label>
            <input id="tax_percent" name="tax_percent" type="number" step="0.01" class="input" value="0">
          </div>
          <div>
            <label>Discount</label>
            <div class="row">
              <select id="discount_type" name="discount_type" class="input">
                <option value="flat">Flat</option>
                <option value="percent">%</option>
              </select>
              <input id="discount_value" name="discount_value" type="number" step="0.01" class="input" value="0">
            </div>
          </div>
        </div>
        <hr class="sep">
        <div class="row">
          <div class="small">Subtotal</div>
          <div id="subtotal" class="small" style="text-align:right"></div>
        </div>
        <div class="row">
          <div class="small">Tax</div>
          <div id="tax-amount" class="small" style="text-align:right"></div>
        </div>
        <div class="row">
          <div class="small">Discount</div>
          <div id="discount-amount" class="small" style="text-align:right"></div>
        </div>
        <div class="row" style="align-items:center">
          <div><b>Total</b></div>
          <div id="grand-total" style="text-align:right; font-weight:800"></div>
        </div>
      </div>

      <div class="card">
        <h3>Notes</h3>
        <textarea id="notes" name="notes" rows="6" placeholder="Payment terms, bank details, or a thank you note..." class="input"></textarea>
      </div>

      <div class="card" style="grid-column:1/-1">
        <h3>Actions</h3>
        <div class="actions">
          <input type="hidden" name="items_json" id="items_json">
          <button class="primary" type="submit">💾 Save Invoice</button>
          <a class="btn" href="history.php">📜 View History</a>
          <button type="button" id="download-pdf" class="btn accent">⬇️ Download PDF</button>
        </div>
        <div class="footer-note">Saving will store your invoice in a simple JSON file under <code>/data/invoices.json</code>.</div>
      </div>

      <div class="card" style="grid-column:1/-1">
        <h3>Live Preview</h3>
        <div id="preview" class="invoice-preview">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px">
            <div>
              <div style="font-size:18px; font-weight:700" id="p_from_name"></div>
              <div class="tag" id="p_from_address"></div>
              <div class="tag" id="p_from_phone"></div>
              <div class="tag" id="p_from_email"></div>
            </div>
            <div style="text-align:right">
              <div style="font-size:28px; font-weight:800; color:#111">INVOICE</div>
              <div class="tag"># <span id="p_invoice_number"></span></div>
              <div class="tag">Date: <span id="p_invoice_date"></span></div>
              <div class="tag">Due: <span id="p_due_date"></span></div>
            </div>
          </div>
          <hr>
          <div style="margin:10px 0 14px">
            <div style="font-size:14px; font-weight:700">Bill To</div>
            <div id="p_to_name"></div>
            <div class="tag" id="p_to_address"></div>
            <div class="tag" id="p_to_phone"></div>
            <div class="tag" id="p_to_email"></div>
          </div>
          <table style="width:100%; border-collapse:collapse" id="p_items">
            <thead>
              <tr style="background:#f3f4f6">
                <th style="text-align:left; padding:8px">Description</th>
                <th style="text-align:right; padding:8px">Qty</th>
                <th style="text-align:right; padding:8px">Price</th>
                <th style="text-align:right; padding:8px">Total</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
          <div style="display:flex; justify-content:flex-end; margin-top:10px">
            <table>
              <tr><td style="padding:4px 12px">Subtotal</td><td style="padding:4px 12px; text-align:right" id="pv_sub"></td></tr>
              <tr><td style="padding:4px 12px">Tax</td><td style="padding:4px 12px; text-align:right" id="pv_tax"></td></tr>
              <tr><td style="padding:4px 12px">Discount</td><td style="padding:4px 12px; text-align:right" id="pv_disc"></td></tr>
              <tr><td style="padding:8px 12px; font-weight:700">TOTAL</td><td style="padding:8px 12px; text-align:right; font-weight:800" id="pv_total"></td></tr>
            </table>
          </div>
          <div style="margin-top:16px; font-size:12px; color:#334155" id="p_notes"></div>
        </div>
      </div>

    </form>
  </div>

  <script src="assets/app.js"></script>
  <script>
    // Bind preview values
    const bindMap = [
      ['from_name','p_from_name'],['from_address','p_from_address'],['from_phone','p_from_phone'],['from_email','p_from_email'],
      ['to_name','p_to_name'],['to_address','p_to_address'],['to_phone','p_to_phone'],['to_email','p_to_email'],
      ['invoice_number','p_invoice_number'],['invoice_date','p_invoice_date'],['due_date','p_due_date'],
      ['notes','p_notes']
    ];
    function val(id){ return document.getElementById(id)?.value || ''; }
    function fmt(n){
      const c = document.getElementById('currency').value || 'USD';
      try{ return new Intl.NumberFormat(undefined,{style:'currency',currency:c}).format(+n||0); }
      catch(e){ return (c + ' ' + (Math.round(n*100)/100).toFixed(2)); }
    }
    function refreshPreview(){
      bindMap.forEach(([a,b])=> document.getElementById(b).textContent = val(a));
      // items
      const tbody = document.querySelector('#p_items tbody');
      tbody.innerHTML='';
      document.querySelectorAll('#items-body tr').forEach(tr=>{
        const d = tr.querySelector('.desc').value;
        const q = +tr.querySelector('.qty').value || 0;
        const p = +tr.querySelector('.price').value || 0;
        const t = q*p;
        const row = document.createElement('tr');
        row.innerHTML = \`
          <td style="padding:8px; border-bottom:1px solid #eee">\${d}</td>
          <td style="padding:8px; text-align:right; border-bottom:1px solid #eee">\${q}</td>
          <td style="padding:8px; text-align:right; border-bottom:1px solid #eee">\${fmt(p)}</td>
          <td style="padding:8px; text-align:right; border-bottom:1px solid #eee">\${fmt(t)}</td>
        \`;
        tbody.appendChild(row);
      });
      // totals
      const sub = [...document.querySelectorAll('#items-body tr')].reduce((s,tr)=>{
        const q=+tr.querySelector('.qty').value||0, p=+tr.querySelector('.price').value||0;
        return s+q*p;
      },0);
      const taxP = +document.getElementById('tax_percent').value||0;
      const discType = document.getElementById('discount_type').value;
      const discVal = +document.getElementById('discount_value').value||0;
      const tax = sub*(taxP/100);
      const disc = (discType==='percent') ? sub*(discVal/100) : discVal;
      const total = Math.max(0, sub + tax - disc);
      document.getElementById('pv_sub').textContent = fmt(sub);
      document.getElementById('pv_tax').textContent = fmt(tax);
      document.getElementById('pv_disc').textContent = '- ' + fmt(disc);
      document.getElementById('pv_total').textContent = fmt(total);
    }
    setInterval(refreshPreview, 300);
  </script>
</body>
</html>

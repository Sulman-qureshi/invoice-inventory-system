-- Demo seed data for StockLedger (sample data only)
USE stockledger;

INSERT INTO customers (name, email, phone, address) VALUES
  ('City Mart, Islamabad',  'orders@citymart.example',   '0300-1234567', 'Blue Area, Islamabad'),
  ('Fresh Foods Chain',     'buying@freshfoods.example', '0321-7654321', 'Johar Town, Lahore'),
  ('Al-Noor Traders',       'info@alnoor.example',       '0333-5550199', 'Saddar, Rawalpindi'),
  ('Metro Cash & Carry',    'procurement@metro.example', '0345-5550142', 'Multan Road, Lahore'),
  ('Green Valley Stores',   'hello@greenvalley.example', '0301-5550117', 'University Road, Peshawar');

INSERT INTO products (name, sku, unit_price, stock_qty, capacity, reorder_level) VALUES
  ('Basmati Rice 25kg',    'GRC-RICE-25', 6850, 142, 200, 40),
  ('Cooking Oil 16L Tin',  'GRC-OIL-16',  8940,  18, 120, 30),
  ('Sugar 50kg Bag',       'GRC-SUG-50',  7420,  96, 150, 35),
  ('Wheat Flour 20kg',     'GRC-FLR-20',  3180,  12, 180, 45),
  ('Tea Leaves 5kg Pack',  'BEV-TEA-05',  5650,  64, 100, 25),
  ('Detergent Powder 9kg', 'HCL-DET-09',  4290,   9,  90, 25),
  ('Milk Powder 2.5kg',    'DRY-MLK-25',  3980,  21,  80, 30);

INSERT INTO invoices (invoice_no, customer_id, issued_on, due_on, status, subtotal, tax, total) VALUES
  ('INV-2026-0186', 1, '2026-12-28', '2027-01-11', 'pending', 184500, 0, 184500),
  ('INV-2026-0185', 2, '2026-12-27', '2027-01-10', 'paid',     96200, 0,  96200),
  ('INV-2026-0184', 3, '2026-12-24', '2027-01-07', 'paid',    141750, 0, 141750),
  ('INV-2026-0183', 4, '2026-12-22', '2027-01-05', 'pending', 228400, 0, 228400),
  ('INV-2026-0179', 5, '2026-12-15', '2026-12-29', 'overdue',  68400, 0,  68400);

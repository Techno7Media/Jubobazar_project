-- only if you installed before v6 (adds the customer email needed for order emails):
ALTER TABLE orders ADD COLUMN email VARCHAR(190) NULL AFTER phone;

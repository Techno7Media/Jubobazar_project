-- only if you installed an earlier version:
ALTER TABLE order_items ADD COLUMN vstatus ENUM('new','packed','shipped') DEFAULT 'new';

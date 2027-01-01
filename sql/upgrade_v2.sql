-- only if you installed before v2 (adds the item status column):
ALTER TABLE order_items ADD COLUMN vstatus ENUM('new','packed','shipped') DEFAULT 'new';

-- only if you installed v2 before:
ALTER TABLE orders ADD COLUMN coupon VARCHAR(30) NULL;
ALTER TABLE order_items ADD COLUMN comm_pct DECIMAL(4,1) NOT NULL DEFAULT 10.0;
UPDATE order_items i JOIN vendors v ON v.id=i.vendor_id SET i.comm_pct=v.commission_pct;
CREATE TABLE coupons(id INT AUTO_INCREMENT PRIMARY KEY,code VARCHAR(30) NOT NULL UNIQUE,kind ENUM('percent','fixed') DEFAULT 'percent',val INT NOT NULL,min_order INT DEFAULT 0,max_uses INT DEFAULT 0,used INT DEFAULT 0,expires DATE NULL,active TINYINT(1) DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE zones(id INT AUTO_INCREMENT PRIMARY KEY,name_bn VARCHAR(80),name_en VARCHAR(80),fee INT NOT NULL,active TINYINT(1) DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE payouts(id INT AUTO_INCREMENT PRIMARY KEY,vendor_id INT NOT NULL,amount INT NOT NULL,method VARCHAR(20),ref VARCHAR(60),note VARCHAR(200),created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(vendor_id) REFERENCES vendors(id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE banners(id INT AUTO_INCREMENT PRIMARY KEY,place ENUM('hero','promo') DEFAULT 'promo',title_bn VARCHAR(120),title_en VARCHAR(120),sub_bn VARCHAR(200),sub_en VARCHAR(200),img VARCHAR(190),link VARCHAR(60),sort INT DEFAULT 0,active TINYINT(1) DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE returns(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT NOT NULL,kind ENUM('return','refund','complaint') DEFAULT 'complaint',reason VARCHAR(500),status ENUM('open','approved','refunded','rejected') DEFAULT 'open',admin_note VARCHAR(300),created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(order_id) REFERENCES orders(id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO zones(name_bn,name_en,fee) VALUES('ঢাকা সিটি','Dhaka city',60),('ঢাকার বাইরে','Outside Dhaka',120);
INSERT INTO coupons(code,kind,val,min_order) VALUES('JUBO10','percent',10,0);

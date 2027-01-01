-- only if you installed v3 before:
CREATE TABLE settings(k VARCHAR(30) PRIMARY KEY,v VARCHAR(100)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO settings(k,v) VALUES('free_ship','2000');

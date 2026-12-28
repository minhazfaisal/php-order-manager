CREATE TABLE IF NOT EXISTS customer (
  id INT AUTO_INCREMENT PRIMARY KEY,
  c_name VARCHAR(100) NOT NULL,
  b_loc VARCHAR(100) NOT NULL,
  c_phone VARCHAR(25) NOT NULL
  c_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  d_date DATE NULL,
  status ENUM('pending','paid','shipped','delivered') DEFAULT 'pending',
  comment text null
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  i_name VARCHAR(100) NOT NULL,
  i_unit ENUM('KG','PKT') NOT NULL DEFAULT 'KG',
  i_qty INT NOT NULL DEFAULT 1,
  c_id INT NOT NULL,
  FOREIGN KEY (c_id) REFERENCES customer(id) ON DELETE CASCADE
);

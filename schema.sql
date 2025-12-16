CREATE DATABASE IF NOT EXISTS furniture_store;
USE furniture_store;

-- users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(125) NOT NULL,
    address VARCHAR(215) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    image VARCHAR(215),
    is_featured TINYINT(1) DEFAULT 0
);

-- cart items session based
CREATE TABLE cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    tax DECIMAL(10,2) NOT NULL,
    shipping_address TEXT NOT NULL,
    card_last4 VARCHAR(4),
    card_expiry VARCHAR(5),
    card_cvv VARCHAR(4),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- order items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price_each DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- products list for testing
INSERT INTO products (name, description, price, category, image, is_featured)
VALUES
('Four-seat Sectional',
 'Kilanda Dark Blue sectional with deep seat cushions and reversible back cushions for extra comfort.',
 1459.99, 'Living Room', 'four-seat-sectional.jpg', 1),

('Bathroom Vanity w/ Sink & Faucet',
 'Gray vanity with soft-closing drawers and easy water trap connection, great storage and worktop space.',
 559.99, 'Bathroom', 'bathroom-vanity-sink-faucet.jpg', 1),

('Queen Bed frame w/ storage',
 'Birch/white queen bed frame made from solid wood, durable and supportive, works with matching headboard.',
 659.99, 'Bedroom', 'queen-bed-frame-storage.jpg', 1),

('Three-drawer Daybed',
 'White daybed that pulls out into a double bed with spacious storage drawers and comfy sofa-style seating.',
 699.99, 'Bedroom', 'three-drawer-daybed.jpg', 0),

('Oak Table w/ Armchairs',
 'Brown-stained oak veneer table with beige armchairs, durable surface and washable chair covers included.',
 1549.99, 'Dining Room', 'oak-table-armchairs.jpg', 1),

('Cabinets w/ Drawers & Doors',
 'White cabinets with a practical worktop and flexible storage options, can be assembled in different ways.',
 329.99, 'Kitchen', 'cabinets-drawers-doors.jpg', 1),

('Twin Bunk Bed',
 'Dark gray twin bunk bed that saves floor space and includes a centered ladder, lower height for easier access.',
 199.99, 'Kids Room', 'twin-bunk-bed.jpg', 1),

('Kids Wardrobe',
 'White wardrobe sized to fit standard hangers with soft-closing doors that keep things quiet in kids rooms.',
 369.99, 'Kids Room', 'kids-wardrobe.jpg', 0),

('Corner Workstation',
 'White corner workstation with adjustable shelves, magnetic back panel and cable outlet for tidy organization.',
 259.99, 'Home Office', 'corner-workstation.jpg', 1),

('TV Storage combination',
 'Black-brown TV storage combo with drawers and cabinets plus cable outlets at the back to reduce visible cords.',
 179.99, 'Living Room', 'tv-storage-combination.jpg', 1),

('Riser Rail w/ Hand Shower',
 'Chrome-plated riser rail with hand shower, three spray options and even coverage, backed by a multi-year warranty.',
 79.99, 'Bathroom', 'riser-rail-hand-shower.jpg', 0),

('Thirteen-arm Chandelier',
 'Black chandelier with thirteen arms that can be twisted for different looks, includes light bulbs.',
 215.99, 'Dining Room', 'thirteen-arm-chandelier.jpg', 1),

('French Door Refrigerator',
 'Stainless look french door fridge with water and ice maker, adjustable shelves and LED lighting.',
 3279.99, 'Kitchen', 'french-door-refrigerator.jpg', 0),

('Office Chair',
 'Dark gray office chair with mesh back, lumbar support, armrests and adjustable height for long study or work sessions.',
 289.99, 'Home Office', 'office-chair.jpg', 0),

('Two-drawer Night Stand',
 'White-stain solid wood night stand with smooth-running drawers and a small insert for organizing small items.',
 129.99, 'Bedroom', 'two-drawer-night-stand.jpg', 0);

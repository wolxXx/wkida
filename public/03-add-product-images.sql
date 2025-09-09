-- Use the database
USE wkida_shop;

-- Create product_images table
CREATE TABLE IF NOT EXISTS product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_data LONGTEXT NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Add index for faster queries
CREATE INDEX idx_product_images_product_id ON product_images(product_id);

-- Insert sample data (base64 encoded placeholder image)
-- This is a very small transparent 1x1 pixel GIF
INSERT INTO product_images (product_id, image_data, created_at) VALUES
(1, 'R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7', NOW()),
(2, 'R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7', NOW());
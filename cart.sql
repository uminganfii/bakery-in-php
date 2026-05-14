CREATE TABLE cart_items (
    cart_item_id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    quantity INT,
    total DECIMAL(10,2),

    FOREIGN KEY (product_id)
    REFERENCES products(product_id)
);
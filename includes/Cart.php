<?php
class Cart {
    protected $db;
    protected $usePDO = false;
    
    public function __construct($db) {
        $this->db = $db;
        $this->usePDO = ($db instanceof PDO);
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }
    
    public function addItem($productId, $quantity = 1, $size = '42', $color = 'default') {
        $productId = (int)$productId;
        $quantity = max(1, (int)$quantity);
        
        // Check if product exists and has sufficient stock
        $product = $this->getProduct($productId);
        if (!$product) {
            return ['success' => false, 'message' => 'Produk tidak ditemukan'];
        }
        
        if ($product['stock'] < $quantity) {
            return ['success' => false, 'message' => 'Stok tidak mencukupi'];
        }
        
        // Create unique key for product variant
        $variantKey = $productId . '_' . $size . '_' . $color;
        
        // Add or update item in cart
        if (isset($_SESSION['cart'][$variantKey])) {
            $_SESSION['cart'][$variantKey]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$variantKey] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'size' => $size,
                'color' => $color,
                'added_at' => time()
            ];
        }
        
        return ['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang'];
    }
    
    public function updateItem($productId, $quantity) {
        $productId = (int)$productId;
        $quantity = max(0, (int)$quantity);
        
        if ($quantity === 0) {
            return $this->removeItem($productId);
        }
        
        // Check if product exists and has sufficient stock
        $product = $this->getProduct($productId);
        if (!$product) {
            return ['success' => false, 'message' => 'Produk tidak ditemukan'];
        }
        
        if ($product['stock'] < $quantity) {
            return ['success' => false, 'message' => 'Stok tidak mencukupi'];
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = $quantity;
            return ['success' => true, 'message' => 'Keranjang berhasil diperbarui'];
        }
        
        return ['success' => false, 'message' => 'Produk tidak ada di keranjang'];
    }
    
    public function removeItem($productId) {
        $productId = (int)$productId;
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            return ['success' => true, 'message' => 'Produk dihapus dari keranjang'];
        }
        return ['success' => false, 'message' => 'Produk tidak ditemukan di keranjang'];
    }
    
    public function clear() {
        $_SESSION['cart'] = [];
        return ['success' => true, 'message' => 'Keranjang dikosongkan'];
    }
    
    public function getItems() {
        $items = [];
        $total = 0;
        $totalItems = 0;
        
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $variantKey => $cartItem) {
                $productId = $cartItem['product_id'];
                
                // Get product details
                $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$productId]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($product) {
                    $quantity = $cartItem['quantity'];
                    $subtotal = $product['price'] * $quantity;
                    $total += $subtotal;
                    $totalItems += $quantity;
                    
                    $items[] = [
                        'id' => $productId,
                        'variant_key' => $variantKey,
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'image' => $product['image'],
                        'quantity' => $quantity,
                        'size' => $cartItem['size'],
                        'color' => $cartItem['color'],
                        'subtotal' => $subtotal,
                        'stock' => $product['stock']
                    ];
                }
            }
        }
        
        return [
            'items' => $items,
            'total' => $total,
            'total_items' => $totalItems
        ];
    }
    
    public function getTotal() {
        $cart = $this->getItems();
        return $cart['total'];
    }
    
    public function getTotalItems() {
        $cart = $this->getItems();
        return $cart['total_items'];
    }
    
    protected function getProduct($productId) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function checkout($userId, $shippingAddress, $shippingNote, $shippingExpedition, $shippingCost, $paymentMethod) {
        try {
            $this->db->beginTransaction();
            
            // Get cart items
            $cart = $this->getItems();
            if (empty($cart['items'])) {
                throw new Exception('Keranjang belanja kosong');
            }
            
            $paymentCode = null;
            if ($paymentMethod === 'Virtual Account') {
                $paymentCode = 'FLYNIX-' . strtoupper(substr(md5(uniqid()), 0, 10));
            }

            // Create order
            $stmt = $this->db->prepare("
                INSERT INTO orders (user_id, total_price, status, shipping_address, shipping_note, shipping_expedition, shipping_cost, payment_method, payment_code)
                VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, ?)
            ");
            
            $total = $cart['total'] + $shippingCost;
            $stmt->execute([
                $userId,
                $total,
                $shippingAddress,
                $shippingNote,
                $shippingExpedition,
                $shippingCost,
                $paymentMethod,
                $paymentCode ?? null
            ]);
            
            $orderId = $this->db->lastInsertId();
            
            // Add order items
            $stmt = $this->db->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ");
            
            foreach ($cart['items'] as $item) {
                // Update product stock
                $updateStmt = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $updateStmt->execute([$item['quantity'], $item['id']]);
                
                // Add order item
                $stmt->execute([
                    $orderId,
                    $item['id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
            
            // Clear cart
            $this->clear();
            
            $this->db->commit();
            return ['success' => true, 'order_id' => $orderId];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}

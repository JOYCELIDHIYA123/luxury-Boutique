<?php
require_once 'config.php';
require_once 'includes/header.php';

// Initialize cart if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart logic
if(isset($_GET['add_to_cart'])) {
    $product_id = (int)$_GET['add_to_cart'];
    $quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;
    
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    header('Location: cart.php');
    exit;
}

// Remove from cart
if(isset($_GET['remove_from_cart'])) {
    $product_id = (int)$_GET['remove_from_cart'];
    if(isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    header('Location: cart.php');
    exit;
}

// Update quantities
if(isset($_POST['update_cart'])) {
    foreach($_POST['quantities'] as $product_id => $quantity) {
        $product_id = (int)$_POST['product_ids'][$product_id];
        $quantity = (int)$quantity;
        
        if($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
    header('Location: cart.php');
    exit;
}

// Get cart products
$cart_items = [];
$total = 0;

if(!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM products WHERE id IN ($ids)";
    $result = $conn->query($sql);
    
    while($row = $result->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>

<div class="container py-5">
    <h1 class="mb-4">Your Shopping Cart</h1>
    
    <?php if(empty($cart_items)): ?>
        <div class="alert alert-info">Your cart is empty</div>
        <a href="products.php" class="btn btn-primary">Continue Shopping</a>
    <?php else: ?>
        <form method="post" action="cart.php">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cart_items as $item): ?>
                    <tr>
                        <td>
                            <input type="hidden" name="product_ids[]" value="<?= $item['id'] ?>">
                            <img src="assets/images/products/<?= $item['image'] ?>" width="50" class="me-3">
                            <?= $item['name'] ?>
                        </td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td>
                            <input type="number" name="quantities[<?= $item['id'] ?>]" 
                                   value="<?= $item['quantity'] ?>" min="1" class="form-control" style="width: 70px;">
                        </td>
                        <td>$<?= number_format($item['subtotal'], 2) ?></td>
                        <td>
                            <a href="cart.php?remove_from_cart=<?= $item['id'] ?>" class="btn btn-sm btn-danger">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                        <td colspan="2">$<?= number_format($total, 2) ?></td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="d-flex justify-content-between">
                <a href="products.php" class="btn btn-outline-primary">Continue Shopping</a>
                <div>
                    <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                    <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
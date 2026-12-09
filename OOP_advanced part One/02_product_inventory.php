<?php
// Week 6 – Product Inventory: private state, typed constructor, controlled stock changes
declare(strict_types=1);
session_start();

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

class Product
{
    public function __construct(
        private string $name,
        private float $price,
        private int $stock = 0
    ) {
        if ($price < 0 || $stock < 0) {
            throw new InvalidArgumentException('Price and stock cannot be negative.');
        }
    }

    public function getName(): string { return $this->name; }
    public function getPrice(): float { return $this->price; }
    public function getStock(): int { return $this->stock; }

    public function increaseStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be greater than zero.');
        }
        $this->stock += $quantity;
    }

    public function decreaseStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be greater than zero.');
        }
        if ($quantity > $this->stock) {
            throw new RuntimeException("Not enough stock: only {$this->stock} unit(s) of {$this->name} available.");
        }
        $this->stock -= $quantity;
    }

    public function isAvailable(): bool { return $this->stock > 0; }

    public function getInventoryValue(): float { return $this->price * $this->stock; }
}

// Initial catalogue (name, price in AFN, stock)
$catalogue = [
    ['Notebook A4', 80.0, 120],
    ['USB Flash 16GB', 450.0, 35],
    ['Wireless Mouse', 700.0, 18],
    ['Laptop Bag', 1800.0, 6],
];

// Rebuild the objects on each request, restoring stock saved in the session
$saved = is_array($_SESSION['stock'] ?? null) ? $_SESSION['stock'] : [];
$products = [];
foreach ($catalogue as $i => [$name, $price, $stock]) {
    $products[$i] = new Product($name, $price, (int) ($saved[$i] ?? $stock));
}

$message = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $index = filter_var($_POST['product'] ?? null, FILTER_VALIDATE_INT);
    $qty = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

    try {
        if ($action === 'reset') {
            foreach ($catalogue as $i => [$name, $price, $stock]) { $products[$i] = new Product($name, $price, $stock); }
            $message = 'Inventory reset.';
        } elseif ($index === false || !isset($products[$index])) {
            throw new InvalidArgumentException('Choose a valid product.');
        } elseif ($qty === false) {
            throw new InvalidArgumentException('Quantity must be a whole number.');
        } elseif ($action === 'increase') {
            $products[$index]->increaseStock($qty);
            $message = "Added $qty unit(s) to {$products[$index]->getName()}.";
        } elseif ($action === 'decrease') {
            $products[$index]->decreaseStock($qty);
            $message = "Removed $qty unit(s) from {$products[$index]->getName()}.";
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }
    } catch (InvalidArgumentException | RuntimeException $ex) {
        $error = $ex->getMessage();
    }
    $_SESSION['stock'] = array_map(fn(Product $p): int => $p->getStock(), $products);
}

$total = array_sum(array_map(fn(Product $p): float => $p->getInventoryValue(), $products));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Inventory</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Product Inventory</h1>
    <p class="muted">Product state is <code>private</code>. Stock can change only through <code>increaseStock()</code> and <code>decreaseStock()</code>, which prevent negative stock.</p>

    <?php if ($message !== ''): ?><div class="success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="error"><?= e($error) ?></div><?php endif; ?>

    <table>
        <tr><th>Product</th><th>Price (AFN)</th><th>Stock</th><th>Status</th><th>Inventory value</th></tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= e($p->getName()) ?></td>
                <td><?= number_format($p->getPrice(), 2) ?></td>
                <td><?= $p->getStock() ?></td>
                <td><span class="badge <?= $p->isAvailable() ? 'ok' : 'bad' ?>"><?= $p->isAvailable() ? 'Available' : 'Out of stock' ?></span></td>
                <td><?= number_format($p->getInventoryValue(), 2) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr><th colspan="4">Total inventory value</th><th><?= number_format($total, 2) ?></th></tr>
    </table>

    <h2>Change stock</h2>
    <form method="post" action="">
        <div class="row">
            <div>
                <label for="product">Product</label>
                <select id="product" name="product">
                    <?php foreach ($products as $i => $p): ?><option value="<?= $i ?>"><?= e($p->getName()) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div><label for="quantity">Quantity</label><input type="text" id="quantity" name="quantity" value="1"></div>
        </div>
        <button type="submit" name="action" value="increase">Increase stock</button>
        <button type="submit" name="action" value="decrease" class="danger">Decrease stock</button>
        <button type="submit" name="action" value="reset" class="light">Reset</button>
    </form>
</main>
</body>
</html>

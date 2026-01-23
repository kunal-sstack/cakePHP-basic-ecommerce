<!-- templates/Carts/view.php -->

<h2>Your Cart</h2>

<?php if (empty($cart->cart_items)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
<ul>
<?php foreach ($cart->cart_items as $item): ?>
    <li>
        <?= h($item->product->name) ?>
        (<?= $item->quantity ?>)
        — ₹<?= $item->product->price * $item->quantity ?>
    </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<p>
<?= $this->Html->link('Back to Categories', ['controller' => 'Categories', 'action' => 'index']) ?>
</p>

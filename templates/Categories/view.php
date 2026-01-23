<h2>Category: <?= h($category->name) ?></h2>

<?php if (empty($category->products)): ?>
    <p>No products available in this category.</p>
<?php else: ?>
    <ul>
    <?php foreach ($category->products as $product): ?>
        <li>
            <strong><?= h($product->name) ?></strong><br>
            Price: ₹<?= h($product->price) ?><br><br>

            <?= $this->Form->postLink(
                'Add to Cart',
                ['controller' => 'CartItems', 'action' => 'add', $product->id],
                [
                    'confirm' => 'Add "' . $product->name . '" to cart?',
                    'class' => 'add-to-cart'
                ]
            ) ?>
        </li>
        <hr>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p>
<?= $this->Html->link('← Back to Categories', ['action' => 'index']) ?> |
<?= $this->Html->link('View Cart', ['controller' => 'Carts', 'action' => 'view']) ?>
</p>

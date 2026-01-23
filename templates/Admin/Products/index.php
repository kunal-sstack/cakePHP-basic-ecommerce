<h2>Products – <?= h($category->name) ?></h2>

<p>
<?= $this->Html->link(
    'Add Product',
    ['action' => 'add', $category->id]
) ?>
</p>

<ul>
<?php foreach ($products as $product): ?>
    <li>
        <?= h($product->name) ?>
        — ₹<?= h($product->price) ?>
    </li>
<?php endforeach; ?>
</ul>

<p>
<?= $this->Html->link(
    'Back to Categories',
    ['controller' => 'Categories', 'action' => 'index']
) ?>
</p>

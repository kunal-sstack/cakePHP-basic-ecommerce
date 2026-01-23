<h2>Admin – Categories</h2>

<p>
<?= $this->Html->link('Add Category', ['action' => 'add']) ?>
</p>

<ul>
<?php foreach ($categories as $category): ?>
    <li>
        <?= h($category->name) ?>
        —
        <?= $this->Html->link(
            'Manage Products',
            ['controller' => 'Products', 'action' => 'index', $category->id]
        ) ?>
    </li>
<?php endforeach; ?>
</ul>

<p>
<?= $this->Html->link('Back to Dashboard', ['controller' => 'Dashboard', 'action' => 'index']) ?>
</p>

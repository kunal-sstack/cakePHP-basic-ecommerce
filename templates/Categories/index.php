<h2>Categories</h2>

<ul>
<?php foreach ($categories as $category): ?>
    <li>
        <?= $this->Html->link(
            h($category->name),
            ['action' => 'view', $category->id]
        ) ?>
    </li>
<?php endforeach; ?>
</ul>

<p>
<?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout']) ?>
</p>

<p>
<?= $this->Html->link('View Cart', ['controller' => 'Carts', 'action' => 'view']) ?>
</p>



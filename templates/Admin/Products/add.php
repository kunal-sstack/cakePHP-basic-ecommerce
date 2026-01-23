<h2>Add Product – <?= h($category->name) ?></h2>

<?= $this->Form->create($product) ?>
<?= $this->Form->control('name') ?>
<?= $this->Form->control('price') ?>
<?= $this->Form->button('Save Product') ?>
<?= $this->Form->end() ?>

<p>
<?= $this->Html->link(
    'Back',
    ['action' => 'index', $category->id]
) ?>
</p>

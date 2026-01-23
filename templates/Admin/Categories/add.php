<h2>Add Category</h2>

<?= $this->Form->create($category) ?>
<?= $this->Form->control('name') ?>
<?= $this->Form->button('Save') ?>
<?= $this->Form->end() ?>

<p>
<?= $this->Html->link('Back', ['action' => 'index']) ?>
</p>

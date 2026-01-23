<h2>Login</h2>

<?= $this->Form->create() ?>
<?= $this->Form->control('email') ?>
<?= $this->Form->control('password', ['type' => 'password']) ?>
<?= $this->Form->button('Login') ?>
<?= $this->Form->end() ?>

<p>
    <a href="<?= $this->Url->build(['action' => 'register']) ?>">Register</a>
</p>

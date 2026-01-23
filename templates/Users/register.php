<h2>Register</h2>

<?= $this->Form->create($user) ?>
<?= $this->Form->control('email') ?>
<?= $this->Form->control('password', ['type' => 'password']) ?>
<?= $this->Form->button('Register') ?>
<?= $this->Form->end() ?>

<p>
    <a href="<?= $this->Url->build(['action' => 'login']) ?>">Login</a>
</p>

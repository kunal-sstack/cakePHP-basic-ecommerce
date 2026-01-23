<?php
declare(strict_types=1);

namespace App\Controller;

class UsersController extends AppController
{
    public function login()
{
    $this->request->allowMethod(['get', 'post']);
    $result = $this->Authentication->getResult();

    if ($result && $result->isValid()) {
        $redirect = $this->request->getQuery('redirect');

        return $this->redirect(
            $redirect ?? [
                'controller' => 'Categories',
                'action' => 'index',
            ]
        );
    }

    if ($this->request->is('post')) {
        $this->Flash->error('Invalid email or password');
    }
}


    public function register()
    {
        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                // create empty cart for user
                $cart = $this->Users->Carts->newEntity([
                    'user_id' => $user->id
                ]);
                $this->Users->Carts->save($cart);

                $this->Flash->success('Registration successful. Please login.');
                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error('Registration failed');
        }

        $this->set(compact('user'));
    }

    public function logout()
{
    $this->request->allowMethod(['get', 'post']);

    $this->Authentication->logout();

    $this->Flash->success('You have been logged out.');

    return $this->redirect(['action' => 'login']);
}

}

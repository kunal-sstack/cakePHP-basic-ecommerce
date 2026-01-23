<?php
namespace App\Controller;

class CartsController extends AppController
{
    public function view()
    {
        $user = $this->Authentication->getIdentity();

        $cart = $this->Carts->find()
            ->where(['user_id' => $user->id])
            ->contain(['CartItems' => ['Products']])
            ->firstOrFail();

        $this->set(compact('cart'));
    }
}
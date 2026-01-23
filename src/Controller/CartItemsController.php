<?php
namespace App\Controller;

class CartItemsController extends AppController
{
    public function add($productId)
    {
        $this->request->allowMethod(['post']);

        $user = $this->Authentication->getIdentity();
        $cart = $this->CartItems->Carts
            ->find()
            ->where(['user_id' => $user->id])
            ->firstOrFail();

        // check if product already in cart
        $cartItem = $this->CartItems->find()
            ->where([
                'cart_id' => $cart->id,
                'product_id' => $productId
            ])
            ->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
        } else {
            $cartItem = $this->CartItems->newEntity([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => 1
            ]);
        }

        $this->CartItems->save($cartItem);

$this->Flash->success('Product added to cart successfully');

        return $this->redirect($this->referer());
    }
}

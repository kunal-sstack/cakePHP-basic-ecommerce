<?php
declare(strict_types=1);

namespace App\Controller\Admin;

class ProductsController extends AppController
{
    public function index($categoryId = null)
    {
        $category = $this->Products->Categories->get($categoryId);

        $products = $this->Products->find()
            ->where(['category_id' => $categoryId])
            ->all();

        $this->set(compact('products', 'category'));
    }

    public function add($categoryId = null)
    {
        $category = $this->Products->Categories->get($categoryId);
        $product = $this->Products->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['category_id'] = $categoryId;

            $product = $this->Products->patchEntity($product, $data);

            if ($this->Products->save($product)) {
                $this->Flash->success('Product added successfully');
                return $this->redirect(['action' => 'index', $categoryId]);
            }

            $this->Flash->error('Unable to add product');
        }

        $this->set(compact('product', 'category'));
    }
}

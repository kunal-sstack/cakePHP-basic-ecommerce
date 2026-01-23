<?php
declare(strict_types=1);

namespace App\Controller;

class CategoriesController extends AppController
{
    public function index()
    {
        $categories = $this->Categories->find()->all();
        $this->set(compact('categories'));
    }

    public function view($id = null)
{
    $category = $this->Categories->get($id, [
        'contain' => ['Products']
    ]);

    $this->set(compact('category'));
}

}




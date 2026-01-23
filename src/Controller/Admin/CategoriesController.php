<?php
declare(strict_types=1);

namespace App\Controller\Admin;

class CategoriesController extends AppController
{
    public function index()
    {
        $categories = $this->Categories->find()->all();
        $this->set(compact('categories'));
    }

    public function add()
    {
        $category = $this->Categories->newEmptyEntity();

        if ($this->request->is('post')) {
            $category = $this->Categories->patchEntity(
                $category,
                $this->request->getData()
            );

            if ($this->Categories->save($category)) {
                $this->Flash->success('Category added successfully');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('Unable to add category');
        }

        $this->set(compact('category'));
    }
}

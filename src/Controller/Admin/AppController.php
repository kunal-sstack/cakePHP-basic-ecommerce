<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController as BaseController;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;

class AppController extends BaseController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $user = $this->Authentication->getIdentity();

        if (!$user || $user->role !== 'admin') {
            $this->Flash->error('Admin access only');

            // stop execution cleanly
            $this->redirect([
                'controller' => 'Users',
                'action' => 'login',
                'prefix' => false
            ]);

            return;
        }
    }
}

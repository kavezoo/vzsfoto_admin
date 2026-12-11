<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;

/**
 * Galleries Controller
 *
 * @property \App\Model\Table\GalleriesTable $Galleries
 */
class GalleriesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        // Lapozás — globális: JeffAdmin.paginate.limit / maxLimit (config/paginate.php).
        // Helyi felülírás:
        // $this->paginate['limit'] = 10;
        // $this->paginate['maxLimit'] = 100;

        $query = $this->Galleries->find()
            ->contain(['Categories', 'Cities']);

        // Header kereső (?search=) — sessionből a JeffAdmin AppController állítja vissza.
        // Aktív: name (vagy title / első string). Többi mező / BelongsTo: uncomment.
        // Több szó: minden szóra AND; egy szón belül OR a mezőkön (bárhol, sorrend nélkül).
        $search = trim((string)$this->request->getQuery('search', ''));
        if ($search !== '') {
            $words = preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            // $query->leftJoinWith('Categories');
            // $query->leftJoinWith('Cities');

            foreach ($words as $word) {
                $like = '%' . addcslashes($word, '%_\\') . '%';
                $query->where([
                    'OR' => [
                        'Galleries.name LIKE' => $like,
                        // 'Galleries.slug LIKE' => $like,
                        // 'Galleries.subtitle LIKE' => $like,
                        // 'Categories.name LIKE' => $like,
                        // 'Cities.name LIKE' => $like,
                    ],
                ]);
            }

            $query->distinct(['Galleries.id']);
        }

        $galleries = $this->paginate($query);

        $this->set(compact('galleries'));
    }

    /**
     * View method
     *
     * @param string|null $id Gallery id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->rememberLastRecord($id);

        $gallery = $this->Galleries->get($id, contain: ['Categories', 'Cities', 'Photos']);
        //dd($id);
        //dd($gallery->toArray());
        $categories = $this->Galleries->Categories->find('list', limit: 200)->all();
        $cities = $this->Galleries->Cities->find('list', limit: 200)->all();
        $this->set(compact('gallery', 'categories', 'cities'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $gallery = $this->Galleries->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            //dd($data);
            $gallery = $this->Galleries->patchEntity($gallery, $data);
            //dd($gallery->toArray());
            //dd($gallery->getErrors());
            if ($this->Galleries->save($gallery)) {
                $this->Flash->success(__('The gallery has been saved.'));
                $this->rememberLastRecord($gallery->id);

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The gallery could not be saved. Please, try again.'));
        }
        $categories = $this->Galleries->Categories->find('list', limit: 200)->all();
        $cities = $this->Galleries->Cities->find('list', limit: 200)->all();
        $photos = $this->Galleries->Photos->find('list', limit: 200)->all();
        $this->set(compact('gallery', 'categories', 'cities', 'photos'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Gallery id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->rememberLastRecord($id);

        $gallery = $this->Galleries->get($id, contain: ['Photos']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            //dd($data);
            $gallery = $this->Galleries->patchEntity($gallery, $data);
            //dd($gallery->toArray());
            //dd($gallery->getErrors());
            if ($this->Galleries->save($gallery)) {
                $this->Flash->success(__('The gallery has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The gallery could not be saved. Please, try again.'));
        }
        $categories = $this->Galleries->Categories->find('list', limit: 200)->all();
        $cities = $this->Galleries->Cities->find('list', limit: 200)->all();
        $photos = $this->Galleries->Photos->find('list', limit: 200)->all();
        $this->set(compact('gallery', 'categories', 'cities', 'photos'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Gallery id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $gallery = $this->Galleries->get($id);
        foreach ($gallery->toArray() as $field => $value) {
            if (is_string($field) && str_ends_with($field, '_count') && (int)$value > 0) {
                $this->Flash->error(__('Cannot delete: related records exist'));

                return $this->redirect(['action' => 'index']);
            }
        }
        if ($this->Galleries->delete($gallery)) {
            $this->Flash->success(__('The gallery has been deleted.'));
        } else {
            $this->Flash->error(__('The gallery could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;

/**
 * Photos Controller
 *
 * @property \App\Model\Table\PhotosTable $Photos
 */
class PhotosController extends AppController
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

        $query = $this->Photos->find()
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
                        'Photos.name LIKE' => $like,
                        // 'Photos.description LIKE' => $like,
                        // 'Photos.slug LIKE' => $like,
                        // 'Photos.filename LIKE' => $like,
                        // 'Photos.location LIKE' => $like,
                        // 'Photos.camera LIKE' => $like,
                        // 'Photos.lens LIKE' => $like,
                        // 'Photos.exposure LIKE' => $like,
                        // 'Photos.aperture LIKE' => $like,
                        // 'Photos.iso LIKE' => $like,
                        // 'Photos.focal LIKE' => $like,
                        // 'Photos.dimensions LIKE' => $like,
                        // 'Categories.name LIKE' => $like,
                        // 'Cities.name LIKE' => $like,
                    ],
                ]);
            }

            $query->distinct(['Photos.id']);
        }

        $photos = $this->paginate($query);

        $this->set(compact('photos'));
    }

    /**
     * View method
     *
     * @param string|null $id Photo id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->rememberLastRecord($id);

        $photo = $this->Photos->get($id, contain: ['Categories', 'Cities', 'Galleries', 'Labels']);
        //dd($id);
        //dd($photo->toArray());
        $categories = $this->Photos->Categories->find('list', limit: 200)->all();
        $cities = $this->Photos->Cities->find('list', limit: 200)->all();
        $this->set(compact('photo', 'categories', 'cities'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $photo = $this->Photos->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            //dd($data);
            $photo = $this->Photos->patchEntity($photo, $data);
            //dd($photo->toArray());
            //dd($photo->getErrors());
            if ($this->Photos->save($photo)) {
                $this->Flash->success(__('The photo has been saved.'));
                $this->rememberLastRecord($photo->id);

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The photo could not be saved. Please, try again.'));
        }
        $categories = $this->Photos->Categories->find('list', limit: 200)->all();
        $cities = $this->Photos->Cities->find('list', limit: 200)->all();
        $galleries = $this->Photos->Galleries->find('list', limit: 200)->all();
        $labels = $this->Photos->Labels->find('list', limit: 200)->all();
        $this->set(compact('photo', 'categories', 'cities', 'galleries', 'labels'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Photo id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->rememberLastRecord($id);

        $photo = $this->Photos->get($id, contain: ['Galleries', 'Labels']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            //dd($data);
            $photo = $this->Photos->patchEntity($photo, $data);
            //dd($photo->toArray());
            //dd($photo->getErrors());
            if ($this->Photos->save($photo)) {
                $this->Flash->success(__('The photo has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The photo could not be saved. Please, try again.'));
        }
        $categories = $this->Photos->Categories->find('list', limit: 200)->all();
        $cities = $this->Photos->Cities->find('list', limit: 200)->all();
        $galleries = $this->Photos->Galleries->find('list', limit: 200)->all();
        $labels = $this->Photos->Labels->find('list', limit: 200)->all();
        $this->set(compact('photo', 'categories', 'cities', 'galleries', 'labels'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Photo id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $photo = $this->Photos->get($id);
        foreach ($photo->toArray() as $field => $value) {
            if (is_string($field) && str_ends_with($field, '_count') && (int)$value > 0) {
                $this->Flash->error(__('Cannot delete: related records exist'));

                return $this->redirect(['action' => 'index']);
            }
        }
        if ($this->Photos->delete($photo)) {
            $this->Flash->success(__('The photo has been deleted.'));
        } else {
            $this->Flash->error(__('The photo could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

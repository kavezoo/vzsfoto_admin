<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;

/**
 * GalleriesPhotos Controller
 *
 * @property \App\Model\Table\GalleriesPhotosTable $GalleriesPhotos
 */
class GalleriesPhotosController extends AppController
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

        $query = $this->GalleriesPhotos->find()
            ->contain(['Galleries', 'Photos']);

        // Header kereső (?search=) — sessionből a JeffAdmin AppController állítja vissza.
        // Aktív: name (vagy title / első string). Többi mező / BelongsTo: uncomment.
        // Több szó: minden szóra AND; egy szón belül OR a mezőkön (bárhol, sorrend nélkül).
        $search = trim((string)$this->request->getQuery('search', ''));
        if ($search !== '') {
            $words = preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            // $query->leftJoinWith('Galleries');
            // $query->leftJoinWith('Photos');

            foreach ($words as $word) {
                $like = '%' . addcslashes($word, '%_\\') . '%';
                $query->where([
                    'OR' => [
                        'GalleriesPhotos.photo_id LIKE' => $like,
                        // 'Galleries.name LIKE' => $like,
                        // 'Photos.name LIKE' => $like,
                    ],
                ]);
            }

            $query->distinct(['GalleriesPhotos.id']);
        }

        $galleriesPhotos = $this->paginate($query);

        $this->set(compact('galleriesPhotos'));
    }

    /**
     * View method
     *
     * @param string|null $id Galleries Photo id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->rememberLastRecord($id);

        $galleriesPhoto = $this->GalleriesPhotos->get($id, contain: ['Galleries', 'Photos']);
        //dd($id);
        //dd($galleriesPhoto->toArray());
        $galleries = $this->GalleriesPhotos->Galleries->find('list', limit: 200)->all();
        $photos = $this->GalleriesPhotos->Photos->find('list', limit: 200)->all();
        $this->set(compact('galleriesPhoto', 'galleries', 'photos'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $galleriesPhoto = $this->GalleriesPhotos->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            //dd($data);
            $galleriesPhoto = $this->GalleriesPhotos->patchEntity($galleriesPhoto, $data);
            //dd($galleriesPhoto->toArray());
            //dd($galleriesPhoto->getErrors());
            if ($this->GalleriesPhotos->save($galleriesPhoto)) {
                $this->Flash->success(__('The galleries photo has been saved.'));
                $this->rememberLastRecord($galleriesPhoto->id);

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The galleries photo could not be saved. Please, try again.'));
        }
        $galleries = $this->GalleriesPhotos->Galleries->find('list', limit: 200)->all();
        $photos = $this->GalleriesPhotos->Photos->find('list', limit: 200)->all();
        $this->set(compact('galleriesPhoto', 'galleries', 'photos'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Galleries Photo id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->rememberLastRecord($id);

        $galleriesPhoto = $this->GalleriesPhotos->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            //dd($data);
            $galleriesPhoto = $this->GalleriesPhotos->patchEntity($galleriesPhoto, $data);
            //dd($galleriesPhoto->toArray());
            //dd($galleriesPhoto->getErrors());
            if ($this->GalleriesPhotos->save($galleriesPhoto)) {
                $this->Flash->success(__('The galleries photo has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The galleries photo could not be saved. Please, try again.'));
        }
        $galleries = $this->GalleriesPhotos->Galleries->find('list', limit: 200)->all();
        $photos = $this->GalleriesPhotos->Photos->find('list', limit: 200)->all();
        $this->set(compact('galleriesPhoto', 'galleries', 'photos'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Galleries Photo id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $galleriesPhoto = $this->GalleriesPhotos->get($id);
        foreach ($galleriesPhoto->toArray() as $field => $value) {
            if (is_string($field) && str_ends_with($field, '_count') && (int)$value > 0) {
                $this->Flash->error(__('Cannot delete: related records exist'));

                return $this->redirect(['action' => 'index']);
            }
        }
        if ($this->GalleriesPhotos->delete($galleriesPhoto)) {
            $this->Flash->success(__('The galleries photo has been deleted.'));
        } else {
            $this->Flash->error(__('The galleries photo could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

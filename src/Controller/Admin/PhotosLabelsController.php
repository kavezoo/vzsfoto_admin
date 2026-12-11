<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;

/**
 * PhotosLabels Controller
 *
 * @property \App\Model\Table\PhotosLabelsTable $PhotosLabels
 */
class PhotosLabelsController extends AppController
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

        $query = $this->PhotosLabels->find()
            ->contain(['Photos', 'Labels']);

        // Header kereső (?search=) — sessionből a JeffAdmin AppController állítja vissza.
        // Aktív: name (vagy title / első string). Többi mező / BelongsTo: uncomment.
        // Több szó: minden szóra AND; egy szón belül OR a mezőkön (bárhol, sorrend nélkül).
        $search = trim((string)$this->request->getQuery('search', ''));
        if ($search !== '') {
            $words = preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            // $query->leftJoinWith('Photos');
            // $query->leftJoinWith('Labels');

            foreach ($words as $word) {
                $like = '%' . addcslashes($word, '%_\\') . '%';
                $query->where([
                    'OR' => [
                        'PhotosLabels.photo_id LIKE' => $like,
                        // 'Photos.name LIKE' => $like,
                        // 'Labels.name LIKE' => $like,
                    ],
                ]);
            }

            $query->distinct(['PhotosLabels.id']);
        }

        $photosLabels = $this->paginate($query);

        $this->set(compact('photosLabels'));
    }

    /**
     * View method
     *
     * @param string|null $id Photos Label id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->rememberLastRecord($id);

        $photosLabel = $this->PhotosLabels->get($id, contain: ['Photos', 'Labels']);
        //dd($id);
        //dd($photosLabel->toArray());
        $photos = $this->PhotosLabels->Photos->find('list', limit: 200)->all();
        $labels = $this->PhotosLabels->Labels->find('list', limit: 200)->all();
        $this->set(compact('photosLabel', 'photos', 'labels'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $photosLabel = $this->PhotosLabels->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            //dd($data);
            $photosLabel = $this->PhotosLabels->patchEntity($photosLabel, $data);
            //dd($photosLabel->toArray());
            //dd($photosLabel->getErrors());
            if ($this->PhotosLabels->save($photosLabel)) {
                $this->Flash->success(__('The photos label has been saved.'));
                $this->rememberLastRecord($photosLabel->id);

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The photos label could not be saved. Please, try again.'));
        }
        $photos = $this->PhotosLabels->Photos->find('list', limit: 200)->all();
        $labels = $this->PhotosLabels->Labels->find('list', limit: 200)->all();
        $this->set(compact('photosLabel', 'photos', 'labels'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Photos Label id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->rememberLastRecord($id);

        $photosLabel = $this->PhotosLabels->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            //dd($data);
            $photosLabel = $this->PhotosLabels->patchEntity($photosLabel, $data);
            //dd($photosLabel->toArray());
            //dd($photosLabel->getErrors());
            if ($this->PhotosLabels->save($photosLabel)) {
                $this->Flash->success(__('The photos label has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The photos label could not be saved. Please, try again.'));
        }
        $photos = $this->PhotosLabels->Photos->find('list', limit: 200)->all();
        $labels = $this->PhotosLabels->Labels->find('list', limit: 200)->all();
        $this->set(compact('photosLabel', 'photos', 'labels'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Photos Label id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $photosLabel = $this->PhotosLabels->get($id);
        foreach ($photosLabel->toArray() as $field => $value) {
            if (is_string($field) && str_ends_with($field, '_count') && (int)$value > 0) {
                $this->Flash->error(__('Cannot delete: related records exist'));

                return $this->redirect(['action' => 'index']);
            }
        }
        if ($this->PhotosLabels->delete($photosLabel)) {
            $this->Flash->success(__('The photos label has been deleted.'));
        } else {
            $this->Flash->error(__('The photos label could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

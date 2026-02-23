<?php

namespace App\Controllers;

use App\Models\TasksModel;
use App\Models\SpaltenModel;

class Tasks extends BaseController
{
    public function getIndex()
    {
        $tasksModel   = new TasksModel();
        $spaltenModel = new SpaltenModel();
        $boardsModel  = new \App\Models\BoardsModel();

        $boards = $boardsModel->orderBy('id', 'ASC')->findAll();

        $boardid = $this->request->getGet('boardid');
        if (empty($boardid) && !empty($boards)) {
            $boardid = $boards[0]['id'];
        }
        $boardid = (int)$boardid;

        $q = $this->request->getGet('q');

        $spalten = $spaltenModel
            ->where('boardsid', $boardid)
            ->where('geloescht', 0)
            ->orderBy('sortid', 'ASC')
            ->findAll();

        $tasks = $tasksModel->getTasksByBoardSpalten($boardid, $q);

        $data = [
            'boards'        => $boards,
            'activeBoardId' => $boardid,
            'spalten'       => $spalten,
            'tasks'         => $tasks,
            'q'             => $q,
        ];

        return view('templates/header')
            . view('templates/navbar')
            . view('pages/tasks', $data)
            . view('templates/footer');
    }

    public function getCreate()
    {
        $spaltenid = (int)$this->request->getGet('spaltenid');
        $boardid   = (int)$this->request->getGet('boardid');

        $personenModel = new \App\Models\PersonenModel();
        $personen      = $personenModel->getAllePersonen();

        return view('templates/header')
            . view('pages/tasks_form', [
                'task'      => null,
                'spaltenid' => $spaltenid,
                'boardid'   => $boardid,
                'personen'  => $personen,
            ])
            . view('templates/footer');
    }

    public function postCreate()
    {
        $model = new TasksModel();

        $erinnerungsdatum = $this->request->getPost('erinnerungsdatum');
        if ($erinnerungsdatum) {
            $erinnerungsdatum = str_replace('T', ' ', $erinnerungsdatum) . ':00';
        }

        $boardid   = (int)$this->request->getPost('boardid');
        $spaltenid = (int)$this->request->getPost('spaltenid');

        $personenid = $this->request->getPost('personenid');
        $personenid = ($personenid === '' ? null : (int)$personenid);

        $row = $model->selectMax('sortid')
            ->where('spaltenid', $spaltenid)
            ->where('geloescht', 0)
            ->first();

        $nextSort = (int)($row['sortid'] ?? 0) + 1;

        $model->insert([
            'tasks'            => $this->request->getPost('tasks'),
            'erinnerungsdatum' => $erinnerungsdatum,
            'erstelldatum'     => date('Y-m-d H:i:s'),
            'erinnerung'       => 1,
            'notizen'          => $this->request->getPost('notizen'),

            'personenid'  => $personenid,
            'taskartenid' => 1,
            'spaltenid'   => $spaltenid,
            'sortid'      => $nextSort,
            'erledigt'    => 0,
            'geloescht'   => 0,
        ]);

        return redirect()->to(site_url('tasks?boardid=' . $boardid));
    }

    public function getEdit($id)
    {
        $model = new TasksModel();
        $task  = $model->getTask($id);

        $boardid = (int)$this->request->getGet('boardid');

        $personenModel = new \App\Models\PersonenModel();
        $personen      = $personenModel->getAllePersonen();

        return view('templates/header')
            . view('pages/tasks_form', [
                'task'     => $task,
                'boardid'  => $boardid,
                'personen' => $personen,
            ])
            . view('templates/footer');
    }

    public function postEdit($id)
    {
        $model = new TasksModel();

        $erinnerungsdatum = $this->request->getPost('erinnerungsdatum');
        if ($erinnerungsdatum) {
            $erinnerungsdatum = str_replace('T', ' ', $erinnerungsdatum) . ':00';
        }

        $boardid   = (int)$this->request->getPost('boardid');
        $spaltenid = (int)$this->request->getPost('spaltenid');

        $personenid = $this->request->getPost('personenid');
        $personenid = ($personenid === '' ? null : (int)$personenid);

        $model->update($id, [
            'tasks'            => $this->request->getPost('tasks'),
            'erinnerungsdatum' => $erinnerungsdatum,
            'notizen'          => $this->request->getPost('notizen'),
            'spaltenid'        => $spaltenid,
            'personenid'       => $personenid,
        ]);

        return redirect()->to(site_url('tasks?boardid=' . $boardid));
    }

    public function postDelete($id)
    {
        $model = new TasksModel();
        $model->softDelete($id);

        $boardid = (int)$this->request->getPost('boardid');

        return redirect()->to(site_url('tasks?boardid=' . $boardid));
    }

    public function postIndex()
    {
        $action = $this->request->getPost('action');

        if ($action === 'saveOrder') {

            $payloadJson = $this->request->getPost('payload');
            $payload = json_decode($payloadJson, true);

            if (!is_array($payload) || empty($payload['columns']) || !is_array($payload['columns'])) {
                return $this->response
                    ->setStatusCode(400)
                    ->setJSON([
                        'status' => 'error',
                        'msg'    => 'Invalid payload'
                    ]);
            }

            $tasksModel = new \App\Models\TasksModel();
            $db = \Config\Database::connect();
            $db->transStart();

            foreach ($payload['columns'] as $spaltenId => $taskIds) {

                $spaltenId = (int)$spaltenId;
                if ($spaltenId <= 0 || !is_array($taskIds)) {
                    continue;
                }

                $sort = 1;
                foreach ($taskIds as $taskId) {
                    $taskId = (int)$taskId;
                    if ($taskId <= 0) continue;

                    $tasksModel->update($taskId, [
                        'spaltenid' => $spaltenId,
                        'sortid'    => $sort,
                    ]);

                    $sort++;
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response
                    ->setStatusCode(500)
                    ->setJSON([
                        'status' => 'error',
                        'msg'    => 'DB transaction failed',
                        'csrfHash' => csrf_hash(),
                    ]);
            }

            return $this->response->setJSON([
                'status'   => 'ok',
                'csrfHash' => csrf_hash(),
            ]);
        }

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'msg'    => 'Unknown action'
            ]);
    }

}
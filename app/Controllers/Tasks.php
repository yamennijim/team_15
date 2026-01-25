<?php

namespace App\Controllers;

use App\Models\TasksModel;

class Tasks extends BaseController
{
    public function getIndex()
    {
        $model = new TasksModel();
        $data['tasks'] = $model->getTasks();

        return view('templates/header')
            . view('pages/tasks', $data)
            . view('templates/footer');
    }

    public function getCreate()
    {
        return view('templates/header')
            . view('pages/tasks_form', ['task' => null])
            . view('templates/footer');
    }

    public function postCreate()
    {
        $model = new TasksModel();

        $erinnerungsdatum = $this->request->getPost('erinnerungsdatum');
        if ($erinnerungsdatum) {
            $erinnerungsdatum = str_replace('T', ' ', $erinnerungsdatum) . ':00';
        }

        $model->insert([
            'tasks'            => $this->request->getPost('tasks'),
            'erinnerungsdatum' => $erinnerungsdatum,
            'erstelldatum'     => date('Y-m-d H:i:s'),
            'erinnerung'       => 1,
            'notizen'          => $this->request->getPost('notizen'),

            'personenid'  => 4,
            'taskartenid' => 1,
            'spaltenid'   => 4,
            'sortid'      => 1,
            'erledigt'  => 0,
            'geloescht' => 0,
        ]);

        return redirect()->to(site_url('tasks'));
    }

    public function getEdit($id)
    {
        $model = new TasksModel();
        $task = $model->getTask($id);

        return view('templates/header')
            . view('pages/tasks_form', ['task' => $task])
            . view('templates/footer');
    }

    public function postEdit($id)
    {
        $model = new TasksModel();

        $erinnerungsdatum = $this->request->getPost('erinnerungsdatum');
        if ($erinnerungsdatum) {
            $erinnerungsdatum = str_replace('T', ' ', $erinnerungsdatum) . ':00';
        }

        $model->update($id, [
            'tasks'            => $this->request->getPost('tasks'),
            'erinnerungsdatum' => $erinnerungsdatum,
            'notizen'          => $this->request->getPost('notizen'),
        ]);

        return redirect()->to(site_url('tasks'));
    }

    public function postDelete($id)
    {
        $model = new TasksModel();
        $model->softDelete($id);

        return redirect()->to(site_url('tasks'));
    }
}
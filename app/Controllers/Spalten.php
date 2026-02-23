<?php

namespace App\Controllers;

use App\Models\SpaltenModel;
use App\Models\BoardsModel;

class Spalten extends BaseController
{
    public function getIndex()
    {
        $model = new SpaltenModel();
        $data['spalten'] = $model->getSpalten();

        return view('templates/header')
            . view('templates/navbar')
            . view('pages/spalten', $data)
            . view('templates/footer');
    }

    public function getCreate()
    {
        $boardsModel = new BoardsModel();

        return view('templates/header')
            . view('pages/spalten_form', [
                'spalte' => null,
                'boards' => $boardsModel->getBoards(),
                'error' => [],
            ])
            . view('templates/footer');
    }

    public function postCreate()
    {
        $boardsModel = new BoardsModel();

        $rules = [
            'boardsid' => 'required|integer',
            'spalte' => 'required',
            'beschreibung' => 'required',
            'sortid' => 'required|integer',
        ];

        $messages = [
            'boardsid' => [
                'required' => 'Bitte ein Board auswählen.',
                'integer' => 'Ungültiges Board.',
            ],
            'spalte' => [
                'required' => 'Bitte eine Spalte eingeben.',
            ],
            'beschreibung' => [
                'required' => 'Bitte eine Spaltenbeschreibung eingeben.',
            ],
            'sortid' => [
                'required' => 'Bitte eine Sortid eingeben.',
                'integer' => 'Sortid muss eine ganze Zahl sein.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            $data = [
                'spalte' => $this->request->getPost(),
                'error' => $this->validator->getErrors(),
                'boards' => $boardsModel->getBoards(),
            ];

            return view('templates/header')
                . view('pages/spalten_form', $data)
                . view('templates/footer');
        }

        $model = new SpaltenModel();

        $model->insert([
            'spalte' => $this->request->getPost('spalte'),
            'spaltenbeschreibung' => $this->request->getPost('beschreibung'),
            'sortid' => $this->request->getPost('sortid'),
            'boardsid' => $this->request->getPost('boardsid'),
            'erledigt' => 0,
            'geloescht' => 0,
        ]);

        return redirect()->to(site_url('spalten'));
    }

    public function getEdit($id)
    {
        $model = new SpaltenModel();
        $boardsModel = new BoardsModel();

        $spalte = $model->getSpalte($id);

        return view('templates/header')
            . view('pages/spalten_form', [
                'spalte' => $spalte,
                'boards' => $boardsModel->getBoards(),
                'error' => [],
            ])
            . view('templates/footer');
    }

    public function postEdit($id)
    {
        $boardsModel = new BoardsModel();

        $rules = [
            'boardsid' => 'required|integer',
            'spalte' => 'required',
            'beschreibung' => 'required',
            'sortid' => 'required|integer',
        ];

        $messages = [
            'boardsid' => [
                'required' => 'Bitte ein Board auswählen.',
                'integer' => 'Ungültiges Board.',
            ],
            'spalte' => [
                'required' => 'Bitte eine Spalte eingeben.',
            ],
            'beschreibung' => [
                'required' => 'Bitte eine Spaltenbeschreibung eingeben.',
            ],
            'sortid' => [
                'required' => 'Bitte eine Sortid eingeben.',
                'integer' => 'Sortid muss eine ganze Zahl sein.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            $data = [
                'spalte' => array_merge(['id' => $id], $this->request->getPost()),
                'error' => $this->validator->getErrors(),
                'boards' => $boardsModel->getBoards(),
            ];

            return view('templates/header')
                . view('pages/spalten_form', $data)
                . view('templates/footer');
        }

        $model = new SpaltenModel();

        $model->update($id, [
            'spalte' => $this->request->getPost('spalte'),
            'spaltenbeschreibung' => $this->request->getPost('beschreibung'),
            'sortid' => $this->request->getPost('sortid'),
            'boardsid' => $this->request->getPost('boardsid'),
        ]);

        return redirect()->to(site_url('spalten'));
    }

    public function postDelete($id)
    {
        $model = new SpaltenModel();
        $model->update($id, ['geloescht' => 1]);

        return redirect()->to(site_url('spalten'));
    }

}
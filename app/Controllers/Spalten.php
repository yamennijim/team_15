<?php

namespace App\Controllers;

use App\Models\SpaltenModel;

class Spalten extends BaseController
{
    public function getIndex()
    {
        $model = new SpaltenModel();
        $data['spalten'] = $model->getSpalten();

        return view('templates/header')
            . view('pages/spalten', $data)
            . view('templates/footer');
    }

    public function getCreate()
    {
        return view('templates/header')
            . view('pages/spalten_form', ['spalte' => null])
            . view('templates/footer');
    }

    public function postCreate()
    {
        $rules = [
            'spalte' => 'required',
            'beschreibung' => 'required',
            'sortid' => 'required|integer',
        ];

        $messages = [
            'spalte' => [
                'required' => 'Bitte eine Spalte eingeben.',
            ],
            'beschreibung' => [
                'required' => 'Bitte eine Spaltenbeschreibung eingeben.',
            ],
            'sortid' => [
                'required' => 'Bitte eine Sortid eingeben.',
                'integer'  => 'Sortid muss eine ganze Zahl sein.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            $data = [
                'spalte' => $this->request->getPost(),
                'error'  => $this->validator->getErrors(),
            ];

            return view('templates/header')
                . view('pages/spalten_form', $data)
                . view('templates/footer');
        }

        $model = new SpaltenModel();

        $model->insert([
            'spalte'              => $this->request->getPost('spalte'),
            'spaltenbeschreibung' => $this->request->getPost('beschreibung'),
            'sortid'              => $this->request->getPost('sortid'),
            'boardsid'            => 1,
            'erledigt'            => 0,
            'geloescht'           => 0,
        ]);

        return redirect()->to(site_url('spalten'));
    }

    public function getEdit($id)
    {
        $model = new SpaltenModel();
        $spalte = $model->getSpalte($id);

        return view('templates/header')
            . view('pages/spalten_form', ['spalte' => $spalte])
            . view('templates/footer');
    }

    public function postEdit($id)
    {
        $rules = [
            'spalte' => 'required',
            'beschreibung' => 'required',
            'sortid' => 'required|integer',
        ];

        $messages = [
            'spalte' => [
                'required' => 'Bitte eine Spalte eingeben.',
            ],
            'beschreibung' => [
                'required' => 'Bitte eine Spaltenbeschreibung eingeben.',
            ],
            'sortid' => [
                'required' => 'Bitte eine Sortid eingeben.',
                'integer'  => 'Sortid muss eine ganze Zahl sein.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            $data = [
                'spalte' => array_merge(['id' => $id], $this->request->getPost()),
                'error'  => $this->validator->getErrors(),
            ];

            return view('templates/header')
                . view('pages/spalten_form', $data)
                . view('templates/footer');
        }

        $model = new SpaltenModel();

        $model->update($id, [
            'spalte'              => $this->request->getPost('spalte'),
            'spaltenbeschreibung' => $this->request->getPost('beschreibung'),
            'sortid'              => $this->request->getPost('sortid'),
            'boardsid'            => 1,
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
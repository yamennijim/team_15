<?php

namespace App\Controllers;

use App\Models\BoardsModel;

class Boards extends BaseController
{
    public function getIndex()
    {
        $model = new BoardsModel();

        $data['boards'] = $model->getBoards();

        return view('templates/header')
            . view('templates/navbar')
            . view('pages/boards', $data)
            . view('templates/footer');
    }

    public function getCreate()
    {
        return view('templates/header')
            . view('pages/boards_form', ['board' => null, 'error' => []])
            . view('templates/footer');
    }

    public function postCreate()
    {
        $name = trim($this->request->getPost('name'));

        if ($name === '') {
            return view('templates/header')
                . view('pages/boards_form', [
                    'board' => null,
                    'error' => ['name' => 'Bitte eine Bezeichnung eingeben.']
                ])
                . view('templates/footer');
        }

        $model = new BoardsModel();
        $model->insert(['board' => $name]);

        return redirect()->to(site_url('boards'));
    }

    public function getEdit($id)
    {
        $model = new BoardsModel();
        $board = $model->getBoard($id);

        return view('templates/header')
            . view('pages/boards_form', ['board' => $board, 'error' => []])
            . view('templates/footer');
    }

    public function postEdit($id)
    {
        $name = trim($this->request->getPost('name'));

        if ($name === '') {
            $model = new BoardsModel();
            $board = $model->getBoard($id);

            return view('templates/header')
                . view('pages/boards_form', [
                    'board' => $board,
                    'error' => ['name' => 'Bitte eine Bezeichnung eingeben.']
                ])
                . view('templates/footer');
        }

        $model = new BoardsModel();
        $model->update($id, ['board' => $name]);

        return redirect()->to(site_url('boards'));
    }

    public function postDelete($id)
    {
        $model = new BoardsModel();
        $model->delete($id);

        return redirect()->to(site_url('boards'));
    }

}
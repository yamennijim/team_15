<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function getIndex()
    {
        $page = $this->request->getGet('page') ?? 'tasks';

        switch ($page) {
            case 'spalten':
                $bodyView = 'spalten';
                break;
            case 'spaltenErstellen':
                $bodyView = 'spalten_form';
                break;
            case 'boards':
                $bodyView = 'boards';
                break;
            case 'tasks':
            default:
                $bodyView = 'templates/startseite';
        }

        echo view('templates/header');
        echo view('templates/navbar');
        echo view($bodyView);
        echo view('templates/footer');
    }
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonenModel extends Model
{
    protected $table = 'personen';

    public function getAllePersonen(): array
    {
        return $this->select('id, vorname, name')
            ->orderBy('name', 'ASC')
            ->orderBy('vorname', 'ASC')
            ->findAll();
    }

}
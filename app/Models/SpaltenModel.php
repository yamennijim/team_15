<?php

namespace App\Models;

use CodeIgniter\Model;

class SpaltenModel extends Model
{
    protected $table      = 'spalten';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'boardsid',
        'sortid',
        'spalte',
        'spaltenbeschreibung',
        'erledigt',
        'geloescht',
    ];

    public function getSpalten()
    {
        return $this->where('geloescht', 0)
            ->orderBy('sortid', 'ASC')
            ->findAll();
    }

    public function getSpalte($id)
    {
        return $this->where('id', $id)->first();
    }

    public function softDelete($id)
    {
        return $this->update($id, ['geloescht' => 1]);
    }
}
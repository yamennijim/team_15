<?php

namespace App\Models;

use CodeIgniter\Model;

class TasksModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'personenid', 'taskartenid', 'spaltenid', 'sortid',
        'tasks', 'erstelldatum', 'erinnerungsdatum',
        'erinnerung', 'notizen', 'erledigt', 'geloescht'
    ];

    public function getTasks()
    {
        return $this->where('geloescht', 0)
            ->orderBy('tasks', 'ASC')
            ->findAll();
    }

    public function getTask($id)
    {
        return $this->where('id', $id)->first();
    }

    public function softDelete($id)
    {
        return $this->update($id, ['geloescht' => 1]);
    }
}

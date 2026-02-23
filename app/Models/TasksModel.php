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
        return $this->select('
            tasks.*,
            personen.name AS person_name,
            taskarten.taskartenicon AS task_icon
        ')
            ->join('personen', 'personen.id = tasks.personenid', 'left')
            ->join('taskarten', 'taskarten.id = tasks.taskartenid', 'left')
            ->where('tasks.geloescht', 0)
            ->orderBy('tasks.sortid', 'ASC')
            ->findAll();
    }

    public function getTasksByBoardSpalten(int $boardid, ?string $q = null): array
    {
        $builder = $this->builder();
        $builder->select('
            tasks.*,
            personen.name AS person_name,
            taskarten.taskartenicon AS task_icon
        ')
            ->join('spalten', 'spalten.id = tasks.spaltenid', 'inner')
            ->join('personen', 'personen.id = tasks.personenid', 'left')
            ->join('taskarten', 'taskarten.id = tasks.taskartenid', 'left')
            ->where('tasks.geloescht', 0)
            ->where('spalten.boardsid', $boardid)
            ->orderBy('tasks.sortid', 'ASC');

        if (!empty($q)) {
            $builder->groupStart()
                ->like('tasks.tasks', $q)
                ->orLike('tasks.notizen', $q)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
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
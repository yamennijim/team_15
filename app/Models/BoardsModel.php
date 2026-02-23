<?php

namespace App\Models;

use CodeIgniter\Model;

class BoardsModel extends Model
{
    protected $table = 'boards';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['board'];

    public function getBoards()
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }

    public function getBoard($id)
    {
        return $this->where('id', $id)->first();
    }

}
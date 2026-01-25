<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    // --------------------------------------------------------------------
    // Setup
    // --------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var list<string>
     */
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // --------------------------------------------------------------------
    // Rules
    // --------------------------------------------------------------------
    public $spalte = [
        'spalte'        => 'required',
        'beschreibung'  => 'required',
        'sortid'        => 'required|integer',
    ];

    public $spalte_errors = [
        'spalte' => [
            'required' => 'Bitte eine Spaltenbezeichnung eingeben.',
        ],
        'beschreibung' => [
            'required' => 'Bitte eine Spaltenbeschreibung eingeben.',
        ],
        'sortid' => [
            'required' => 'Bitte eine Sort-ID angeben.',
            'integer'  => 'Die Sort-ID muss eine Zahl sein.',
        ],
    ];

}

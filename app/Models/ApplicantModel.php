<?php namespace App\Models;

use CodeIgniter\Model;

class ApplicantModel extends Model
{
    protected $table = 'applicants';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'graduated_from', 'gpa', 'portfolio', 'created_by', 'created_at'];
    protected $useTimestamps = false; // karena pakai default CURRENT_TIMESTAMP

    protected $validationRules = [
        'name'            => 'required|min_length[3]',
        'graduated_from'  => 'permit_empty|string',
        'gpa'             => 'permit_empty|decimal|less_than_equal_to[4]|greater_than_equal_to[0]',
        'portfolio'       => 'permit_empty|string'
    ];

    protected $validationMessages = [
        'name' => [
            'required'    => 'Nama pelamar wajib diisi.',
            'min_length'  => 'Nama minimal 3 karakter.'
        ],
        'gpa' => [
            'decimal'               => 'IPK harus berupa angka desimal (misal: 3.50).',
            'less_than_equal_to'    => 'IPK tidak boleh lebih dari 4.00.',
            'greater_than_equal_to' => 'IPK tidak boleh kurang dari 0.'
        ]
    ];

    protected $skipValidation = false;
}

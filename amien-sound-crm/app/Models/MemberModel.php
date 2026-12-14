<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    protected $table         = 'members';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama', 'username', 'email', 'no_hp', 'alamat', 'tanggal_lahir',
        'poin', 'kategori_pelanggan', 'pipeline_stage', 'pipeline_notes', 'password',
    ];

    public function findByLogin(string $identity): ?array
    {
        $clean = trim($identity);
        return $this->groupStart()
            ->where('email', $clean)
            ->orWhere('username', $clean)
            ->groupEnd()
            ->first() ?: null;
    }
}

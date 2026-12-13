<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'username', 'email', 'no_hp', 'role', 'password', 'aktif'];

    public function findByLogin(string $identity): ?array
    {
        $clean = trim($identity);
        return $this->groupStart()
            ->where('username', $clean)
            ->orWhere('email', $clean)
            ->groupEnd()
            ->first() ?: null;
    }
}

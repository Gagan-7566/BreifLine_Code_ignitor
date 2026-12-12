<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * User model for reader and admin accounts.
 */
class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'email', 'password', 'role'];

    protected $useTimestamps = false;

    /**
     * Find a user account by email using a case-insensitive lookup.
     */
    public function findByEmail(string $email): ?array
    {
        $normalized = strtolower(trim($email));

        $user = $this->where('LOWER(email)', $normalized)->first();

        return $user ?: null;
    }
}

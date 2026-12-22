<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table = 'password_resets';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['user_type', 'user_email', 'token', 'expires_at', 'used'];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Create password reset token
     */
    public function createToken(string $userType, string $email): string
    {
        // Invalidate existing tokens
        $this->where('user_type', $userType)
             ->where('user_email', $email)
             ->where('used', 0)
             ->set(['used' => 1])
             ->update();

        // Create new token
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $this->insert([
            'user_type' => $userType,
            'user_email' => $email,
            'token' => hash('sha256', $token),
            'expires_at' => $expiresAt,
            'used' => 0,
        ]);

        return $token;
    }

    /**
     * Verify token
     */
    public function verifyToken(string $token, string $userType): ?array
    {
        $hashedToken = hash('sha256', $token);

        $reset = $this->where('token', $hashedToken)
                      ->where('user_type', $userType)
                      ->where('used', 0)
                      ->where('expires_at >', date('Y-m-d H:i:s'))
                      ->first();

        return $reset;
    }

    /**
     * Mark token as used
     */
    public function markUsed(int $id): bool
    {
        return $this->update($id, ['used' => 1]);
    }

    /**
     * Clean expired tokens
     */
    public function cleanExpired(): int
    {
        $builder = $this->builder();
        $builder->where('expires_at <', date('Y-m-d H:i:s'));
        $deleted = $builder->countAllResults(false);
        $builder->delete();
        
        return $deleted;
    }
}

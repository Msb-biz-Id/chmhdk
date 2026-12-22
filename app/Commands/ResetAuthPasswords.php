<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\LembagaModel;
use App\Models\RektoratModel;
use App\Models\AdminModel;

class ResetAuthPasswords extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'Auth';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'auth:reset-passwords';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Reset all Lembaga and Rektorat passwords to a standard strong password.';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'auth:reset-passwords [password]';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [
        'password' => 'The new password to set for all users (optional).',
    ];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        $newPassword = $params[0] ?? 'P@ssw0rdITB2026!';
        
        $lembagaModel = new LembagaModel();
        $rektoratModel = new RektoratModel();
        $adminModel = new AdminModel();

        CLI::write('Resetting passwords to: ' . $newPassword, 'yellow');

        // 1. Update Lembaga
        $lembagaUsers = $lembagaModel->findAll();
        $lCount = 0;
        $lHeaders = ['ID', 'Nama Lembaga', 'Email', 'Username'];
        $lData = [];
        foreach ($lembagaUsers as $user) {
            $lembagaModel->update($user['id'], ['password' => $newPassword]);
            $lData[] = [$user['id'], $user['nama_lembaga'] ?? '-', $user['email'] ?? '-', $user['username']];
            $lCount++;
        }
        CLI::write("Lembaga Users Updated:", 'cyan');
        CLI::table($lData, $lHeaders);

        // 2. Update Rektorat
        $rektoratUsers = $rektoratModel->findAll();
        $rCount = 0;
        $rHeaders = ['ID', 'Nama Lengkap', 'Email', 'Username'];
        $rData = [];
        foreach ($rektoratUsers as $user) {
            $rektoratModel->update($user['id'], ['password' => $newPassword]);
            $rData[] = [$user['id'], $user['nama_lengkap'] ?? '-', $user['email'] ?? '-', $user['username']];
            $rCount++;
        }
        CLI::write("Rektorat Users Updated:", 'cyan');
        CLI::table($rData, $rHeaders);

        // 3. Update Admin
        $adminUsers = $adminModel->findAll();
        $aCount = 0;
        $aHeaders = ['ID', 'Nama Lengkap', 'Username'];
        $aData = [];
        foreach ($adminUsers as $user) {
            $adminModel->update($user['id'], ['password' => $newPassword]);
            $aData[] = [$user['id'], $user['nama_lengkap'] ?? '-', $user['username']];
            $aCount++;
        }
        CLI::write("Admin Users Updated:", 'cyan');
        CLI::table($aData, $aHeaders);

        CLI::write('Password reset complete!', 'cyan');
    }
}

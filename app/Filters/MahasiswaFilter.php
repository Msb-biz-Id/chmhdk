<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class MahasiswaFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Check if mahasiswa is logged in
        if (!$session->get('mahasiswa_logged_in')) {
            // Store intended URL for redirect after login
            $session->set('redirect_url', current_url());
            
            return redirect()->to('/auth/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return $request;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do after
    }
}

<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    public function index()
    {
        //
    }

 public function logout()
{
    $session = session();
    
    $email = $session->get('usr_email');

    session()->destroy();

    return redirect()->to(base_url('/sign-in?email=' . urlencode($email)));
}



}

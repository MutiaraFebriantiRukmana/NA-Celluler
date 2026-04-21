<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        // langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('login');
    }

    public function loginProcess()
    {
        $session = session();
        $model = new UserModel();
        
        // Ambil input
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        //mencari user berdasarkan username
        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            // Verifikasi password 
            if (password_verify($password, $pass)) {
                $ses_data = [
                    'id_user'    => $data['id_user'],
                    'name'       => $data['name'],
                    'username'   => $data['username'],
                    'role'       => $data['role'],
                    'isLoggedIn' => true
                ];
                $session->set($ses_data);
                
                //redirect ke dashboard
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg', 'Password Salah');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }
}
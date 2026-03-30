<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('login');
        }

        return view('profile/index', [
            'user' => $user,
            'validation' => \Config\Services::validation()
        ]);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        
        // Validasi input
        $rules = [
            'name' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama harus diisi',
                    'min_length' => 'Nama minimal 3 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('validation', $this->validator);
        }

        $data = [
            'name' => $this->request->getPost('name')
        ];

        try {
            if ($this->userModel->update($userId, $data)) {
                session()->setFlashdata('success', 'Profil berhasil diperbarui');
                // Update session data
                session()->set('name', $data['name']);
            } else {
                session()->setFlashdata('error', 'Gagal memperbarui profil');
            }
        } catch (\Exception $e) {
            log_message('error', '[Profile Update] ' . $e->getMessage());
            session()->setFlashdata('error', 'Terjadi kesalahan saat memperbarui profil');
        }

        return redirect()->back();
    }

    public function changePassword()
    {
        $userId = session()->get('user_id');
        
        // Validasi input
        $rules = [
            'current_password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password saat ini harus diisi'
                ]
            ],
            'new_password' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Password baru harus diisi',
                    'min_length' => 'Password minimal 6 karakter'
                ]
            ],
            'confirm_password' => [
                'rules' => 'required|matches[new_password]',
                'errors' => [
                    'required' => 'Konfirmasi password harus diisi',
                    'matches' => 'Konfirmasi password tidak cocok'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('validation', $this->validator);
        }

        try {
            $user = $this->userModel->find($userId);
            $currentPassword = $this->request->getPost('current_password');
            $newPassword = $this->request->getPost('new_password');

            // Verify current password
            if (!password_verify($currentPassword, $user['password'])) {
                session()->setFlashdata('error', 'Password saat ini tidak sesuai');
                return redirect()->back();
            }

            // Update password
            $data = [
                'password' => password_hash($newPassword, PASSWORD_DEFAULT)
            ];

            if ($this->userModel->update($userId, $data)) {
                session()->setFlashdata('success', 'Password berhasil diubah');
            } else {
                session()->setFlashdata('error', 'Gagal mengubah password');
            }
        } catch (\Exception $e) {
            log_message('error', '[Password Change] ' . $e->getMessage());
            session()->setFlashdata('error', 'Terjadi kesalahan saat mengubah password');
        }

        return redirect()->back();
    }
} 
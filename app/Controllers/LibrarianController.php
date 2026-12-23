<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookRequestModel;

class LibrarianController extends BaseController
{
    private function checkLibrarian()
    {
        if (! session()->get('isLoggedIn') || session()->get('user_role') !== 'librarian') {
            return redirect()->to('/')->with('error', 'Unauthorized access.');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkLibrarian()) {
            return $redirect;
        }

        $requestModel = new BookRequestModel();

        $data['requests'] = $requestModel
            ->select('book_requests.*, users.username')
            ->join('users', 'users.id = book_requests.user_id', 'left')
            ->orderBy('book_requests.id', 'DESC')
            ->findAll();

        return view('librarian/dashboard', $data);
    }

    public function approve($id)
    {
        if ($redirect = $this->checkLibrarian()) {
            return $redirect;
        }

        $requestModel = new BookRequestModel();
        $requestModel->update($id, [
            'status'           => 'approved',
            'rejection_reason' => null,
        ]);

        return redirect()->to('/librarian/dashboard')->with('success', 'Book request approved.');
    }

    public function reject($id)
    {
        if ($redirect = $this->checkLibrarian()) {
            return $redirect;
        }

        $reason = trim((string) $this->request->getPost('rejection_reason'));

        if ($reason === '') {
            return redirect()->to('/librarian/dashboard')->with('error', 'Please provide a reason for rejecting the request.');
        }

        $requestModel = new BookRequestModel();
        $requestModel->update($id, [
            'status'           => 'rejected',
            'rejection_reason' => $reason,
        ]);

        return redirect()->to('/librarian/dashboard')->with('success', 'Book request rejected with reason.');
    }
}

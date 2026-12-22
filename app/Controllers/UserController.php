<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookRequestModel;

class UserController extends BaseController
{
    public function index()
    {
        $bookRequestModel = new BookRequestModel();
        $userId = session()->get('user_id') ?? session()->get('id');

        $data['requests'] = $bookRequestModel->where('user_id', $userId)->findAll();

        return view('user/dashboard', $data);
    }

    public function create()
    {
        return view('user/reader_view');
    }

    public function submitRequest()
    {
        $rules = [
            'bookname'    => 'required|min_length[2]|max_length[255]',
            'book_author' => 'required|min_length[2]|max_length[255]',
            'reason'      => 'required|min_length[3]|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bookRequestModel = new BookRequestModel();
        $userId = session()->get('user_id') ?? session()->get('id');

        $data = [
            'user_id'     => $userId,
            'bookname'    => $this->request->getPost('bookname'),
            'book_author' => $this->request->getPost('book_author'),
            'reason'      => $this->request->getPost('reason'),
            'status'      => 'pending',
        ];

        if ($bookRequestModel->save($data)) {
            return redirect()->to(base_url('user/dashboard'))->with('success', 'Book request submitted successfully!');
        }

        return redirect()->back()->withInput()->with('errors', ['Failed to save book request. Please try again.']);
    }
}

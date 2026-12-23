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
            'book_title'       => 'required|min_length[1]|max_length[50]',
            'author'           => 'required|regex_match[^[\p{L}\p{M}]]|min_length[1]|max_length[50]',
            'description'      => 'required|min_length[3]|max_length[200]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bookRequestModel = new BookRequestModel();
        $userId = session()->get('user_id') ?? session()->get('id');

        $data = [
            'user_id'          => $userId,
            'book_title'       => $this->request->getPost('book_title'),
            'author'           => $this->request->getPost('author'),
            'description'      => $this->request->getPost('description'),
            'status'           => 'pending',
        ];

        if ($bookRequestModel->save($data)) {
            return redirect()->to(base_url('user/dashboard'))->with('success', 'Book request submitted successfully!');
        }

        return redirect()->back()->withInput()->with('errors', ['Failed to save book request. Please try again.']);
    }
}

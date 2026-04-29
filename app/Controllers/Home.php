<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('user_form', [
            'errors'    => [],
            'old'       => [],
            'success'   => null,
            'submitted' => [],
        ]);
    }

    public function submit(): string
    {
        $data = [
            'name'     => trim((string) $this->request->getPost('name')),
            'age'      => trim((string) $this->request->getPost('age')),
            'email'    => trim((string) $this->request->getPost('email')),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => (string) $this->request->getPost('password'),
        ];

        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[50]|regex_match[/^[A-Za-z ]+$/]',
                'errors' => [
                    'required'    => 'Name is required.',
                    'min_length'  => 'Name must be at least 3 characters long.',
                    'max_length'  => 'Name cannot exceed 50 characters.',
                    'regex_match' => 'Name can contain only letters and spaces.',
                ],
            ],
            'age' => [
                'rules'  => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[120]',
                'errors' => [
                    'required'              => 'Age is required.',
                    'integer'               => 'Age must be a whole number.',
                    'greater_than_equal_to' => 'Age must be at least 1.',
                    'less_than_equal_to'    => 'Age cannot be greater than 120.',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|max_length[100]',
                'errors' => [
                    'required'    => 'Email is required.',
                    'valid_email' => 'Enter a valid email address.',
                    'max_length'  => 'Email cannot exceed 100 characters.',
                ],
            ],
            'phone' => [
                'rules'  => 'required|regex_match[/^\d{10}$/]',
                'errors' => [
                    'required'    => 'Phone number is required.',
                    'regex_match' => 'Phone number must be exactly 10 digits.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[8]|max_length[32]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).+$/]',
                'errors' => [
                    'required'    => 'Password is required.',
                    'min_length'  => 'Password must be at least 8 characters long.',
                    'max_length'  => 'Password cannot exceed 32 characters.',
                    'regex_match' => 'Password must include uppercase, lowercase, number, and special character.',
                ],
            ],
        ];

        if (! $this->validateData($data, $rules)) {
            return view('user_form', [
                'errors'    => $this->validator->getErrors(),
                'old'       => $data,
                'success'   => null,
                'submitted' => [],
            ]);
        }

        return view('user_form', [
            'errors'  => [],
            'old'     => [],
            'success' => 'Form submitted successfully.',
            'submitted' => [
                'name'  => $data['name'],
                'age'   => $data['age'],
                'email' => $data['email'],
                'phone' => $data['phone'],
            ],
        ]);
    }
}

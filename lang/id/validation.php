<?php

// Hanya aturan yang dipakai aplikasi; sisanya jatuh ke bahasa Inggris bawaan Laravel.
return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'numeric' => ':Attribute harus berupa angka.',
    'decimal' => ':Attribute maksimal memiliki 2 angka di belakang koma.',
    'digits' => ':Attribute harus terdiri dari :digits digit angka.',
    'unique' => ':Attribute sudah terdaftar.',
    'exists' => ':Attribute yang dipilih tidak ditemukan.',
    'between' => [
        'numeric' => ':Attribute harus antara :min dan :max.',
    ],
    'min' => [
        'numeric' => ':Attribute tidak boleh kurang dari :min.',
    ],
    'max' => [
        'numeric' => ':Attribute tidak boleh lebih dari :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
];

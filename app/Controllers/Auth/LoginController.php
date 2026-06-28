<?php

declare(strict_types=1);

namespace App\Controllers\Auth;

use CodeIgniter\Shield\Controllers\LoginController as ShieldLoginController;

class LoginController extends ShieldLoginController
{
    /**
     * Override login validation rules to respect validFields config.
     * Shield's default always requires 'email', even when validFields = ['username'].
     */
    protected function getValidationRules(): array
    {
        $authConfig = config('Auth');
        $validFields = $authConfig->validFields ?? ['email'];

        $rules = [];

        foreach ($validFields as $field) {
            $propName = $field . 'ValidationRules';
            $rules[$field] = $authConfig->{$propName} ?? [
                'label' => 'Auth.' . $field,
                'rules' => ['required'],
            ];
        }

        $rules['password'] = [
            'label'  => 'Auth.password',
            'rules'  => ['required'],
            'errors' => [],
        ];

        return $rules;
    }
}

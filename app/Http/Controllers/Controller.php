<?php

namespace App\Http\Controllers;

use App\Traits\WithReturnResponse;

abstract class Controller
{
    use WithReturnResponse;

    protected function authorize(string $ability)
    {
        if (! auth()->user() || ! auth()->user()->can($ability)) {
            throw new \Illuminate\Auth\Access\AuthorizationException('This action is unauthorized.', 403);
        }

        return true;
    }
}

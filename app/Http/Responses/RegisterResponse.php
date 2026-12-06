<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->isProducteur()) {
            return redirect('/producteur/dashboard');
        }

        return redirect('/dashboard');
    }
}

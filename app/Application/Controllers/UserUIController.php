<?php

namespace App\Application\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class UserUIController extends Controller
{
    public function index(): View
    {
        return view('users');
    }
}

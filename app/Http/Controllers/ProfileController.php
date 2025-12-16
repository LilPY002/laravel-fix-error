<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     * (Hiển thị form sửa profile)
     */
    public function edit(Request $request): View
    {
        // Vì chúng ta chưa tạo view profile, nên tạm thời trả về view dashboard
        return view('dashboard');
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Tạm thời trả về trang dashboard
        return Redirect::route('dashboard');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Tạm thời trả về trang chủ
        return Redirect::to('/');
    }
}
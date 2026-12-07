<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\AdminRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function show(): View
    {
        return view('admin.login');
    }

    public function login(Request $request, AdminRepository $admins): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:180'],
            'password' => ['required', 'string', 'max:200'],
        ]);

        $this->bootstrapFirstAdmin($admins, $credentials);

        if (! Auth::guard('admin')->attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Identifiants invalides.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.jobs.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Creates the first account from .env when the store is empty and the
     * submitted credentials match, so shared hosting needs no SSH access.
     *
     * @param  array{email: string, password: string}  $credentials
     */
    private function bootstrapFirstAdmin(AdminRepository $admins, array $credentials): void
    {
        $email = (string) config('admin.bootstrap.email');
        $password = (string) config('admin.bootstrap.password');

        if ($email === '' || strlen($password) < 12 || $admins->count() > 0) {
            return;
        }

        $matches = hash_equals($admins->normalizeEmail($email), $admins->normalizeEmail($credentials['email']))
            && hash_equals($password, $credentials['password']);

        if ($matches) {
            $admins->create('Administrateur', $email, $password);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\AdminRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function __construct(private readonly AdminRepository $admins) {}

    public function index(): View
    {
        return view('admin.admins.index', [
            'admins' => $this->admins->all(),
            'currentId' => (int) Auth::guard('admin')->id(),
        ]);
    }

    public function create(): View
    {
        return view('admin.admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:180'],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ], [], ['name' => 'nom', 'password' => 'mot de passe']);

        if ($this->admins->findByEmail($data['email'])) {
            return back()->withErrors(['email' => 'Un administrateur utilise déjà cet e-mail.'])->onlyInput('name', 'email');
        }

        $this->admins->create($data['name'], $data['email'], $data['password']);

        return redirect()->route('admin.admins.index')->with('status', 'Administrateur ajouté.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($id === (int) Auth::guard('admin')->id()) {
            return back()->withErrors(['admin' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        if (! $this->admins->find($id)) {
            abort(404);
        }

        $this->admins->delete($id);

        return back()->with('status', 'Administrateur supprimé.');
    }

    public function editPassword(): View
    {
        return view('admin.admins.password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ], [], ['current_password' => 'mot de passe actuel', 'password' => 'nouveau mot de passe']);

        $user = Auth::guard('admin')->user();

        if (! Hash::check($request->string('current_password')->toString(), $user->getAuthPassword())) {
            return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
        }

        $this->admins->updatePassword((int) $user->getAuthIdentifier(), $request->string('password')->toString());

        return redirect()->route('admin.jobs.index')->with('status', 'Mot de passe modifié.');
    }
}

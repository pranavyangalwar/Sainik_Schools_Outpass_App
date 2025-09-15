<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Login extends Component
{
    public $name, $email, $username, $password, $users = [];

    public function mount()
    {
        $this->users = \App\Models\User::all();
    }

    public function register()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'username' => 'required|min:3',
            'password' => 'required|min:5',
        ]);
        $user = new \App\Models\User();
        $user->name = $this->name;
        $user->email = $this->email;
        $user->username = $this->username;
        $user->password = bcrypt($this->password);
        $user->save();
        $this->mount();
        return redirect('/Login');
    }

    public function login()
    {
        $this->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $loginField = filter_var($this->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (!Auth::attempt([$loginField => $this->username, 'password' => $this->password])) {
            Session::flash('error', 'Invalid username or password');
            return;
        }

        return redirect('/Admin');
    }

    public function deleteUser($id)
    {
        $user = \App\Models\User::find($id);
        $user->delete();
        $this->mount();
    }
    public function render()
    {
        return view('livewire.admin.login');
    }
}

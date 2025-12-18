<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Http;

class Users extends Component
{
    use WithFileUploads;

    public string $search = '';

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public $avatar;

    protected $queryString = ['search'];

    public function createNewUser()
    {
        $validated = $this->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($this->avatar) {
            $validated['avatar'] = $this->avatar->store('avatar', 'public');
        }

        $response = Http::post('http://localhost:8000/api/users', $validated);

        if (!$response->successful()) {
            $this->addError('api', 'Failed to create user');
            return;
        }

        $this->reset(['name', 'email', 'password', 'avatar']);
        session()->flash('success', 'User successfully created!');
    }

    public function render()
    {
        $response = Http::get('http://localhost:8000/api/users', [
            'search' => $this->search,
        ]);

        return view('livewire.users', [
            'users' => $response->json('data') ?? [],
        ]);
    }
}

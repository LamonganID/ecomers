<?php

namespace App\Livewire\Admin\Page\Categories;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
#[Title('Create Category')]
class Create extends Component
{
    use WithFileUploads, WithPagination;
    protected $paginationTheme = 'tailwind';
    public $name;
    public $slug;
    public $image;
    public $loading = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:categories,slug',
        'image' => 'nullable|image|max:2048',
    ];

    public function save()
    {
        $this->validate();

        // Handle image upload if provided
        $path_gambar = null;
        if ($this->image) {
            $path_gambar = $this->image->store('categories', 'public');
        }

        \App\Models\Category::create([
            'name' => $this->name,
            'slug' => $this->slug,
            'path_gambar' => $path_gambar,
        ]);

        session()->flash('message', 'Category created successfully.');

        return redirect()->route('categories');
    }

    public function resetForm()
    {
        $this->name = '';
        $this->slug = '';
        $this->image = null;
    }
    public function cancel()
    {
        $this->resetForm();
        return redirect()->route('categories');
    }

    public function render()
    {
        return view('livewire.admin.page.categories.create');
    }
}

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

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:categories,slug',
        'image' => 'nullable|image|max:2048', // Optional image upload
    ];

    public function save()
    {
        $this->validate();

        // Handle image upload if provided
        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('categories', 'public');
        }

        \App\Models\Category::create([
            'name' => $this->name,
            'slug' => $this->slug,
            'image_path' => $imagePath,
        ]);

        session()->flash('message', 'Category created successfully.');

        return redirect()->route('categories');
    }
    public function render()
    {
        return view('livewire.admin.page.categories.create');
    }
}

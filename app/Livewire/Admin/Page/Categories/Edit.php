<?php

namespace App\Livewire\Admin\Page\Categories;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use App\Models\Category;

#[Title('Edit Category')]
class Edit extends Component
{
    use WithFileUploads;

    public $category;
    public $name;
    public $slug;
    public $image;
    public $existingImage;
    public $loading = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $this->category->id,
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function mount(Category $category)
    {
        $this->category = $category;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->existingImage = $category->path_gambar;
    }

    public function updatedName($value)
    {
        $this->slug = \Illuminate\Support\Str::slug($value);
    }

    public function update()
    {
        $this->validate();

        $path_gambar = $this->category->path_gambar;
        if ($this->image) {
            $path_gambar = $this->image->store('categories', 'public');
        }

        $this->category->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'path_gambar' => $path_gambar,
        ]);

        session()->flash('message', 'Category updated successfully.');

        return redirect()->route('categories');
    }

    public function render()
    {
        return view('livewire.admin.page.categories.edit');
    }
}

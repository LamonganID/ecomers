<?php

namespace App\Livewire\Admin\Page\Categories;

use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;

use Livewire\Attributes\Title;
use function Livewire\Volt\usesPagination;
#[Title('Categories Management')]
class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $confirmingDelete = false;
    public $categoryToDelete;

    public function addCategory()
    {
        return $this->redirect(route('categories.create'));
    }

    public function editCategory($categoryId)
    {
        return $this->redirect(route('categories.edit', $categoryId));
    }

    public function confirmDelete($categoryId)
    {
        $this->confirmingDelete = true;
        $this->categoryToDelete = $categoryId;
    }

    public function deleteCategory()
    {
        $category = Category::find($this->categoryToDelete);
        if ($category) {
            $category->delete();
            session()->flash('message', 'Category deleted successfully.');
        } else {
            session()->flash('error', 'Category not found.');
        }
        $this->confirmingDelete = false;
        $this->reload();
    }

    public function reload()
    {
        $this->resetPage();
    }
    public function render()
    {
        $categories = Category::when($this->search, function($query) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('slug', 'like', '%' . $this->search . '%');
        })->orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.page.categories.index', compact('categories'));
    }
}

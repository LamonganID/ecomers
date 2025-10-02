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

    public function addCategory()
    {
        return $this->redirect(route('categories.create'));
    }
    public function deleteCategory($categoryId)
    {
        $category = Category::find($categoryId);
        if ($category) {
            $category->delete();
            session()->flash('message', 'Category deleted successfully.');
        } else {
            session()->flash('error', 'Category not found.');
        }
        $this->reload();
    }

    public function reload()
    {
        $this->resetPage();
    }
    public function render()
    {
        $categories = Category::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.page.categories.index', compact('categories'));
    }
}

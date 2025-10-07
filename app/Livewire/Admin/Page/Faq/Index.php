<?php

namespace App\Livewire\Admin\Page\Faq;

use Livewire\Component;
use App\Models\Faq;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('FAQ Management')]
class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $confirmingDelete = false;
    public $faqToDelete;

    public function addFaq()
    {
        return $this->redirect(route('admin.faqs.create'));
    }

    public function editFaq($faqId)
    {
        return $this->redirect(route('admin.faqs.edit', $faqId));
    }

    public function confirmDelete($faqId)
    {
        $this->faqToDelete = $faqId;
        $this->confirmingDelete = true;
    }

    public function deleteFaq()
    {
        Faq::find($this->faqToDelete)?->delete();
        $this->confirmingDelete = false;
        $this->faqToDelete = null;
        session()->flash('message', 'FAQ deleted successfully.');
    }

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->resetPage();
    }

    public function render()
    {
        $faqs = Faq::when($this->search, function ($query) {
            $query->where('question', 'like', '%' . $this->search . '%')
                  ->orWhere('answer', 'like', '%' . $this->search . '%');
        })
        ->orderBy($this->sortBy, $this->sortDirection)
        ->paginate(10);

        return view('livewire.admin.page.faq.index', [
            'faqs' => $faqs,
        ]);
    }
}

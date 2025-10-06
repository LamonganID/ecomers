<?php

namespace App\Livewire\Admin\Page\Faq;

use Livewire\Component;
use App\Models\Faq;
use Livewire\Attributes\Title;

#[Title('Create FAQ')]
class Create extends Component
{
    public $question = '';
    public $answer = '';
    public $order = 0;

    protected $rules = [
        'question' => 'required|string|max:255',
        'answer' => 'required|string',
        'order' => 'integer|min:0',
    ];

    public function save()
    {
        $this->validate();

        Faq::create([
            'question' => $this->question,
            'answer' => $this->answer,
            'order' => $this->order,
        ]);

        session()->flash('message', 'FAQ created successfully.');
        return $this->redirect(route('admin.faqs.index'));
    }

    public function render()
    {
        return view('livewire.admin.page.faq.create');
    }
}

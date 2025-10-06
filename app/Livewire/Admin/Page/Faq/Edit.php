<?php

namespace App\Livewire\Admin\Page\Faq;

use Livewire\Component;
use App\Models\Faq;
use Livewire\Attributes\Title;

#[Title('Edit FAQ')]
class Edit extends Component
{
    public $faqId;
    public $question = '';
    public $answer = '';
    public $order = 0;

    protected $rules = [
        'question' => 'required|string|max:255',
        'answer' => 'required|string',
        'order' => 'integer|min:0',
    ];

    public function mount($faqId)
    {
        $faq = Faq::findOrFail($faqId);
        $this->faqId = $faq->id;
        $this->question = $faq->question;
        $this->answer = $faq->answer;
        $this->order = $faq->order;
    }

    public function update()
    {
        $this->validate();

        $faq = Faq::findOrFail($this->faqId);
        $faq->update([
            'question' => $this->question,
            'answer' => $this->answer,
            'order' => $this->order,
        ]);

        session()->flash('message', 'FAQ updated successfully.');
        return $this->redirect(route('admin.faqs.index'));
    }

    public function render()
    {
        return view('livewire.admin.page.faq.edit');
    }
}

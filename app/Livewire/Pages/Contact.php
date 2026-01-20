<?php

namespace App\Livewire\Pages;

use App\Models\ContactMessage;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('İletişim - YK Makina')]
class Contact extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $message = '';
    public bool $privacy = false;

    public function submit(): void
    {
        $data = $this->validate([
            'name' => 'required|min:3|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'required|max:40',
            'subject' => 'required|max:120',
            'message' => 'required|min:10|max:500',
        ], [
            'name.required' => __('validation_name_required') ?? 'Ad Soyad zorunludur',
            'name.min' => __('validation_name_min') ?? 'Ad Soyad en az 3 karakter olmalıdır',
            'email.required' => __('validation_email_required') ?? 'E-posta zorunludur',
            'email.email' => __('validation_email_email') ?? 'Geçerli bir e-posta adresi giriniz',
            'phone.required' => __('validation_phone_required') ?? 'Telefon zorunludur',
            'subject.required' => __('validation_subject_required') ?? 'Konu seçimi zorunludur',
            'message.required' => __('validation_message_required') ?? 'Mesaj zorunludur',
            'message.min' => __('validation_message_min') ?? 'Mesaj en az 10 karakter olmalıdır',
        ]);

        ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'is_read' => false,
        ]);

        session()->flash(
            'success',
            __('form_success') ?? 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.'
        );

        $this->reset(['name', 'email', 'phone', 'subject', 'message', 'privacy']);
    }

    public function render()
    {
        return view('livewire.pages.contact');
    }
}

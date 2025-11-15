<?php

namespace App\Livewire;

use Livewire\Component;

class ConfirmationModal extends Component
{
    public $show = false;
    public $title = 'Konfirmasi Tindakan';
    public $message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
    public $needsReason = false;
    public $reasonInput = '';
    public $reasonLabel = 'Alasan';
    public $reasonPlaceholder = 'Masukkan alasan...';
    public $formToSubmit = null;

    protected $listeners = [
        'openConfirmationData' => 'openConfirmationData',
        'closeModal' => 'closeModal',
    ];

    public function openConfirmationData($data)
    {
        $this->title = $data['title'] ?? $this->title;
        $this->message = $data['message'] ?? $this->message;
        $this->formToSubmit = $data['formId'] ?? $this->formToSubmit;
        $this->needsReason = $data['needsReason'] ?? false;
        $this->reasonLabel = $data['reasonLabel'] ?? $this->reasonLabel;
        $this->reasonPlaceholder = $data['reasonPlaceholder'] ?? $this->reasonPlaceholder;
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
        $this->reasonInput = '';
    }

    public function confirmAction()
    {
        // Emit event untuk menangani submit form di frontend
        $this->dispatch('confirm-action',
            formId: $this->formToSubmit,
            reason: $this->needsReason ? $this->reasonInput : null
        );

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.confirmation-modal');
    }
}
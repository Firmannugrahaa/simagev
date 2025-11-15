<?php

namespace App\Livewire\Superuser;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    protected $queryString = ['search', 'statusFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function viewInvoice($invoiceId)
    {
        return redirect()->route('invoice.show', $invoiceId);
    }

    public function exportInvoice($invoiceId, $format)
    {
        return redirect()->route('invoices.export', ['invoice' => $invoiceId, 'format' => $format]);
    }

    public function render()
    {
        $invoices = Invoice::query()
            ->when($this->search, function ($query) {
                $query->where('invoice_number', 'like', '%' . $this->search . '%')
                      ->orWhereHas('event', function ($query) {
                          $query->where('name', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('client', function ($query) {
                          $query->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->with(['event', 'client'])
            ->latest()
            ->paginate(10);

        return view('livewire.superuser.invoice-list', [
            'invoices' => $invoices,
        ]);
    }
}

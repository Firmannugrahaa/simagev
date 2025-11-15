<?php

namespace App\Http\Controllers\SuperUser;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of all invoices for the SuperUser.
     */
    public function index(Request $request)
    {
        return view('superuser.invoices.index');
    }
}

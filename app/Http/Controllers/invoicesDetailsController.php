<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\invoice_details;
use App\Models\InvoiceAttachment;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class invoicesDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)

    {
        $invoices = Invoice::where('id', $id)->first();
        $details  = invoice_details::where('id_Invoice', $id)->get();
        $attachments  = InvoiceAttachment::where('invoice_id', $id)->get();

        return view('invoices.details_invoice', compact('invoices', 'details', 'attachments'));
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\invoices_details  $invoices_details
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $invoices = InvoiceAttachment::findOrFail($request->id_file);
        $invoices->delete();
        Storage::disk('public_uploads')->delete($request->invoice_number . '/' . $request->file_name);
        session()->flash('delete', 'تم حذف المرفق بنجاح');
        return back();
    }

    // public function get_file($invoice_number, $file_name)

    // {
    //     $contents = Storage::disk('public_uploads')->getDriver()->getAdapter()->applyPathPrefix($invoice_number . '/' . $file_name);
    //     return response()->download($contents);
    // }
    public function get_file($invoice_number, $file_name)
    {
        $path = $invoice_number . '/' . $file_name;

        if (!Storage::disk('public_uploads')->exists($path)) {
            abort(404);
        }

        return response()->download(
            Storage::disk('public_uploads')->path($path)
        );
    }

    public function open_file($invoice_number, $file_name)
    {
        $path = $invoice_number . '/' . $file_name;

        if (!Storage::disk('public_uploads')->exists($path)) {
            abort(404);
        }

        return response()->file(
            Storage::disk('public_uploads')->path($path)
        );
    }



    // public function open_file($invoice_number, $file_name)

    // {
    //     $files = Storage::disk('public_uploads')->getDriver()->getAdapter()->applyPathPrefix($invoice_number . '/' . $file_name);
    //     return response()->file($files);
    // }
}

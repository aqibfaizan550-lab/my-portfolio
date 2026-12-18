<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;
use App\Models\Purchase;
use Auth;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Product;
use App\Models\unit;
use App\Models\customer;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\Payment;
use App\Models\PaymentDetail;

class InvoiceController extends Controller
{
    public function invoiceall(){
        $alldata = Invoice::with(['payment.customer'])->where('status', '1')->orderBy('date', 'desc')->orderBy('id', 'desc')->get();
        return view('admin.invoice.invoiceall', compact('alldata'));
    }

    public function invoicepending(){
        $alldata = Invoice::with(['payment.customer'])->where('status', '0')->orderBy('date', 'desc')->orderBy('id', 'desc')->get();
        return view('admin.invoice.invoicepending', compact('alldata'));        
    }
    public function invoiceadd(){
        $category = Category::all(); 
        $customer = Customer::all();
        
        $invoice_data = Invoice::orderBy('id', 'DESC')->first();
        
        if($invoice_data == null){
            $invoice_no = 1;
        } else {
            $invoice_no = $invoice_data->invoice_no + 1; 
        }

        return view('admin.invoice.invoiceadd', compact('category', 'customer', 'invoice_no'));
    }
    public function invoicestore(Request $request)
    {
        if ($request->category_id == null) {
            $notification = array(
                'message' => 'Sorry, you did not select any category.',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        if ($request->paid_amount > $request->estimated_amount) {
            $notification = array(
                'message' => 'Paid amount cannot be greater than the total amount!',
                'alert-type' => 'error'
            );
            return redirect()->back()->withInput()->with($notification);
        } else {
            $invoice = new Invoice();
            $invoice->invoice_no = $request->invoice_no;
            // Fix: date string sahi format mein convert karein
            $invoice->date = date('Y-m-d', strtotime($request->date)); 
            $invoice->description = $request->description;
            $invoice->status = '0';
            $invoice->created_by = Auth::user()->id;

            DB::transaction(function() use($request, $invoice){
                if ($invoice->save()) {
                    $count_category = count($request->category_id);
                    for ($i = 0; $i < $count_category; $i++) { 
                        $invoice_details = new InvoiceDetail();
                        $invoice_details->date = date('Y-m-d', strtotime($request->date));
                        $invoice_details->invoice_id = $invoice->id;
                        $invoice_details->category_id = $request->category_id[$i]; 
                        $invoice_details->product_id = $request->product_id[$i]; 
                        $invoice_details->selling_qty = $request->selling_qty[$i]; 
                        $invoice_details->unit_price = $request->unit_price[$i]; 
                        $invoice_details->selling_price = $request->selling_price[$i]; 
                        $invoice_details->save(); 
                    }
                }

                // Customer ID handling
                if ($request->customer_id == 'new_customer') {
                    $customer = new Customer();
                    $customer->name = $request->name;
                    $customer->email = $request->email;
                    $customer->mobile_no = $request->mobile_no;
                    $customer->save();

                    $customer_id = $customer->id;
                } else {
                    $customer_id = $request->customer_id;
                }

                $payment = new Payment();
                $payment_detail = new PaymentDetail();

                $payment->invoice_id = $invoice->id;
                $payment->customer_id = $customer_id;
                $payment->paid_status = $request->paid_status;

                $payment->total_amount = $request->estimated_amount; 

                $payment->discount_amount = $request->discount_price ?? 0; 
                $payment->estimated_amount = $request->estimated_amount;

                if ($request->paid_status == 'full_paid') {
                    $payment->paid_amount = $request->estimated_amount;
                    $payment->due_amount = '0';
                    $payment_detail->current_paid_amount = $request->estimated_amount;
                } elseif ($request->paid_status == 'full_due') {
                    $payment->paid_amount = '0';
                    $payment->due_amount = $request->estimated_amount;
                    $payment_detail->current_paid_amount = '0';            
                } elseif ($request->paid_status == 'partial_paid') {
                    $payment->paid_amount = $request->paid_amount;
                    $payment->due_amount = $request->estimated_amount - $request->paid_amount;
                    $payment_detail->current_paid_amount = $request->paid_amount;
                }

                $payment->save();
            });
        }

        $notification = array(
            'message' => 'Invoice inserted successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.invoice')->with($notification);
    }

    public function invoicedelete($id){
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();
        InvoiceDetail::where('invoice_id', $invoice->id)->delete();
        Payment::where('invoice_id', $invoice->id)->delete();
        PaymentDetail::where('invoice_id', $invoice->id)->delete();

        $notification = array(
            'message' => 'invoice deleted succesfully',
            'alert-type' => 'error'
        );

        return redirect()->back()->with($notification);
    }

    public function invoiceapproved($id){
        $invoice = Invoice::with(['invoice_detail.category', 'invoice_detail.product'])->findOrFail($id);

        return view('admin.invoice.invoiceapprove', compact('invoice'));
    }

    public function ApprovalStore(Request $request, $id){
        if ($request->selling_qty) {
            foreach ($request->selling_qty as $key => $val) {
                $invoice_details = InvoiceDetail::findOrFail($key);
                $product = Product::where('id', $invoice_details->product_id)->first();

                if ($product->quantity < $val) {
                    $notification = array(
                        'message' => 'Sorry, requested quantity exceeds available stock!',
                        'alert-type' => 'error'
                    );
                    return redirect()->back()->with($notification);
                }
            }
        }

        $invoice = Invoice::findOrFail($id);
        $invoice->updated_by = Auth::user()->id;
        $invoice->status = '1';

        DB::transaction(function() use($request, $invoice){
            if ($request->selling_qty) {
                foreach ($request->selling_qty as $key => $val) {
                    $invoice_details = InvoiceDetail::where('id', $key)->first();
                    $product = Product::where('id', $invoice_details->product_id)->first();
                    
                    $product->quantity = ((float)$product->quantity) - ((float)$val);
                    $product->save();
                }
            }
            $invoice->save();
        });

        $notification = array(
            'message' => 'Invoice Approved Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('pending.invoice')->with($notification);
    }

    public function invoiceprint(){
        $printdata = Invoice::with(['payment.customer'])->where('status', '1')->orderBy('date', 'desc')->orderBy('id', 'desc')->get();
        return view('admin.invoice.invoiceprint', compact('printdata'));
    }

    public function pageprint($id){
        $invoice = Invoice::with('invoice_detail')->findOrFail($id);
        return view('admin.invoice.printpage', compact('invoice'));
    }
    public function invoicedailyreport(){
        return view('admin.invoice.dailyreport');
    }

 
    public function invoicedatelyreport(Request $request)
    {
        if ($request->start_date && $request->end_date) {
            
            $startDate = date('Y-m-d', strtotime($request->start_date));
            $endDate = date('Y-m-d', strtotime($request->end_date));

            $alldata = Invoice::whereBetween('date', [$startDate, $endDate])
                            ->orderBy('date', 'desc')
                            ->get();
        } else {
            $alldata = collect();
        }

        return view('admin.invoice.date_report_invoice', compact('alldata', 'startDate', 'endDate'));
    }
}

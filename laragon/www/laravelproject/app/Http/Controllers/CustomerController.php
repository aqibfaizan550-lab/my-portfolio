<?php

namespace App\Http\Controllers;
use App\Models\Customer;
use Auth;
use illuminate\Support\Carbon;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\PaymentDetail;
class CustomerController extends Controller
{
    public function customerall(){
        $customer = Customer::latest()->get();

        return view('admin.customer.customerall', compact('customer'));
    }

    public function customeradd(){
        return view('admin.customer.customeradd');
    }

    public function customerstore(Request $request) {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'mobile_no' => 'required',
        'adress' => 'required',
        'customer_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $image = $request->file('customer_image');
    $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
    Image::make($image)->resize(200, 200)->save('upload/customer/' . $name_gen);
    $save_url = 'upload/customer/' . $name_gen;

    Customer::insert([
        'name' => $request->name,
        'email' => $request->email,
        'mobile_no' => $request->mobile_no,
        'adress' => $request->adress,
        'customer_image' => $save_url,
        'created_by' => Auth::user()->id,
        'updated_by' => Auth::user()->id,
        'created_at' => Carbon::now(),
    ]);
    
    $notification = array(
        'message' => 'Customer inserted successfully', 
        'alert-type' => 'success'
    );

    return redirect()->route('customer.all')->with($notification);
}
    public function customeredit($id){
        $customer = Customer::findOrFail($id);
        return view('admin.customer.customeredit', compact('customer'));
    }

    public function customerupdate(Request $request){ 
    
    $customer_id = $request->id; 

    if($request->hasfile('customer_image')){
        $image = $request->file('customer_image');
        $name_gen = hexdec(uniqid()). '.' . $image->getClientOriginalExtension();
        Image::make($image)->resize(200, 200)->save('upload/customer/' . $name_gen);
        $save_url = 'upload/customer/'. $name_gen;

        Customer::findOrFail($customer_id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_no' => $request->mobile_no,
            'adress' => $request->adress,
            'customer_image' => $save_url,
            'updated_by' => Auth::user()->id,
        ]);
        
        $notification = array(
            'message' => 'Customer updated with image successfully', 
            'alert-type' => 'success'
        );

        return redirect()->route('customer.all')->with($notification);
            
    } else {
        Customer::findOrFail($customer_id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_no' => $request->mobile_no,
            'adress' => $request->adress,
            'updated_by' => Auth::user()->id,
        ]);
        
        $notification = array(
            'message' => 'Customer updated successfully', 
            'alert-type' => 'success'
        );

        return redirect()->route('customer.all')->with($notification);
    }

}
    public function customerdelete($id) {
    $customer = Customer::findOrFail($id);
    $img = $customer->customer_image;

    if ($img && file_exists($img)) {
        unlink($img);
    }

    $customer->delete();

    $notification = array(
        'message' => 'Customer deleted successfully',
        'alert-type' => 'warning'
    );

    return redirect()->route('customer.all')->with($notification);
    }

    public function customercredit(){
        $alldata = Payment::with(['customer', 'invoice'])
                        ->whereIn('paid_status', ['full_due', 'partial_paid'])
                        ->get();

        return view('admin.customer.customercredit', compact('alldata'));
    }

    public function customercreditpdf(){
        $alldata = Payment::with(['customer', 'invoice'])
                        ->whereIn('paid_status', ['full_due', 'partial_paid'])
                        ->get();

        return view('admin.customer.customercreditpdf', compact('alldata'));
    }

    public function customercreditedit($invoice_id){
        $payment = Payment::where('invoice_id', $invoice_id)->first();
        return view('admin.customer.customercreditedit', compact('payment'));
    }

    public function customercreditupdate(Request $request, $invoice_id){

        $payment = Payment::where('invoice_id', $invoice_id)->first();

        // Partial Paid Validation
        if ($request->paid_status == 'partial_paid') {
            if (empty($request->paid_amount) || $request->paid_amount > $payment->due_amount) {
                $notification = array(
                    'message' => 'Sorry, entered amount is greater than due amount',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
        }

        $paymentDetail = new PaymentDetail();

        if ($request->paid_status == 'full_paid') {

            // 1. Current due amount ko detail record mein store karein
            $paymentDetail->current_paid_amount = $payment->due_amount;

            // 2. Paid amount mein baqi bacha hua due amount plus karein
            $payment->paid_amount = $payment->paid_amount + $payment->due_amount;

            // 3. Phir Due Amount zero karein
            $payment->due_amount = 0;
            $payment->paid_status = 'full_paid';

        } elseif ($request->paid_status == 'partial_paid') {

            $payment->paid_amount = $payment->paid_amount + $request->paid_amount;
            $payment->due_amount = $payment->due_amount - $request->paid_amount;

            if ($payment->due_amount == 0) {
                $payment->paid_status = 'full_paid';
            } else {
                $payment->paid_status = 'partial_paid';
            }

            $paymentDetail->current_paid_amount = $request->paid_amount;
        }

        // DB Update
        $payment->save();

        // Payment Detail Save
        $paymentDetail->invoice_id = $invoice_id;
        $paymentDetail->date = date('Y-m-d', strtotime($request->date));
        $paymentDetail->updated_by = Auth::user()->id;
        $paymentDetail->save();

        $notification = array(
            'message' => 'Invoice Payment Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('customer.credit')->with($notification);
    }

    public function customercreditview($invoice_id){
        $payment = Payment::with(['customer', 'invoice'])->find($invoice_id);

        if (!$payment) {
            $payment = Payment::with(['customer', 'invoice'])
                            ->where('invoice_id', $invoice_id)
                            ->first();
        }

        return view('admin.customer.customercreditview', compact('payment'));
    }

    public function customerprint(){
        $alldata = Payment::where('paid_status', '!=', 'full_due')->get();
        return view('admin.customer.cusotmerprint', compact('alldata'));
    }


public function customerwise()
{
    // Simply fetch customers
    $customer = Customer::all();
    $customerpaid = Customer::all();

    return view('admin.customer.customerwisereport', compact('customer', 'customerpaid'));
}    public function customerwisereportpdf(Request $request) 
    {
    // Search type ke hisaab se correct ID pick karein
    $customer_id = ($request->search_by == 'supplier') 
    ? $request->customer_credit_id 
    : $request->customer_paid_id;

    // Database se payment record query karein
    $alldata = Payment::where('customer_id', $customer_id)->get();

    return view('admin.customer.customerwisereportpdf', compact('alldata'));
    }
}
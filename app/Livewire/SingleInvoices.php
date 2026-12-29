<?php

namespace App\Livewire;

use App\Events\CreateInvoice;
use App\Models\Appointment;
// use App\Events\MyEvent;
use App\Models\Doctor;
use App\Models\FundAccount;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Livewire\Component;

class SingleInvoices extends Component
{
    public $InvoiceSaved;
    public $InvoiceUpdated;
    public $show_table = true;
    public $tax_rate = 17;
    public $updateMode = false;
    public $price;
    public $discount_value = 0;
    public $patient_id;
    public $doctor_id;
    public $section_id;
    public $type;
    public $Service_id;
    public $single_invoice_id;
    public $catchError;

    private function createInvoiceNotifications(): array
    {
        $patient = Patient::findOrFail($this->patient_id);
        $message = 'كشف جديد : '.$patient->name;
        $recipientIds = array_unique(array_filter([$this->doctor_id, auth()->id()]));

        foreach ($recipientIds as $recipientId) {
            $notification = new Notification();
            $notification->user_id = $recipientId;
            $notification->message = $message;
            $notification->save();
        }

        return [
            'message' => 'كشف جديد : ',
            'patient' => $patient->name,
            'created_at' => now()->toDateTimeString(),
        ];
    }

    public function render()
    {
        return view('livewire.single_invoices.single-invoices', [
            'single_invoices' => Invoice::where('invoice_type', 1)->get(),
            'Patients' => Patient::all(),
            'Doctors' => Doctor::all(),
            'Services' => Service::all(),
            'subtotal' => $Total_after_discount = (is_numeric($this->price) ? $this->price : 0) - (is_numeric($this->discount_value) ? $this->discount_value : 0),
            'tax_value' => $Total_after_discount * ((is_numeric($this->tax_rate) ? $this->tax_rate : 0) / 100),
        ]);
    }

    public function show_form_add()
    {
        $this->show_table = false;
    }

    public function print($id)
    {
        $single_invoice = Invoice::findorfail($id);

        return Redirect::route('Print_single_invoices', [
            'invoice_date' => $single_invoice->invoice_date,
            'doctor_id' => $single_invoice->Doctor->name,
            'section_id' => $single_invoice->Section->name,
            'Service_id' => $single_invoice->Service->name,
            'type' => $single_invoice->type,
            'price' => $single_invoice->price,
            'discount_value' => $single_invoice->discount_value,
            'tax_rate' => $single_invoice->tax_rate,
            'total_with_tax' => $single_invoice->total_with_tax,
        ]);
    }

    public function get_section()
    {
        $doctor_id = Doctor::with('section')->where('id', $this->doctor_id)->first();
        $this->section_id = $doctor_id->section->name;
    }

    public function get_price()
    {
        $this->price = Service::where('id', $this->Service_id)->first()->price;
    }

    public function edit($id)
    {
        $this->show_table = false;
        $this->updateMode = true;
        $single_invoice = Invoice::findorfail($id);
        $this->single_invoice_id = $single_invoice->id;
        $this->patient_id = $single_invoice->patient_id;
        $this->doctor_id = $single_invoice->doctor_id;
        $this->section_id = DB::table('section_translations')->where('id', $single_invoice->section_id)->first()->name;
        $this->Service_id = $single_invoice->Service_id;
        $this->price = $single_invoice->price;
        $this->discount_value = $single_invoice->discount_value;
        $this->type = $single_invoice->type;
    }

    public function store()
    {
        $this->InvoiceSaved = false;
        $this->InvoiceUpdated = false;
        $this->catchError = null;
        $notificationData = null;

        // في حالة كانت الفاتورة نقدي
        if ($this->type == 1) {
            DB::beginTransaction();
            try {
                // في حالة التعديل علي الفاتورة
                if ($this->updateMode) {
                    $single_invoices = Invoice::findorfail($this->single_invoice_id);
                    $single_invoices->invoice_type = 1;
                    $single_invoices->invoice_date = date('Y-m-d');
                    $single_invoices->patient_id = $this->patient_id;
                    $single_invoices->doctor_id = $this->doctor_id;
                    $single_invoices->section_id = DB::table('section_translations')->where('name', $this->section_id)->first()->section_id;
                    $single_invoices->Service_id = $this->Service_id;
                    $single_invoices->price = $this->price;
                    $single_invoices->discount_value = $this->discount_value;
                    $single_invoices->tax_rate = $this->tax_rate;
                    // قيمة الضريبة = السعر - الخصم * نسبة الضريبة /100
                    $single_invoices->tax_value = ($this->price - $this->discount_value) * ((is_numeric($this->tax_rate) ? $this->tax_rate : 0) / 100);
                    // الاجمالي شامل الضريبة  = السعر - الخصم + قيمة الضريبة
                    $single_invoices->total_with_tax = $single_invoices->price - $single_invoices->discount_value + $single_invoices->tax_value;
                    $single_invoices->type = $this->type;
                    $single_invoices->save();
                    // هيروح علي جدول الصندوق يعد في جدول الفواتير
                    $fund_accounts = FundAccount::where('invoice_id', $this->single_invoice_id)->first();
                    $fund_accounts->date = date('Y-m-d');
                    $fund_accounts->invoice_id = $single_invoices->id;
                    $fund_accounts->Debit = $single_invoices->total_with_tax;
                    $fund_accounts->credit = 0.00;
                    $fund_accounts->save();
                }

                // في حالة الاضافة في الفاتورة
                else {
                    // حفظ في جدول الفواتير
                    $single_invoices = new Invoice();
                    $single_invoices->invoice_type = 1;
                    $single_invoices->invoice_date = date('Y-m-d');
                    $single_invoices->patient_id = $this->patient_id;
                    $single_invoices->doctor_id = $this->doctor_id;
                    $single_invoices->section_id = DB::table('section_translations')->where('name', $this->section_id)->first()->section_id;
                    $single_invoices->Service_id = $this->Service_id;
                    $single_invoices->price = $this->price;
                    $single_invoices->discount_value = $this->discount_value;
                    $single_invoices->tax_rate = $this->tax_rate;
                    // قيمة الضريبة = السعر - الخصم * نسبة الضريبة /100
                    $single_invoices->tax_value = ($this->price - $this->discount_value) * ((is_numeric($this->tax_rate) ? $this->tax_rate : 0) / 100);
                    // الاجمالي شامل الضريبة  = السعر - الخصم + قيمة الضريبة
                    $single_invoices->total_with_tax = $single_invoices->price - $single_invoices->discount_value + $single_invoices->tax_value;
                    $single_invoices->type = $this->type;
                    $single_invoices->invoice_status = 1;
                    $single_invoices->save();
                    // حفظ في جدول الصندوق
                    $fund_accounts = new FundAccount();
                    $fund_accounts->date = date('Y-m-d');
                    $fund_accounts->invoice_id = $single_invoices->id;
                    $fund_accounts->Debit = $single_invoices->total_with_tax;
                    $fund_accounts->credit = 0.00;
                    $fund_accounts->save();
                    $notificationData = $this->createInvoiceNotifications();

                    // if ($appointment_info) {
                    //     $appointment = Appointment::find($appointment_info->id);
                    //     $appointment->update([
                    //         'type' => 'منتهي',
                    //     ]);
                    // }
                    // Check appointment
                    $patient = Patient::findOrFail($this->patient_id);

                    $appointment_info = Appointment::where('doctor_id', $this->doctor_id)
                        ->where('email', $patient->email)
                        ->where('type', 'مؤكد')
                        ->whereDate('appointment_patient', today())
                        ->first();

                    if ($appointment_info) {
                        $appointment_info->update([
                            'type' => 'منتهي',
                        ]);
                    }
                    $data = [
                        'patient' => $this->patient_id,
                        'invoice_id' => $single_invoices->id,
                        'doctor_id' => $this->doctor_id,
                    ];

                    event(new CreateInvoice($data));
                }
                DB::commit();
                $this->show_table = true;
                if ($this->updateMode) {
                    $this->InvoiceUpdated = true;
                } else {
                    $this->InvoiceSaved = true;
                }
                if ($notificationData !== null) {
                    $this->dispatch(
                        'invoice-notification-created',
                        message: $notificationData['message'],
                        patient: $notificationData['patient'],
                        created_at: $notificationData['created_at'],
                        count: Notification::where('user_id', auth()->id())
                            ->where('reader_status', 0)
                            ->count(),
                    );
                }
            } catch (\Exception $e) {
                DB::rollback();
                $this->catchError = $e->getMessage();
            }
        }

        // ------------------------------------------------------------------------

        // ......
        else {
            DB::beginTransaction();
            try {
                // في حالة التعديل
                if ($this->updateMode) {
                    $single_invoices = Invoice::findorfail($this->single_invoice_id);
                    $single_invoices->invoice_type = 1;
                    $single_invoices->invoice_date = date('Y-m-d');
                    $single_invoices->patient_id = $this->patient_id;
                    $single_invoices->doctor_id = $this->doctor_id;
                    $single_invoices->section_id = DB::table('section_translations')->where('name', $this->section_id)->first()->section_id;
                    $single_invoices->Service_id = $this->Service_id;
                    $single_invoices->price = $this->price;
                    $single_invoices->discount_value = $this->discount_value;
                    $single_invoices->tax_rate = $this->tax_rate;
                    // قيمة الضريبة = السعر - الخصم * نسبة الضريبة /100
                    $single_invoices->tax_value = ($this->price - $this->discount_value) * ((is_numeric($this->tax_rate) ? $this->tax_rate : 0) / 100);
                    // الاجمالي شامل الضريبة  = السعر - الخصم + قيمة الضريبة
                    $single_invoices->total_with_tax = $single_invoices->price - $single_invoices->discount_value + $single_invoices->tax_value;
                    $single_invoices->type = $this->type;
                    $single_invoices->save();

                    $patient_accounts = PatientAccount::where('invoice_id', $this->single_invoice_id)->first();
                    $patient_accounts->date = date('Y-m-d');
                    $patient_accounts->invoice_id = $single_invoices->id;
                    $patient_accounts->patient_id = $single_invoices->patient_id;
                    $patient_accounts->Debit = $single_invoices->total_with_tax;
                    $patient_accounts->credit = 0.00;
                    $patient_accounts->save();
                    // chek appointment
                    $patient = Patient::find($this->patient_id);
                    $appointment_info = Appointment::where('doctor_id', $this->doctor_id)->where('patient_id', $this->patient_id)->where('appointment_date', 'مؤكد', date('Y-m-d'))->first();
                    if ($appointment_info) {
                        $appointment = Appointment::find($appointment_info->id);
                        $appointment->update([
                            'type' => 'منتهي',
                        ]);
                    }
                    $data = [
                        'patient' => $this->patient_id,
                        'invoice_id' => $single_invoices->id,
                        'doctor_id' => $this->doctor_id,
                    ];

                    event(new CreateInvoice($data));
                }

                // في حالة حفظ فاتورة جديدة
                else {
                    // حفظ في جدول الفواتير
                    $single_invoices = new Invoice();
                    $single_invoices->invoice_type = 1;
                    $single_invoices->invoice_date = date('Y-m-d');
                    $single_invoices->patient_id = $this->patient_id;
                    $single_invoices->doctor_id = $this->doctor_id;
                    $single_invoices->section_id = DB::table('section_translations')->where('name', $this->section_id)->first()->section_id;
                    $single_invoices->Service_id = $this->Service_id;
                    $single_invoices->price = $this->price;
                    $single_invoices->discount_value = $this->discount_value;
                    $single_invoices->tax_rate = $this->tax_rate;
                    // قيمة الضريبة = السعر - الخصم * نسبة الضريبة /100
                    $single_invoices->tax_value = ($this->price - $this->discount_value) * ((is_numeric($this->tax_rate) ? $this->tax_rate : 0) / 100);
                    // الاجمالي شامل الضريبة  = السعر - الخصم + قيمة الضريبة
                    $single_invoices->total_with_tax = $single_invoices->price - $single_invoices->discount_value + $single_invoices->tax_value;
                    $single_invoices->type = $this->type;
                    $single_invoices->invoice_status = 1;
                    $single_invoices->save();
                    // حفظ في جدول حساب المريض
                    $patient_accounts = new PatientAccount();
                    $patient_accounts->date = date('Y-m-d');
                    $patient_accounts->invoice_id = $single_invoices->id;
                    $patient_accounts->patient_id = $single_invoices->patient_id;
                    $patient_accounts->Debit = $single_invoices->total_with_tax;
                    $patient_accounts->credit = 0.00;
                    $patient_accounts->save();
                    $notificationData = $this->createInvoiceNotifications();

                    // event(new CreateInvoice($data));
                    $data = [
                        'patient' => $this->patient_id,
                        'invoice_id' => $single_invoices->id,
                        'doctor_id' => $this->doctor_id,
                    ];

                    event(new CreateInvoice($data));
                }

                DB::commit();
                $this->show_table = true;
                if ($this->updateMode) {
                    $this->InvoiceUpdated = true;
                } else {
                    $this->InvoiceSaved = true;
                }
                if ($notificationData !== null) {
                    $this->dispatch(
                        'invoice-notification-created',
                        message: $notificationData['message'],
                        patient: $notificationData['patient'],
                        created_at: $notificationData['created_at'],
                        count: Notification::where('user_id', auth()->id())
                            ->where('reader_status', 0)
                            ->count(),
                    );
                }
            } catch (\Exception $e) {
                DB::rollback();

                return redirect()->back()->withErrors(['error' => $e->getMessage()]);
            }
        }
    }

    // private function createInvoiceNotifications(): array
    // {
    //     $patient = Patient::findOrFail($this->patient_id);
    //     $message = 'كشف جديد : '.$patient->name;
    //     $recipientIds = array_unique(array_filter([$this->doctor_id, auth()->id()]));

    //     foreach ($recipientIds as $recipientId) {
    //         $notification = new Notification();
    //         $notification->user_id = $recipientId;
    //         $notification->message = $message;
    //         $notification->save();
    //     }

    //     return [
    //         'message' => 'كشف جديد : ',
    //         'patient' => $patient->name,
    //         'created_at' => now()->toDateTimeString(),
    //     ];
    // }

    public function delete($id)
    {
        $this->single_invoice_id = $id;
    }

    public function destroy()
    {
        Invoice::destroy($this->single_invoice_id);

        return redirect()->to('/single_invoices');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Loan;
use App\Models\Guarantor;
use App\Models\LoanPayment;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use PDF;

class ClientController extends Controller
{
    /**
     * Display a listing of the clients (with DataTables support).
     */

    public function index(Request $request)
{
    if ($request->ajax()) {
        $clients = Client::latest()->with('guarantors', 'referrer')->get();

        return DataTables::of($clients)
            ->setRowId(fn($client) => $client->id)

            // Client Image column
            ->addColumn('client_image', function($client) {
    return $client->client_image
        ? asset('storage/' . rawurlencode($client->client_image))
        : null;
})


            // Referred by
            ->addColumn('client_referred_by_name', fn($client) => $client->referrer->client_name ?? 'N/A')

            // Guarantor names
            ->addColumn('guarantor_name', fn($client) => $client->guarantors->pluck('guarantor_full_name')->implode(', ') ?: 'N/A')

            // Action buttons
            ->addColumn('action', fn($client) => view('client.includes.actions', ['model' => $client]))

            ->addIndexColumn()
            ->make(true);
    }

    $guarantors = Guarantor::all();
    return view('client.index', compact('guarantors'));
}

    /**
     * Show the form for creating a new client.
     */
    public function create()
    {
        $guarantors = Guarantor::all();
        return view('client.create', compact('guarantors'));
    }

    /**
     * Store a newly created client in storage.
     */
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), $this->storeRules());

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();
        $validated['client_referral_code'] = $this->generateReferralCode();

        // Handle all file uploads including client image
        $validated = array_merge($validated, $this->handleFileUploads($request));

        // Create client
        $client = Client::create($validated);

        // Attach guarantors if provided
        if ($request->has('client_guarantors')) {
            $client->guarantors()->sync($request->client_guarantors);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Client added successfully!',
            'redirect' => route('client.index')
        ]);
    }

    /**
     * Show the form for editing the specified client.
     */
    public function edit($id)
    {
        $client = Client::with('guarantors')->findOrFail($id);
        $guarantors = Guarantor::all();
        return view('client.edit', compact('client', 'guarantors'));
    }

    /**
     * Update the specified client in storage.
     */
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $validated = $request->validate($this->updateRules());

        // Map all non-file fields dynamically
        collect([
            'client_application_type','client_title','client_full_name','client_name','client_civil_status',
            'client_date_of_birth','client_nationality','client_nic_no','client_passport_no',
            'client_residence_visa_expiry','client_permanent_address','client_residential_address',
            'client_contact','client_email','client_bank','client_branch','client_account_number',
            'client_employment_type','client_profession','client_employer_name','client_employer_address',
            'client_present_position','client_employment_status','client_basic_salary','client_fixed_allowances',
            'client_professional_income','client_variable_income','client_income_source',
            'client_existing_loan_repayments','client_credit_cards','client_salary_credited_to_bank'
        ])->each(function ($field) use ($validated, $client) {
            $editField = 'edit_' . $field;
            $client->$field = $validated[$editField] ?? $client->$field;
        });

        // Handle file uploads (including client image)
        $fileFields = [
            'edit_client_id_proof_file'    => 'client_id_proof_file',
            'edit_client_nic_front_image'  => 'client_nic_front_image',
            'edit_client_nic_back_image'   => 'client_nic_back_image',
            'edit_client_loan_application' => 'client_loan_application',
            'edit_client_image'            => 'client_image', // New
        ];

        foreach ($fileFields as $formField => $dbColumn) {
            if ($request->hasFile($formField)) {
                // Delete old file
                if ($client->$dbColumn && \Storage::disk('public')->exists($client->$dbColumn)) {
                    \Storage::disk('public')->delete($client->$dbColumn);
                }
                $client->$dbColumn = $request->file($formField)->store('clients', 'public');
            }
        }

        $client->save();

        // Sync guarantors
        if ($request->filled('edit_client_guarantors')) {
            $client->guarantors()->sync($request->edit_client_guarantors);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Client updated successfully!',
            'redirect' => route('client.index')
        ]);
    }

    /**
     * Validation rules for storing a client.
     */
    private function storeRules(): array
    {
        return [
            // Basic Info
            'client_name' => 'required|string',
            'client_contact' => 'required|string',
            'client_address' => 'nullable|string',
            'client_nic_no' => 'nullable|string',
            'client_id_proof_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'client_nic_front_image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'client_nic_back_image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'client_loan_application' => 'nullable|file|mimes:pdf|max:2048',
            'client_image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048', // New
            'client_guarantors' => 'nullable|array',

            // KYC & Personal Info
            'client_application_type' => 'nullable|string',
            'client_relationship_with_bank' => 'nullable|string',
            'client_bank' => 'nullable|string',
            'client_branch' => 'nullable|string',
            'client_account_number' => 'nullable|string',
            'client_title' => 'nullable|string',
            'client_full_name' => 'nullable|string',
            'client_civil_status' => 'nullable|string',
            'client_date_of_birth' => 'nullable|date',
            'client_nationality' => 'nullable|string',
            'client_permanent_address' => 'nullable|string',
            'client_residential_address' => 'nullable|string',

            // Overseas Contact
            'client_overseas_contact_name' => 'nullable|string',
            'client_overseas_contact_relationship' => 'nullable|string',
            'client_overseas_contact_mobile' => 'nullable|string',
            'client_overseas_contact_residence' => 'nullable|string',
            'client_overseas_contact_office' => 'nullable|string',

            // Identification
            'client_email' => 'nullable|email',
            'client_passport_no' => 'nullable|string',
            'client_residence_visa_available' => 'nullable|string',
            'client_residence_visa_expiry' => 'nullable|date',

            // Employment
            'client_employment_type' => 'nullable|string',
            'client_profession' => 'nullable|string',
            'client_employer_name' => 'nullable|string',
            'client_employer_address' => 'nullable|string',
            'client_present_position' => 'nullable|string',
            'client_employment_status' => 'nullable|string',
            'client_prev_employment_years' => 'nullable|integer',
            'client_prev_employment_months' => 'nullable|integer',

            // Financial
            'client_basic_salary' => 'nullable|numeric',
            'client_fixed_allowances' => 'nullable|numeric',
            'client_professional_income' => 'nullable|numeric',
            'client_variable_income' => 'nullable|numeric',
            'client_income_source' => 'nullable|string',
            'client_existing_loan_repayments' => 'nullable|numeric',
            'client_credit_cards' => 'nullable|string',
            'client_salary_credited_to_bank' => 'nullable|string',
            'client_guarantors_available' => 'nullable|string',
        ];
    }

    /**
     * Validation rules for updating a client (prefix edit_ to fields).
     */
    private function updateRules(): array
    {
        return collect($this->storeRules())->mapWithKeys(fn($rule, $key) => ["edit_{$key}" => $rule])->toArray();
    }

    /**
     * Handle file uploads for store & update.
     */
    private function handleFileUploads(Request $request, bool $isUpdate = false): array
    {
        $fileFields = [
            'client_id_proof_file'    => 'client_id_proofs',
            'client_nic_front_image'  => 'nic',
            'client_nic_back_image'   => 'nic',
            'client_loan_application' => 'loan_applications',
            'client_image'            => 'client_images', // New folder
        ];

        $uploaded = [];

        foreach ($fileFields as $field => $folder) {
            $inputName = $isUpdate ? "edit_{$field}" : $field;
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs("public/{$folder}", $filename);
                $uploaded[$field] = "{$folder}/{$filename}";
            }
        }

        return $uploaded;
    }

    /**
     * Generate a unique referral code for client.
     */
    private function generateReferralCode(): string
    {
        do {
            $code = 'RX-' . strtoupper(Str::random(8));
        } while (Client::where('client_referral_code', $code)->exists());

        return $code;
    }

    /**
     * Generate Client ID PDF.
     */
    public function printId($id)
    {
        $client = Client::findOrFail($id);
        $pdf = PDF::loadView('client.print-id', ['client' => $client]);
        return $pdf->stream("Client_ID_{$client->client_name}.pdf");
    }

    /**
     * Generate Client Summary PDF.
     */
    public function clientSummary($id)
    {
        $client = Client::with('guarantors')->findOrFail($id);
        $pdf = PDF::loadView('client.summary', ['client' => $client, 'guarantors' => $client->guarantors])
                  ->setPaper('a4', 'portrait');
        return $pdf->stream("Client_Summary_{$client->client_name}.pdf");
    }

    
public function getAccountInfo($id)
{
    $client = \App\Models\Client::find($id);

    if(!$client){
        return response()->json(['message' => 'Client not found'], 404);
    }

    // Assuming your client has bank_name, branch, account_number fields
    return response()->json([
        'client_bank'      => $client->client_bank,
        'client_branch'    => $client->client_branch,
        'client_account_number' => $client->client_account_number,
    ]);
}



public function viewClient($id)
{
    $client = Client::with(['loans.repayments'])->findOrFail($id);

    // Totals for summary
    $totalLoanAmount = $client->loans->sum('loan_amount');
    $totalPaid = $client->loans->sum('total_paid');
    $outstanding = $totalLoanAmount - $totalPaid;

    // Add computed status for each loan
    $client->loans->map(function ($loan) {
        $totalPaid = $loan->repayments->sum('amount_paid');
        $totalPenalties = $loan->repayments->sum('penalty_amount');

        // Loan is complete only if outstanding is 0 or less and all installments covered
        $isCompleted = $loan->outstanding <= 0 
            && $loan->repayments->count() >= $loan->number_of_installments;

        $isOngoing = !$isCompleted && $totalPaid > 0;

        if ($isCompleted) {
            $loan->status_label = 'Completed';
            $loan->status_class = 'success';
        } elseif ($isOngoing) {
            $loan->status_label = 'Ongoing';
            $loan->status_class = 'info';
        } else {
            // Fall back to DB status
            $loan->status_label = ucfirst($loan->loan_status);
            $loan->status_class = $loan->loan_status === 'active' ? 'primary' : 'warning';
        }

        return $loan;
    });

    return view('client.view', compact('client', 'totalLoanAmount', 'totalPaid', 'outstanding'));
}


public function downloadReceipt($loanId)
{
 $loan = Loan::with('client', 'repayments')->findOrFail($loanId);

    $isCompleted = $loan->loan_status === 'completed';
    $completedDate = $loan->repayments->last()->payment_date ?? null;
    $totalPaid = $loan->repayments->sum('amount');
    $outstanding = $loan->loan_amount + ($loan->loan_amount * $loan->interest_rate / 100) - $totalPaid;

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('client.loan_receipt', compact(
        'loan', 'isCompleted', 'completedDate', 'totalPaid', 'outstanding'
    ));

    // Open in browser instead of download
    return $pdf->stream("Loan_Receipt_{$loan->loan_number}.pdf");
   
}



public function downloadConfirmation($loanId)
{
    $loan = Loan::with('client', 'repayments')->findOrFail($loanId);

    $totalPaid = $loan->repayments->sum('amount');
    $outstanding = $loan->loan_amount + ($loan->loan_amount * $loan->interest_rate / 100) - $totalPaid;

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('loan.loan_confirmation', compact(
        'loan', 'totalPaid', 'outstanding'
    ));

    // Open in browser
    return $pdf->stream("Loan_Confirmation_{$loan->loan_number}.pdf");
}




}







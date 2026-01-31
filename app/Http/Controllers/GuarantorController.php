<?php

namespace App\Http\Controllers;

use App\Models\Guarantor;
use App\Models\Client;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use PDF;

class GuarantorController extends Controller
{
    /**
     * Display a listing of guarantors (with DataTables support).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Guarantor::latest()->get();

            return DataTables::of($data)
                ->setRowId(fn($guarantor) => $guarantor->id)
                ->addColumn('action', fn($guarantor) => view('guarantors.includes.actions', ['model' => $guarantor]))
                ->addColumn('client_name', fn($guarantor) => $guarantor->client->client_name ?? 'N/A')
                ->addIndexColumn()
                ->make(true);
        }

        return view('guarantors.index');
    }




public function create()
{
     $guarantors = Guarantor::all();
        return view('guarantors.create', compact('guarantors'));
   
}

    /**
     * Store a new guarantor.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->storeRules());

        // Handle file uploads
        $validated = array_merge($validated, $this->handleFileUploads($request));

        $guarantor = Guarantor::create($validated);

       return response()->json([
        'status' => 'success',
        'message' => 'Guarantor created successfully!',
        'redirect' => route('guarantor.index')
    ]);
    }

   public function update(Request $request, $id)
{
    try {
        $guarantor = Guarantor::findOrFail($id);

        // ✅ Validation for all fields
        $validated = $request->validate([
            // Personal Info
            'guarantor_relationship_to_client' => 'nullable|string|max:255',
            'guarantor_title'                  => 'nullable|string|max:50',
            'guarantor_full_name'              => 'required|string|max:255',
            'guarantor_date_of_birth'          => 'nullable|date',
            'guarantor_gender'                 => 'nullable|string|in:Male,Female,Other',
            'guarantor_civil_status'           => 'nullable|string|in:Single,Married,Divorced,Widowed',
            'guarantor_nationality'            => 'nullable|string|max:100',
            'guarantor_nic_number'             => 'required|string|max:20|unique:guarantors,guarantor_nic_number,' . $guarantor->id,
            'guarantor_passport_number'        => 'nullable|string|max:20',

            // Address & Contact
            'guarantor_address'                => 'nullable|string|max:500',
            'guarantor_residential_address'    => 'nullable|string|max:500',
            'guarantor_contact_number'         => 'nullable|string|max:20',
            'guarantor_email'                  => 'nullable|email|max:255',

            // Employment & Income
            'guarantor_employment_type'        => 'nullable|string|max:100',
            'guarantor_profession'             => 'nullable|string|max:100',
            'guarantor_employer_name'          => 'nullable|string|max:255',
            'guarantor_employer_address'       => 'nullable|string|max:500',
            'guarantor_position'               => 'nullable|string|max:100',
            'guarantor_employment_status'      => 'nullable|string|max:50',
            'guarantor_basic_salary'           => 'nullable|numeric|min:0',
            'guarantor_allowances'             => 'nullable|numeric|min:0',
            'guarantor_other_income_sources'   => 'nullable|numeric|min:0',

            // Banking
            'guarantor_bank_name'              => 'nullable|string|max:100',
            'guarantor_branch'                 => 'nullable|string|max:100',
            'guarantor_account_number'         => 'nullable|string|max:50',
            'guarantor_existing_loans'         => 'nullable|boolean',
            'guarantor_existing_loan_amount'   => 'nullable|numeric|min:0',
            'guarantor_credit_cards'           => 'nullable|boolean',
            'guarantor_monthly_obligations'    => 'nullable|numeric|min:0',

            // File uploads
            'guarantor_nic_front_image'        => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'guarantor_nic_back_image'         => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'guarantor_id_proof_file'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'guarantor_salary_slip_file'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'guarantor_bank_statement_file'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'guarantor_photo'                  => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ Update non-file fields
        $fields = [
            'guarantor_relationship_to_client','guarantor_title','guarantor_full_name','guarantor_date_of_birth',
            'guarantor_gender','guarantor_civil_status','guarantor_nationality','guarantor_nic_number',
            'guarantor_passport_number','guarantor_address','guarantor_residential_address','guarantor_contact_number',
            'guarantor_email','guarantor_employment_type','guarantor_profession','guarantor_employer_name',
            'guarantor_employer_address','guarantor_position','guarantor_employment_status','guarantor_basic_salary',
            'guarantor_allowances','guarantor_other_income_sources','guarantor_bank_name','guarantor_branch',
            'guarantor_account_number','guarantor_existing_loans','guarantor_existing_loan_amount',
            'guarantor_credit_cards','guarantor_monthly_obligations'
        ];

        foreach ($fields as $field) {
            if (isset($validated[$field])) {
                $guarantor->$field = $validated[$field];
            }
        }

        // ✅ Handle file uploads
        $fileFields = [
            'guarantor_nic_front_image','guarantor_nic_back_image','guarantor_id_proof_file',
            'guarantor_salary_slip_file','guarantor_bank_statement_file','guarantor_photo'
        ];

        foreach ($fileFields as $fileField) {
            if ($request->hasFile($fileField)) {
                if ($guarantor->$fileField && \Storage::disk('public')->exists($guarantor->$fileField)) {
                    \Storage::disk('public')->delete($guarantor->$fileField);
                }
                $guarantor->$fileField = $request->file($fileField)->store('guarantors', 'public');
            }
        }

        $guarantor->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Guarantor updated successfully!',
            'redirect' => route('guarantor.index')
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        // Return validation errors
        return response()->json([
            'status' => 'error',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        // Log the error
        \Log::error("Guarantor update failed: " . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'stack' => $e->getTraceAsString()
        ]);

        // Return error message
        return response()->json([
            'status' => 'error',
            'message' => "Something went wrong: " . $e->getMessage()
        ], 500);
    }
}


public function edit($id)
{
    $guarantor = Guarantor::findOrFail($id);  // Laravel now works with UUID
    $clients = Client::all();                 // if you need a list of clients

    return view('guarantors.edit', compact('guarantor', 'clients'));
}

    /**
     * Delete a guarantor.
     */
    public function delete($id)
    {
        $guarantor = Guarantor::findOrFail($id);
        $guarantor->delete();

        return response()->json(['success' => 'Guarantor deleted successfully!']);
    }

    /**
     * Validation rules for store.
     */
    private function storeRules(): array
    {
        return [
            'guarantor_application_type' => 'nullable|string',
            'guarantor_title' => 'nullable|string',
            'guarantor_full_name' => 'required|string',
            // 'guarantor_name' => 'required|string',
            'guarantor_civil_status' => 'nullable|string',
            'guarantor_date_of_birth' => 'nullable|date',
            'guarantor_nationality' => 'nullable|string',
            'guarantor_nic_number' => 'nullable|string',
            'guarantor_passport_number' => 'nullable|string',
            'guarantor_residence_visa_expiry' => 'nullable|date',

            'guarantor_bank' => 'nullable|string',
            'guarantor_branch' => 'nullable|string',
            'guarantor_account_number' => 'nullable|string',

            'guarantor_address' => 'nullable|string',
            'guarantor_residential_address' => 'nullable|string',
            'guarantor_contact_number' => 'nullable|string',
            'guarantor_email' => 'nullable|email',

            'guarantor_employment_type' => 'nullable|string',
            'guarantor_profession' => 'nullable|string',
            'guarantor_employer_name' => 'nullable|string',
            'guarantor_employer_address' => 'nullable|string',
            'guarantor_present_position' => 'nullable|string',
            'guarantor_employment_status' => 'nullable|string',

            'guarantor_basic_salary' => 'nullable|numeric',
            'guarantor_fixed_allowances' => 'nullable|numeric',
            'guarantor_professional_income' => 'nullable|numeric',
            'guarantor_variable_income' => 'nullable|numeric',
            'guarantor_income_source' => 'nullable|string',
            'guarantor_existing_loan_repayments' => 'nullable|numeric',
            'guarantor_credit_cards' => 'nullable|string',
            'guarantor_salary_credited_to_bank' => 'nullable|string',
            'guarantor_guarantors_available' => 'nullable|string',
            'guarantor_guarantor' => 'nullable|string',

            // Files
            'guarantor_id_proof_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'guarantor_nic_front_image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'guarantor_nic_back_image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'guarantor_loan_application' => 'nullable|file|mimes:pdf|max:2048',

        'guarantor_gender' => 'nullable|string|in:Male,Female,Other',
        'guarantor_position' => 'nullable|string|max:255',
        'guarantor_allowances' => 'nullable|numeric',
        'guarantor_other_income_sources' => 'nullable|numeric',
        'guarantor_salary_slip_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    private function updateRules(): array
    {
        $rules = $this->storeRules();
        return collect($rules)->mapWithKeys(fn($rule, $key) => ["edit_{$key}" => $rule])->toArray();
    }

    /**
     * Map edit_* fields back to DB columns.
     */
    private function mapEditFields(array $validated): array
    {
        $mapped = [];
        foreach ($validated as $key => $value) {
            $mapped[str_replace('edit_', '', $key)] = $value;
        }
        return $mapped;
    }

    /**
     * Handle file uploads for guarantor.
     */
    private function handleFileUploads(Request $request, bool $isUpdate = false): array
    {
        $fileFields = [
            'guarantor_id_proof_file' => 'guarantor_id_proofs',
            'guarantor_nic_front_image' => 'nic',
            'guarantor_nic_back_image' => 'nic',
            'guarantor_loan_application' => 'loan_applications',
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
     * Optional: Generate PDF for Guarantor details.
     */
    public function printId($id)
    {
        $guarantor = Guarantor::findOrFail($id);

        $pdf = PDF::loadView('guarantor.print-id', ['guarantor' => $guarantor]);

        return $pdf->stream("Guarantor_ID_{$guarantor->guarantor_full_name}.pdf");
    }

public function guarantorSummary($id)
{
    $guarantor = Guarantor::with('clients')->findOrFail($id);

    $pdf = \PDF::loadView('guarantors.summary', [
        'guarantor' => $guarantor,
        'clients'   => $guarantor->clients
    ])->setPaper('a4', 'portrait');

    return $pdf->stream("Guarantor_Summary_{$guarantor->guarantor_full_name}.pdf");
}

public function view($id)
{
    $guarantor = Guarantor::with('clients')->findOrFail($id);
    $clients = $guarantor->clients; // assuming relation 'clients' exists

    return view('guarantors.view', compact('guarantor', 'clients'));
}


}

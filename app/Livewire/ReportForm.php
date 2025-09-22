<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\AbuseType;
use App\Models\Subtype;
use App\Models\Report;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\CaseNumberNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReportForm extends Component
{
    use WithFileUploads;

    public $abuseTypeID;
    public $isAnonymous;
    public $subtypeID;
    public $description;
    public $reporterEmail;
    public $phoneNumber;
    public $image;
    public $subtypes;
    public $selectedAbuseTypeName;

    public $fullName;
    public $age;
    public $location;
    public $schoolName;

    public function mount($abuseTypeID, $isAnonymous)
    {
        $this->abuseTypeID = $abuseTypeID;
        $this->isAnonymous = ($isAnonymous === 'anonymous');
        $abuseType = AbuseType::find($this->abuseTypeID);
        $this->selectedAbuseTypeName = $abuseType->type_name ?? 'Unknown';

        $this->subtypes = Subtype::where('abuse_type_id', $this->abuseTypeID)
                                 ->select('sub_type_name', DB::raw('MIN(id) as id'))
                                 ->groupBy('sub_type_name')
                                 ->get();
    }

    public function updatedAbuseTypeID()
    {
        $this->subtypes = Subtype::where('abuse_type_id', $this->abuseTypeID)
                                 ->select('sub_type_name', DB::raw('MIN(id) as id'))
                                 ->groupBy('sub_type_name')
                                 ->get();
    }

    protected function rules()
    {
        return [
            'abuseTypeID' => 'required|numeric',
            'subtypeID' => 'required|numeric',
            'description' => 'required|string|max:255',
            'reporterEmail' => 'required|email',
            'phoneNumber' => 'required|string',
            'image' => 'nullable|image|max:1024',
            'fullName' => $this->isAnonymous ? 'nullable|string|max:255' : 'required|string|max:255',
            'age' => 'required|numeric|min:1|max:120',
            'location' => 'required|string|max:255',
            'schoolName' => 'required|string|max:255',
        ];
    }

    public function submitReport()
    {
        $this->validate();

        $caseNumber = 'CASE-' . Str::upper(Str::random(8));

        try {
            DB::transaction(function () use ($caseNumber) {
                $imagePath = null;
                if ($this->image) {
                    $imagePath = $this->image->store('images', 'public');
                }

                $report = new Report();
                $report->abuse_type_id = $this->abuseTypeID;
                $report->subtype_id = $this->subtypeID;
                $report->description = $this->description;
                $report->image_path = $imagePath;
                $report->is_anonymous = $this->isAnonymous;
                $report->case_number = $caseNumber;

                // Populate all fields that are present on the form
                $report->reporter_email = $this->reporterEmail;
                $report->phone_number = $this->phoneNumber;
                $report->age = $this->age;
                $report->location = $this->location;
                $report->school_name = $this->schoolName;

                // Handle full_name specifically for anonymous reports
                $report->full_name = $this->isAnonymous ? null : $this->fullName;

                $report->save();
            });

            // Send email for all reports with a valid email address
            if ($this->reporterEmail) {
                Mail::to($this->reporterEmail)->send(new CaseNumberNotification($caseNumber));
            }

            session()->flash('success_message', 'Your report has been submitted successfully! Your case number is: ' . $caseNumber);

            $this->reset([
                'subtypeID',
                'description',
                'reporterEmail',
                'phoneNumber',
                'image',
                'fullName',
                'age',
                'location',
                'schoolName',
            ]);

        } catch (\Exception $e) {
            Log::error('Report Submission Error: ' . $e->getMessage());
            session()->flash('error_message', 'Something went wrong. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.report-form');
    }
}

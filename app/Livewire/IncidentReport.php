<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\AbuseType;
use App\Models\Subtype;
use App\Models\Incident;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\IncidentReported;
use App\Mail\CaseNumberNotification;
use Livewire\Attributes\Validate;
use App\Notifications\CaseNumberSms;
use Illuminate\Support\Facades\Notification as Notifier;
use Illuminate\Support\Facades\Log;

class IncidentReport extends Component
{
    public $abuseTypeID;
    public $subtypeID;

    #[Validate('required|string|min:10')]
    public $description;

    #[Validate('required|email')]
    public $reporterEmail;

    #[Validate('nullable|string|min:10')]
    public $phoneNumber;

    // Add properties for full_name, location, school_name if you don't have them
    public $full_name;
    public $location;
    public $school_name;
    public $image_path;

    public function mount()
    {
        $this->abuseTypeID = null;
        $this->subtypeID = null;
    }

    public function render()
    {
        $abuseTypes = AbuseType::all();

        $subtypes = collect();
        if ($this->abuseTypeID) {
            $subtypes = Subtype::where('abuse_type_id', $this->abuseTypeID)->get();
        }

        return view('livewire.incident-report', [
            'abuseTypes' => $abuseTypes,
            'subtypes' => $subtypes,
        ]);
    }

    public function updatedAbuseTypeID()
    {
        $this->subtypeID = null;
    }

    public function submitReport()
    {
        $this->validate([
            'abuseTypeID' => 'required',
            'subtypeID' => 'required',
            'description' => 'required|string|min:10',
            'reporterEmail' => 'required|email',
            'phoneNumber' => 'nullable|string|min:10',
            'full_name' => 'nullable|string', // Assuming these are also in your form
            'location' => 'nullable|string',
            'school_name' => 'nullable|string',
        ]);

        // Create a new incident
        $incident = Incident::create([
            'abuse_type_id' => $this->abuseTypeID,
            'subtype_id' => $this->subtypeID,
            'description' => $this->description,
            'reporter_email' => $this->reporterEmail,
            'phone_number' => $this->phoneNumber,
            'full_name' => $this->full_name ?? null,
            'location' => $this->location ?? null,
            'school_name' => $this->school_name ?? null,
            // The case_number is still null at this point
        ]);

        // Now that the incident is created, get its ID to use as the case number
        $caseNumber = $incident->id;

        // ** ADDED LINE **
        // Update the incident record to set the case_number to its own ID
        $incident->update(['case_number' => $caseNumber]);

        // Save a new record in the notifications table
        try {
            Notification::create([
                'report_id' => (int) $caseNumber,
                'notification_type' => 'CaseUpdate',
                'message' => 'Your incident has been reported. Case Number: ' . $caseNumber,
                'phone_number' => $this->phoneNumber,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create notification record: ' . $e->getMessage());
        }

        // Send a notification email to the reporter with the case number
        Mail::to($this->reporterEmail)->send(new CaseNumberNotification($caseNumber));

        // Send SMS notification if a phone number is provided, using the Twilio channel

        $this->reset(['abuseTypeID', 'subtypeID', 'description', 'reporterEmail', 'phoneNumber']);
        session()->flash('success_message', "Your report has been submitted successfully. Your case number is #{$caseNumber}. A confirmation email has been sent to {$this->reporterEmail}.");
    }
}

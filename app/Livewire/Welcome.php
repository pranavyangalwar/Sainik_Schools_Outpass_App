<?php

namespace App\Livewire;

use App\Models\Schedule;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Welcome extends Component
{
    public $opDate, $canApply = false, $formStart, $formEnd;
    public $rollno, $date, $accompanied_by;

    public function mount()
    {
        date_default_timezone_set('Asia/Kolkata');
        $today = date('d-M-Y');

        $this->opDate = Schedule::where('status', 'active')->get()->map(function ($schedule) {
            $schedule->dateObj = strtotime($schedule->date);
            return $schedule;
        })->filter(function ($schedule) {
            return $schedule->dateObj >= strtotime(date('d-M-Y'));
        })->sortBy('dateObj')->first()->date ?? null;
        $start = strtotime('-7 days', strtotime($this->opDate));
        $end   = strtotime('-1 day', strtotime($this->opDate . '09:00'));
        $this->canApply  = (time() >= $start && time() <= $end);
        $this->formStart = date('d-M-Y', $start);
        $this->formEnd   = date('d-M-Y H:i A', $end);
    }

    public function submit()
    {
        $this->validate([
            'rollno' => 'required|exists:cadets,rollno',
            'date' => 'required',
            'accompanied_by' => 'required',
        ]);

        // Validate date is schedule date
        if ($this->date !== $this->opDate) {
            Session::flash('error', 'Invalid outpass date selected.');
            return;
        }

        $cadet = \App\Models\Cadet::where('rollno', $this->rollno)->first();

        if (!$cadet) {
            Session::flash('error', 'Cadet not found.');
            return;
        }

        if ($cadet->status === 'inactive') {
            Session::flash('error', 'Cadet is not allowed for Outpass due to disciplinary actions.');
            return;
        }

        $existing = \App\Models\Response::where('rollno', $this->rollno)
            ->where('date', $this->date)
            ->first();

        if ($existing) {
            Session::flash('error', 'You have already submitted the response for this date.');
            return;
        }

        \App\Models\Response::create([
            'rollno' => $this->rollno,
            'class' => $cadet->class,
            'house' => $cadet->house,
            'date' => $this->date,
            'accompanied_by' => $this->accompanied_by,
            'status' => 'active',
        ]);

        Session::flash('success', 'Outpass request submitted successfully.');
        $this->reset(['rollno', 'accompanied_by', 'date']);
        $this->date = $this->opDate; // reset to schedule date
    }
    public function render()
    {
        return view('livewire.welcome');
    }
}

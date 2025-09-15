<?php

namespace App\Livewire\Admin\Documents;

use Livewire\Component;

class DateSelector extends Component
{
    public $selected_date;
    public $schedules;

    public function mount()
    {
        $this->schedules = \App\Models\Schedule::where('status', 'active')->get();
        $this->selected_date = request()->query('date');
    }

    public function selectDate()
    {
        return redirect('/Admin?date=' . $this->selected_date);
    }

    public function render()
    {
        return <<<'HTML'
            <form wire:submit.prevent="selectDate">
                <div class="mb-2">
                    <label for="date">Select Outpass Date</label>
                    <select wire:model="selected_date" id="selected_date" class="form-select form-select-sm">
                        <option value="">Select Date</option>
                        @foreach($schedules as $date)
                            <option value="{{ $date->date }}">{{ $date->date }}</option>
                        @endforeach
                    </select>
                    @error('selected_date') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="mb-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Select</button>
                </div>
            </form>
        HTML;
    }
}

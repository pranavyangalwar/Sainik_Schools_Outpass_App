<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class Schedule extends Component
{
    public $schedules = [], $date, $type;

    public function mount()
    {
        $this->schedules = \App\Models\Schedule::all();
    }

    public function addOutpass()
    {
        $this->validate([
            'date' => 'required|string',
            'type' => 'required',
        ]);

        \App\Models\Schedule::create([
            'date' => date('d-M-Y', strtotime($this->date)),
            'type' => $this->type
        ]);
        $this->mount();
    }

    public function toggleStatus($id)
    {
        $schedule = \App\Models\Schedule::find($id);
        $schedule->status = $schedule->status == 'active' ? 'inactive' : 'active';
        $schedule->save();
        $this->mount();
    }
    public function render()
    {
        return <<<'HTML'
        <div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Outpass/Leave Management</h3>
                </div>
                <div class="card-body p-2 pb-1">
                    <h5>Add Outpass/Leave</h5>
                    <form wire:submit.prevent="addOutpass">
                        <div class="mb-2">
                            <label for="date">Date</label>
                            <input type="date" wire:model.prevent="date" class="form-control form-control-sm" id="date">
                            @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-2">
                            <label for="type">Type</label>
                            <select wire:model="type" class="form-select form-select-sm" id="type">
                                <option value="outpass">Outpass</option>
                                <option value="leave">Leave</option>
                            </select>
                            @error('type') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100">Add</button>
                        </div>
                    </form>

                </div>
                <div class="card-body p-2 pb-1">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Type</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($schedules as $outpass)
                            <tr>
                                <td>{{ $outpass->date }}</td>
                                <td>{{ $outpass->type }}</td>
                                <td>{{ $outpass->status }}</td>
                                <td>
                                    <a wire:click="toggleStatus({{ $outpass->id }})" @if($outpass->status == 'active') class="btn btn-sm btn-danger" @else class="btn btn-sm btn-success" @endif>
                                        {{ $outpass->status == 'active' ? 'OFF' : 'ON' }}
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No outpasses found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        HTML;
    }
}

<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\WithFileUploads;

class Cadet extends Component
{
    use WithFileUploads;

    public $cadets = [], $rollno;
    public $file;
    public $newCount = 0;
    public $duplicateCount = 0;

    public function mount()
    {
        $this->cadets = \App\Models\Cadet::all();
    }

    public function addCadet()
    {
        $this->validate([
            'file' => 'required|mimes:csv,txt',
        ]);

        $newCount = 0;
        $duplicateCount = 0;

        $fullPath = $this->file->getRealPath();

        if (($handle = fopen($fullPath, 'r')) !== false) {
            $isHeader = true;
            while (($row = fgetcsv($handle, 10000, ',')) !== false) {
                if ($isHeader) {
                    $isHeader = false;
                    continue;
                }

                $rollno = trim($row[0] ?? '');
                if ($rollno === '') {
                    continue;
                }

                $data = [
                    'name'   => $row[1] ?? null,
                    'class'  => $row[2] ?? null,
                    'house'  => $row[3] ?? null,
                ];

                $cadet = \App\Models\Cadet::where('rollno', $rollno)->first();

                if ($cadet) {
                    $cadet->update($data);
                    $duplicateCount++;
                } else {
                    \App\Models\Cadet::create(array_merge(['rollno' => $rollno], $data));
                    $newCount++;
                }
            }
            fclose($handle);
        }

        // refresh cadets list
        $this->mount();

        // reset only file input
        $this->reset('file');

        // flash success once
        session()->flash(
            'success',
            "✅ $newCount new cadets added, 🔄 $duplicateCount duplicates updated."
        );
    }
    public function deleteCadet($id)
    {
        $cadet = \App\Models\Cadet::find($id);
        $cadet->delete();
        $this->cadets = \App\Models\Cadet::all();
    }

    public function  addGated()
    {
        $this->validate([
            'rollno' => 'required|exists:cadets,rollno',
        ]);

        $cadet = \App\Models\Cadet::where('rollno', $this->rollno)->first();
        $cadet->status = 'inactive';
        $cadet->save();
        $this->reset();
        $this->mount();
    }

    public function activateCadet($id)
    {
        $cadet = \App\Models\Cadet::find($id);
        $cadet->status = 'active';
        $cadet->save();
        $this->reset();
        $this->cadets = \App\Models\Cadet::all();
    }

    public function deleteAll()
    {
        \App\Models\Cadet::truncate();
    }

    public function render()
    {
        return <<<'HTML'
        <div>
            <div class="card">
                <div class="card-header card-header-danger">
                    <h3 class="card-title">Cadets Management</h3>
                </div>

                <div class="card-body p-2 pb-1">
                    {{-- Validation Errors --}}
                    @error('file')
                        <div class="alert alert-danger alert-sm p-1">{{ $message }}</div>
                    @enderror

                    {{-- Success Message (shows new vs duplicates) --}}
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-sm p-1">
                            {{ session('success') }}
                        </div>
                    @endif
                    <h5>Add/Upload  Cadets</h5>
                    <label for="formFileSm" class="form-label">CSV File</label>
                    <small>
                        <a href="{{ asset('Sample.csv') }}">
                             Download Sample CSV <i class="bi bi-filetype-csv"></i>
                        </a>
                    </small>

                    <input type="file" wire:model="file" class="form-control form-control-sm mb-2">
                    <div wire:loading wire:target="file" class="text-muted small">Uploading file, please wait... </div>
                    <button wire:click="addCadet" class="btn btn-outline-primary btn-sm">Upload</button>
                </div>

                <hr>
                <div class="card-body p-2">
                <h5>Gated Cadets</h5>
                <table class="table table-sm table-striped" style="font-size: 12px;line-height:1.1;">
                    <thead>
                        <tr>
                            <th>Ser</th>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Class</th>
                            <th>House</th>
                            <th>Added On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cadets->where('status','inactive') as $cadet)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $cadet->rollno }}</td>
                            <td>{{ $cadet->name }}</td>
                            <td>{{ $cadet->class }}</td>
                            <td>{{ $cadet->house }}</td>
                            <td>{{ $cadet->updated_at->diffForHumans() }}</td>
                            <td class="text-center">
                                <a wire:click="activateCadet({{ $cadet->id }})" class="btn btn-sm btn-success px-1 py-0">ON</i></a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No gated cadets found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <form wire:submit.prevent="addGated">
                    <div class="input-group mb-3">
                        <input type="number" wire:model="rollno" class="form-control" placeholder="Add Gated Cadets Roll Number" aria-describedby="button-addon1">
                        <button class="btn btn-danger" type="submit" id="button-addon1">Add Cadet</button>
                    </div>
                </form>
                </div>
                <hr>
                {{-- Always show Active/Inactive + total --}}
                <div class="card-body p-2 pt-0">
                    <div>Active Cadets : {{ \App\Models\Cadet::where('status','active')->count() }}</div>
                    <div>Inactive Cadets : {{ \App\Models\Cadet::where('status','inactive')->count() }}</div>
                    <div>Total Cadets : {{ count($cadets) }}</div>
                    <div><button wire:click="deleteAll" class="btn btn-danger btn-sm">Delete All Cadets</button></div>
                </div>
            </div>
        </div>
        HTML;
    }
}

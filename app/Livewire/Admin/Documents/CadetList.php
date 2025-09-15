<?php

namespace App\Livewire\Admin\Documents;

use Livewire\Component;

class CadetList extends Component
{
    public $responses, $date;
    public function mount()
    {
        $this->date = request('date') ?? date('d-M-Y');

        // keep as plain Eloquent collection (Livewire-safe)
        $this->responses = \App\Models\Response::with('cadet')
            ->where('date', $this->date)
            ->where('status', 'active')
            ->orderBy('class')
            ->orderBy('house')
            ->get();
    }
    public function render()
    {
        return <<<'HTML'
        <div>
             <div class="mt-0 text-center m-0 p-0">
                <button onclick="printDiv('cadetList')" class="btn btn-success btn-sm w-100">Print Cadet List</button>
            </div>

            <div class="card-body" id="cadetList" style="display:none">
                <div class="fs-5 fw-bold text-center">
                    SAINIK SCHOOL CHANDRAPUR<br>
                    <u>LIST OF CADETS APPLIED FOR OUTPASS ON {{request('date')}}</u>
                </div>
                <div class="d-flex justify-content-between">
                    <div class="fw-bold">Date - {{date('d-M-Y')}}</div>
                    <div class="fw-bold">Page - 1 of 1</div>
                </div>
                <table class="table table-bordered table-striped table-center table-sm" style="font-size:13px; line-height:1">
                    <thead>
                        <th>Ser</th>
                        <th>Roll Number</th>
                        <th>Name of Cadet</th>
                        <th>Class</th>
                        <th>House</th>
                        <th>Accompanied By</th>
                    </thead>
                    <tbody>
            @foreach($this->responses->groupBy('house')->sortKeys() as $house => $houseResponses)
             @php $house = strtoupper($house); @endphp
                <tr class="table-secondary">
                    <td colspan="6" class="fw-bold ps-4 p-1">
                        House: {{ $house }}
                        <small class="float-end">[ {{ $houseResponses->count() }} cadets ]</small>
                    </td>
                </tr>

                @foreach($houseResponses as $response)
                @php $cadet = \App\Models\Cadet::where('rollno',$response->rollno)->first(); @endphp
                    <tr>
                        <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                        <td>{{ $response->rollno }}</td>
                        <td>{{ $cadet->name ?? 'N/A' }}</td>
                        <td>{{ $response->class }}</td>
                        <td>{{ $response->house }}</td>
                        <td>{{ $response->accompanied_by }}</td>
                    </tr>
                @endforeach
            @endforeach
            <tr class="table-dark">
                <td colspan="6" class="fw-bold fs-6 text-end">
                    Total: {{ $this->responses->count() }} cadets
                </td>
            </tr>
        </tbody>
                </table>
        </div>
        HTML;
    }
}

<?php

namespace App\Livewire\Admin\Documents;

use Livewire\Component;

class OutpassPrint extends Component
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
                <button onclick="printDiv('printOutpass')" class="btn btn-warning btn-sm w-100">Print Outpass</button>
            </div>

            <div class="w-100" id="printOutpass" style="display:none;">
            @foreach($this->responses->groupBy('house')->sortKeys() as $house => $houseResponses)
                @php $house = strtoupper($house); @endphp
                <div class="page w-100">
                        <h6 class="card-title">House: {{ $house }}</h6><br>
                        <div class="row d-flex g-2">
                            @foreach($houseResponses as $response)
                            @php $cadet = \App\Models\Cadet::where('rollno',$response->rollno)->first(); @endphp
                            <div class="col-sm-4" style="font-size:11px; line-height:0.9;">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="text-center">
                                            <img src="https://sainikschoolchandrapur.com/assets/img/logo.png" style="height:20px;" />
                                            <div class="card-title fw-bolder">Sainik School Chandrapur</div>
                                            <div class="card-subtitle mb-2 text-muted fw-semibold">Outpass {{$response->date}}</div>
                                        </div>
                                        <hr class="p-0 m-1">
                                        <div class="text-end fw-semibold">Date : {{$response->date}}<br>Time - 09:00 AM to 05:30 PM</div>
                                        <p class="card-text">
                                            <b>Roll No:</b> {{ $response->rollno }}<br>
                                            <b>Name:</b> {{ $cadet->name }}<br>
                                            <b>Class:</b> {{ $response->class }}<br>
                                            <b>House:</b> {{ $response->house }}<br>
                                            <b>Accompanied By:</b> {{ $response->accompanied_by }}<br>
                                        </p>
                                        <!-- <div class="text-end fw-semibold">House Master</div> -->
                                    </div>
                                </div>
                                </div><br>
                            @endforeach
                            </div>
                        </div><br><br>
                        @endforeach
                        </div>
                    </div>
        HTML;
    }
    public function layout()
    {
        return 'layouts.print';
    }
}

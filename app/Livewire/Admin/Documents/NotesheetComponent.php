<?php

namespace App\Livewire\Admin\Documents;

use Livewire\Component;

class NotesheetComponent extends Component
{
    public $classes = ['VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    public $houses  = ['ARJAN', 'CARIAPPA', 'MANEKSHAW', 'SHIVAJI', 'KHANDEKYA', 'TILAK'];

    public $selected_date;
    public $summaryTable = [];
    public $final_grand;

    public function mount()
    {
        $this->selected_date = request()->query('date');
        if ($this->selected_date) {
            $this->buildSummaryTable();
        }
    }

    public function buildSummaryTable()
    {
        $query = \App\Models\Response::query()
            ->where('date', $this->selected_date)
            ->where('status', 'active');

        $responses = $query
            ->selectRaw('TRIM(class) as class, TRIM(house) as house, COUNT(*) as total')
            ->groupBy('class', 'house')
            ->get();

        $counts = [];
        foreach ($responses as $row) {
            $class = trim($row->class);
            $house = strtoupper(trim($row->house));
            $counts[$class . '|' . $house] = $row->total;
        }

        $result      = [];
        $grandTotals = array_fill_keys($this->houses, 0);
        $grandTotal  = 0;

        foreach ($this->classes as $class) {
            $row      = ['class' => $class];
            $rowTotal = 0;

            foreach ($this->houses as $house) {
                $key   = $class . '|' . $house;
                $count = $counts[$key] ?? 0;

                $row[$house] = $count > 0 ? $count : '-';
                $rowTotal   += $count;
                $grandTotals[$house] += $count;
            }

            $row['Total'] = $rowTotal > 0 ? $rowTotal : '-';
            $grandTotal  += $rowTotal;

            $result[] = $row;
        }

        $grandRow = ['class' => 'Total'];
        foreach ($this->houses as $house) {
            $grandRow[$house] = $grandTotals[$house] > 0 ? $grandTotals[$house] : '-';
        }
        $grandRow['Total'] = $grandTotal > 0 ? $grandTotal : '-';

        $result[] = $grandRow;
        $this->final_grand = $grandRow['Total'];
        $this->summaryTable = $result;
    }

    public function render()
    {
        $houses        = $this->houses;
        $summaryTable  = $this->summaryTable;
        $selected_date = $this->selected_date;
        $final_grand   = $this->final_grand;

        return <<<HTML
        <div>
            <div class="mt-0 text-center">
                <button onclick="printDiv('notesheet')" class="btn btn-success btn-sm w-100">Print Notesheet</button>
            </div>

            <div class="card-body" id="notesheet" style="display:none">
                <div class="fs-5 fw-bold text-center">
                    SAINIK SCHOOL CHANDRAPUR<br>
                    <u>NOTESHEET</u>
                </div>
                <div class="d-flex justify-content-between">
                    <div class="fw-bold">Date - {{date('d-M-Y')}}</div>
                    <div class="fw-bold">Page - 1 of 1</div>
                </div>
                <table class="table table-bordered table-sm" style="font-size:16px; line-height:1.1">
                    <thead>
                        <tr class="text-center">
                            <th>Ref</th>
                            <th>Subject / Title</th>
                            <th>PUC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td></td>
                            <td class="p-2">
                                <div class="fw-bold fs-5 text-uppercase p-1 text-center">
                                    FOR THE APPROVAL TO ISSUE OUTPASS ON {$selected_date} TO THE CADETS
                                </div>
                                1. The file pertains to the list of cadets going for out-pass on {$selected_date}.<br>
                                2. The class-wise count of the cadets is as follows:<br><br>

                                <div class="d-flex justify-content-center">
                                    <div class="table-responsive text-center mb-3">
                                        <table class="table-bordered table-sm" style="font-size: 12px; line-height:0.8">
                                            <thead>
                                                <tr>
                                                    <th>Class</th>
HTML
            . implode('', array_map(fn($house) => "<th>{$house}</th>", $houses)) .
            <<<HTML
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
HTML
            . implode('', array_map(function ($row) use ($houses) {
                $cells = "<td>{$row['class']}</td>";
                foreach ($houses as $house) {
                    $cells .= "<td>{$row[$house]}</td>";
                }
                $cells .= "<td>{$row['Total']}</td>";
                return "<tr>{$cells}</tr>";
            }, $summaryTable)) .
            <<<HTML
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                3. Total {$final_grand} cadets are moving on out-pass.<br>
                                4. The list of cadets moving on out-pass is attached.<br>
                                5. Submitted for approval and issue of out-pass to the cadets.<br>
                                <br><br><br>

                                <div>
                                    <table class="table" style="font-size:12px;">
HTML
            . implode('', array_map(fn($house) => "<tr class='p-3'><th>{$house}</th><td>HM1</td><td> HM2</td></tr>", $houses)) .
            <<<HTML
                                    </table>
                                </div>
                                <br><br>
                                <div class="text-start fw-bold">
                                    Vice Principal<br><br><br><br>
                                    Principal <br><br><br><br>
                                </div>
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <script>
                function printDiv(divId) {
                    var printContents = document.getElementById(divId).innerHTML;
                    var originalContents = document.body.innerHTML;
                    document.body.innerHTML = printContents;
                    window.print();
                    document.body.innerHTML = originalContents;
                }
            </script>
        </div>
        HTML;
    }
}

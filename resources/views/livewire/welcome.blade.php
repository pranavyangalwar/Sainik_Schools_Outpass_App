<div class="container mt-5">
    <div class="col-md-4 mx-auto">
        <div class="alert alert-warning fw-bold p-4" role="alert">
            Dear Parents,<br> This Form is available between {{ $formStart }} to {{ $formEnd }} only.
        </div>
        @if ($opDate)
        @if ($canApply)
        <div class="card">
            <div class="card-header">
                <div class="card-title text-center fw-bolder fs-5" style="line-height:1;">
                    <img src="https://sainikschoolchandrapur.com/assets/img/logo.png" alt="Logo"
                        class="img-fluid"><br><bR>
                    SAINIK SCHOOL CHANDRAPUR<br>
                    <small>Outpass Management System</small>
                </div>
            </div>
            <div class="card-body px-3">
                @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @elseif (session()->has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                <form wire:submit.prevent="submit">
                    <div class="mb-3">
                        <label for="rollno" class="form-label">Roll Number <span class="text-danger">*</span></label>
                        <input wire:model.defer="rollno" class="form-control form-control-sm" />
                        @error('rollno') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Outpass Date <span class="text-danger">*</span></label>
                        <select wire:model.defer="date" class="form-select form-select-sm">
                            <option value="" selected>Select Outpass Date</option>
                            <option value="{{ $opDate }}" class="text-uppercase">{{
                                \Carbon\Carbon::parse($opDate)->format('d-M-Y (D)') }} {{
                                \App\Models\Schedule::where('date',$opDate)->first()->type}}
                            </option>
                        </select>
                        @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="accompanied_by" class="form-label">Accompanied By <span class="text-danger">*</span>
                        </label>
                        <select wire:model.defer="accompanied_by" class="form-select form-select-sm">
                            <option value="" selected>Select One</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                        </select>
                        @error('accompanied_by') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Submit Request</button>
                </form>
            </div>
        </div>
        @else
        <div class="alert alert-secondary fw-bold" role="alert">
            Dear Parents,<br> This Form is available between {{ $formStart }} to {{ $formEnd }} only.
        </div>
        @endif
        @else
        <div class="alert alert-secondary text-center" role="alert">
            No active schedule found.<br>
            Please check later.
        </div>
        @endif
    </div>
</div>
</div>
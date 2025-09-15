<div class="container mt-5">
    <div class="text-end">
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Dear, {{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/Logout" wire:navigate>LogOut</a></li>
            </ul>
        </div>
    </div>
    <div class="display-6">Outpass Management System</div>
    <hr>
    <div class="row g-4">
        <div class="col-md-5">
            <livewire:admin.cadet :key="'cadet-' . uniqid()" />
        </div>
        <div class="col-md-3">
            <livewire:admin.schedule :key="'schedule-' . uniqid()" />
        </div>
        <div class="col-md-4">
            <livewire:admin.documents.date-selector :key="'documents-' . uniqid()" /><br>
            @if(request('date'))
            Total Outpass - {{\App\Models\Response::where('date', request('date'))->where('status', 'active')->count()}}
            <div class="p-1">
                <livewire:admin.documents.notesheet-component :key="'notesheet-' . uniqid()" />
            </div>
            <div class="p-1">
                <livewire:admin.documents.cadet-list :key="'outpass-' . uniqid()" />
            </div>
            <div class="p-1">
                <livewire:admin.documents.outpass-print :key="'outpass-' . uniqid()" />
            </div>
            @endif
        </div>
    </div>
</div>
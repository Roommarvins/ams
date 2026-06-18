@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-start" role="alert">
        @include('partials.lucide-icon', ['name' => 'alert-triangle', 'size' => 18])
        <div class="flex-grow-1">{{ session('warning') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-start" role="alert">
        @include('partials.lucide-icon', ['name' => 'check-circle', 'size' => 18])
        <div class="flex-grow-1">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start" role="alert">
        @include('partials.lucide-icon', ['name' => 'x-circle', 'size' => 18])
        <div class="flex-grow-1">{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('status'))
    <div class="alert alert-info alert-dismissible fade show d-flex align-items-start" role="alert">
        @include('partials.lucide-icon', ['name' => 'info', 'size' => 18])
        <div class="flex-grow-1">{{ session('status') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start" role="alert">
        @include('partials.lucide-icon', ['name' => 'alert-circle', 'size' => 18])
        <div class="flex-grow-1">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="admin-greeting mb-4">
    <h1 class="admin-greeting__title">@include('partials.user-greeting', ['name' => $name ?? null])</h1>
    @isset($subtitle)
        <p class="admin-greeting__subtitle mb-0">{{ $subtitle }}</p>
    @endisset
</div>

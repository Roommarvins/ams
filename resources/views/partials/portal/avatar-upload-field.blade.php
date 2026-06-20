@php($user = $user ?? auth()->user())

<div class="portal-profile-section">
    <h2 class="portal-profile-section__title">Profile photo</h2>
    <div class="portal-avatar-upload">
        @if($user->avatarUrl())
            <img src="{{ $user->avatarUrl() }}" alt="" id="avatar-preview" class="portal-avatar-preview ams-avatar-photo" width="72" height="72">
        @else
            <span id="avatar-preview" class="portal-avatar-preview portal-avatar-preview--initials" aria-hidden="true">{{ $user->initials() }}</span>
        @endif
        <div class="flex-grow-1" style="min-width: 200px;">
            <input type="file" name="avatar" id="avatar-input" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG, or WebP. Max 2 MB.</div>
            @error('avatar')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
    (function () {
        var input = document.getElementById('avatar-input');
        var preview = document.getElementById('avatar-preview');
        if (!input || !preview) return;
        input.addEventListener('change', function (e) {
            var file = e.target.files && e.target.files[0];
            if (!file) return;
            var url = URL.createObjectURL(file);
            if (preview.tagName === 'IMG') {
                preview.src = url;
            } else {
                var img = document.createElement('img');
                img.id = 'avatar-preview';
                img.className = 'portal-avatar-preview ams-avatar-photo';
                img.width = 72;
                img.height = 72;
                img.alt = '';
                img.src = url;
                preview.replaceWith(img);
            }
        });
    })();
    </script>
    @endpush
@endonce

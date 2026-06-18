@props(['url'])
<tr>
<td class="header" style="background-color: #1a3a6b; padding: 20px; text-align: center;">
<a href="{{ $url }}" style="display: inline-block; color: #ffffff; font-size: 18px; font-weight: bold; text-decoration: none;">
@if(file_exists(public_path('images/htu/logo.png')))
<span style="display: inline-block; background: rgba(255, 255, 255, 0.96); border-radius: 50%; padding: 4px; margin: 0 auto 8px; line-height: 0; box-shadow: 0 1px 6px rgba(0, 0, 0, 0.2);">
<img src="{{ asset('images/htu/logo.png') }}" alt="Ho Technical University" width="48" height="48" style="display: block; width: 48px; height: 48px; object-fit: contain; border-radius: 50%;">
</span>
@endif
{{ $slot ?: config('app.name', 'HTU AMS') }}
</a>
</td>
</tr>

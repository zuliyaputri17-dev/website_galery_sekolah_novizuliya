@php
    $uploadedLogo = collect(config('school.logo_extensions'))
        ->map(fn (string $extension): string => config('school.logo_upload').'.'.$extension)
        ->first(fn (string $path): bool => Storage::disk('public')->exists($path));

    $staticLogo = config('school.logo');

    $logoSrc = $uploadedLogo
        ? Storage::disk('public')->url($uploadedLogo)
        : ($staticLogo && file_exists(public_path($staticLogo)) ? asset($staticLogo) : null);
@endphp

<span class="{{ $class ?? '' }}">
    @if ($logoSrc)
        <img src="{{ $logoSrc }}" alt="Logo {{ config('school.name') }}" class="size-full object-contain p-0.5">
    @else
        {{ $fallback ?? 'D' }}
    @endif
</span>

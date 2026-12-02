<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSchoolLogoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SchoolLogoController extends Controller
{
    public function edit(): View
    {
        return view('admin.logo.edit', [
            'hasUploadedLogo' => $this->uploadedLogoPath() !== null,
        ]);
    }

    public function update(UpdateSchoolLogoRequest $request): RedirectResponse
    {
        $extension = $request->file('logo')->guessExtension();
        $path = config('school.logo_upload').'.'.$extension;

        $request->file('logo')->storeAs(dirname($path), basename($path), 'public');

        $this->deleteUploadedLogos(except: $path);

        return redirect()
            ->route('admin.logo.edit')
            ->with('status', 'Logo sekolah berhasil diperbarui.');
    }

    public function destroy(): RedirectResponse
    {
        $this->deleteUploadedLogos();

        return redirect()
            ->route('admin.logo.edit')
            ->with('status', 'Logo unggahan berhasil dihapus.');
    }

    private function deleteUploadedLogos(?string $except = null): void
    {
        foreach ($this->logoPaths() as $path) {
            if ($path !== $except) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    private function uploadedLogoPath(): ?string
    {
        return collect($this->logoPaths())
            ->first(fn (string $path): bool => Storage::disk('public')->exists($path));
    }

    /**
     * @return array<int, string>
     */
    private function logoPaths(): array
    {
        return collect(config('school.logo_extensions'))
            ->map(fn (string $extension): string => config('school.logo_upload').'.'.$extension)
            ->all();
    }
}

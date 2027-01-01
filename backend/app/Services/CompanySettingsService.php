<?php

namespace App\Services;

use App\Models\CompanySetting;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class CompanySettingsService
{
    /**
     * The fixed primary key used for the singleton settings record.
     */
    private const SINGLETON_ID = 1;

    /**
     * Retrieve the current company settings, creating the singleton record if needed.
     */
    public function current(): CompanySetting
    {
        $settings = CompanySetting::query()->find(self::SINGLETON_ID);

        if ($settings !== null) {
            return $settings;
        }

        $settings = new CompanySetting;
        $settings->forceFill(['id' => self::SINGLETON_ID]);

        try {
            $settings->save();
        } catch (QueryException) {
            return CompanySetting::query()->findOrFail(self::SINGLETON_ID);
        }

        return $settings;
    }

    /**
     * Update the company's general information.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(array $data): CompanySetting
    {
        $settings = $this->current();

        $settings->fill([
            'company_name' => $data['company_name'] ?? $settings->company_name,
            'contact_email' => $data['contact_email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'website' => $data['website'] ?? null,
        ]);

        $settings->save();

        return $settings->refresh();
    }

    /**
     * Store a new company logo and replace the previous one when present.
     */
    public function replaceLogo(UploadedFile $logo): CompanySetting
    {
        $settings = $this->current();
        $disk = $this->logoDisk();
        $previousPath = $settings->logo_path;
        $newPath = $logo->store((string) config('company.logo.directory', 'company/logos'), $disk);

        if (! is_string($newPath)) {
            throw new RuntimeException('Unable to store company logo.');
        }

        try {
            DB::transaction(function () use ($settings, $newPath): void {
                $settings->forceFill(['logo_path' => $newPath])->save();
            });
        } catch (Throwable $exception) {
            Storage::disk($disk)->delete($newPath);
            throw $exception;
        }

        if (is_string($previousPath) && $previousPath !== '' && $previousPath !== $newPath) {
            Storage::disk($disk)->delete($previousPath);
        }

        return $settings->refresh();
    }

    /**
     * Remove the stored company logo.
     */
    public function removeLogo(): CompanySetting
    {
        $settings = $this->current();
        $previousPath = $settings->logo_path;

        if (! is_string($previousPath) || $previousPath === '') {
            return $settings;
        }

        DB::transaction(function () use ($settings): void {
            $settings->forceFill(['logo_path' => null])->save();
        });

        Storage::disk($this->logoDisk())->delete($previousPath);

        return $settings->refresh();
    }

    /**
     * Resolve the public URL for a stored logo path.
     */
    public function logoUrl(?string $path): ?string
    {
        if (! is_string($path) || $path === '') {
            return null;
        }

        return Storage::disk($this->logoDisk())->url($path);
    }

    /**
     * Get the configured logo storage disk.
     */
    public function logoDisk(): string
    {
        return (string) config('company.logo.disk', 'public');
    }
}

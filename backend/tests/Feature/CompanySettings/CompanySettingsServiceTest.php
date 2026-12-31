<?php

namespace Tests\Feature\CompanySettings;

use App\Models\CompanySetting;
use App\Services\CompanySettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class CompanySettingsServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function fakePng(string $name = 'logo.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='),
        );
    }

    public function test_current_returns_a_single_persisted_settings_record(): void
    {
        $service = app(CompanySettingsService::class);

        $first = $service->current();
        $second = $service->current();

        $this->assertSame($first->id, $second->id);
        $this->assertDatabaseCount('company_settings', 1);
        $this->assertNull($second->company_name);
        $this->assertNull($second->logo_path);
    }

    public function test_update_persists_company_information_and_clears_omitted_optional_fields(): void
    {
        $service = app(CompanySettingsService::class);

        $settings = $service->update([
            'company_name' => 'NexaSoft Solutions',
            'contact_email' => 'info@nexasoft.example',
            'phone' => '+251 11 123 4567',
            'address' => 'Addis Ababa, Ethiopia',
            'website' => 'https://nexasoft.example',
        ]);

        $this->assertSame('NexaSoft Solutions', $settings->company_name);
        $this->assertDatabaseHas('company_settings', [
            'id' => 1,
            'company_name' => 'NexaSoft Solutions',
            'contact_email' => 'info@nexasoft.example',
        ]);

        $settings = $service->update(['company_name' => 'NexaSoft Updated']);

        $this->assertSame('NexaSoft Updated', $settings->company_name);
        $this->assertNull($settings->contact_email);
        $this->assertNull($settings->phone);
        $this->assertNull($settings->address);
        $this->assertNull($settings->website);
        $this->assertDatabaseCount('company_settings', 1);
    }

    public function test_logo_replacement_and_removal_manage_storage_and_database_references(): void
    {
        $service = app(CompanySettingsService::class);

        $settings = $service->replaceLogo($this->fakePng());

        $firstPath = $settings->logo_path;

        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith('company/logos/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);
        $this->assertSame(Storage::disk('public')->url($firstPath), $service->logoUrl($firstPath));

        $settings = $service->replaceLogo($this->fakePng('logo-new.png'));

        $secondPath = $settings->logo_path;

        $this->assertNotNull($secondPath);
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
        $this->assertDatabaseHas('company_settings', ['id' => 1, 'logo_path' => $secondPath]);

        $settings = $service->removeLogo();

        $this->assertNull($settings->logo_path);
        $this->assertNull($service->logoUrl($settings->logo_path));
        Storage::disk('public')->assertMissing($secondPath);
        $this->assertDatabaseHas('company_settings', ['id' => 1, 'logo_path' => null]);

        $settings = $service->removeLogo();

        $this->assertNull($settings->logo_path);
        $this->assertDatabaseCount('company_settings', 1);
    }

    public function test_failed_logo_replacement_keeps_the_previous_file_and_removes_the_new_upload(): void
    {
        $service = app(CompanySettingsService::class);
        $original = $service->replaceLogo($this->fakePng('original.png'))->logo_path;

        $this->assertNotNull($original);

        CompanySetting::saving(static function (): void {
            throw new RuntimeException('Simulated database failure.');
        });

        $failure = null;

        try {
            $service->replaceLogo($this->fakePng('replacement.png'));
        } catch (RuntimeException $exception) {
            $failure = $exception;
        } finally {
            CompanySetting::flushEventListeners();
        }

        $this->assertInstanceOf(RuntimeException::class, $failure);
        $this->assertSame('Simulated database failure.', $failure->getMessage());
        $this->assertSame([$original], Storage::disk('public')->allFiles('company/logos'));
        $this->assertDatabaseHas('company_settings', ['id' => 1, 'logo_path' => $original]);
    }
}

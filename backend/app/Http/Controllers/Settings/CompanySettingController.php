<?php

namespace App\Http\Controllers\Settings;

use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateCompanySettingsRequest;
use App\Http\Requests\Settings\UploadCompanyLogoRequest;
use App\Http\Resources\CompanySettingResource;
use App\Models\CompanySetting;
use App\Services\ApiResponse;
use App\Services\AuditLogService;
use App\Services\CompanySettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CompanySettingController extends Controller
{
    public function __construct(
        private readonly CompanySettingsService $companySettings,
        private readonly AuditLogService $auditLog,
    ) {}

    /**
     * Retrieve the company settings.
     */
    public function show(Request $request): JsonResponse
    {
        $settings = $this->companySettings->current();

        Gate::forUser($request->user())->authorize('view', $settings);

        return ApiResponse::success(
            new CompanySettingResource($settings),
            'Company settings retrieved successfully',
        );
    }

    /**
     * Update the company's general information.
     */
    public function update(UpdateCompanySettingsRequest $request): JsonResponse
    {
        $settings = $this->companySettings->current();

        Gate::forUser($request->user())->authorize('update', $settings);

        $before = $this->settingsSnapshot($settings);
        $updated = $this->companySettings->update($request->validated());

        $this->auditLog->record(
            AuditAction::CompanySettingsUpdated,
            actor: $request->user(),
            auditable: $updated,
            beforeValues: $before,
            afterValues: $this->settingsSnapshot($updated),
        );

        return ApiResponse::success(
            new CompanySettingResource($updated),
            'Company settings updated successfully',
        );
    }

    /**
     * Upload or replace the company logo.
     */
    public function uploadLogo(UploadCompanyLogoRequest $request): JsonResponse
    {
        $settings = $this->companySettings->current();

        Gate::forUser($request->user())->authorize('update', $settings);

        $beforePath = $settings->logo_path;
        $updated = $this->companySettings->replaceLogo($request->file('logo'));

        $this->auditLog->record(
            AuditAction::CompanySettingsLogoUpdated,
            actor: $request->user(),
            auditable: $updated,
            beforeValues: ['logo_path' => $beforePath],
            afterValues: ['logo_path' => $updated->logo_path],
        );

        return ApiResponse::success(
            new CompanySettingResource($updated),
            'Company logo updated successfully',
        );
    }

    /**
     * Remove the company logo.
     */
    public function deleteLogo(Request $request): JsonResponse
    {
        $settings = $this->companySettings->current();

        Gate::forUser($request->user())->authorize('update', $settings);

        $beforePath = $settings->logo_path;
        $updated = $this->companySettings->removeLogo();

        $this->auditLog->record(
            AuditAction::CompanySettingsLogoRemoved,
            actor: $request->user(),
            auditable: $updated,
            beforeValues: ['logo_path' => $beforePath],
            afterValues: ['logo_path' => $updated->logo_path],
        );

        return ApiResponse::success(
            new CompanySettingResource($updated),
            'Company logo removed successfully',
        );
    }

    /**
     * Build the auditable general settings snapshot.
     *
     * @return array<string, string|null>
     */
    private function settingsSnapshot(CompanySetting $settings): array
    {
        return [
            'company_name' => $settings->company_name,
            'contact_email' => $settings->contact_email,
            'phone' => $settings->phone,
            'address' => $settings->address,
            'website' => $settings->website,
        ];
    }
}

<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateCompanySettingsRequest;
use App\Http\Requests\Settings\UploadCompanyLogoRequest;
use App\Http\Resources\CompanySettingResource;
use App\Services\ApiResponse;
use App\Services\CompanySettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CompanySettingController extends Controller
{
    public function __construct(
        private readonly CompanySettingsService $companySettings,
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

        $updated = $this->companySettings->update($request->validated());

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

        $updated = $this->companySettings->replaceLogo($request->file('logo'));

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

        $updated = $this->companySettings->removeLogo();

        return ApiResponse::success(
            new CompanySettingResource($updated),
            'Company logo removed successfully',
        );
    }
}

<?php

namespace App\Http\Resources;

use App\Models\CompanySetting;
use App\Services\CompanySettingsService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CompanySetting
 */
class CompanySettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'company_name' => $this->company_name,
            'logo_url' => app(CompanySettingsService::class)->logoUrl($this->logo_path),
            'contact_email' => $this->contact_email,
            'phone' => $this->phone,
            'address' => $this->address,
            'website' => $this->website,
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

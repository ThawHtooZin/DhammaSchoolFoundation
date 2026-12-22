<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrganizationChartGroupResource;
use App\Http\Resources\TotProfileResource;
use App\Models\OrganizationChartGroup;
use App\Models\TotProfile;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicDirectoryController extends Controller
{
    public function profiles(): AnonymousResourceCollection
    {
        $profiles = TotProfile::query()->orderBy('sort_order')->orderBy('id')->get();

        return TotProfileResource::collection($profiles);
    }

    public function organizationChart(): AnonymousResourceCollection
    {
        $groups = OrganizationChartGroup::query()->with('members')->orderBy('sort_order')->orderBy('id')->get();

        return OrganizationChartGroupResource::collection($groups);
    }
}

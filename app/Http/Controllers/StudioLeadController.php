<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudioLeadRequest;
use App\Http\Resources\StudioLeadResource;
use App\Services\Leads\StudioLeadService;

class StudioLeadController extends Controller
{
    public function store(StoreStudioLeadRequest $request, StudioLeadService $service): StudioLeadResource
    {
        $lead = $service->create($request->safe()->except('website'));

        return (new StudioLeadResource($lead))->additional([
            'message' => "درخواست شما ثبت شد. کد پیگیری: {$lead->id}",
        ]);
    }
}

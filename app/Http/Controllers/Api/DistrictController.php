<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::orderBy('code')->paginate(10);

        return DistrictResource::collection($districts);
    }

    public function byCity(City $city)
    {
        $districts = $city->districts()
            ->orderBy('code')
            ->paginate(10);

        return DistrictResource::collection($districts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_id' => [
                'required',
                'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => 'required|string|max:10|unique:districts,code',
            'name' => 'required|string|max:100',
        ]);

        $district = District::create($validated);

        return (new DistrictResource($district))
            ->response()
            ->setStatusCode(201);
    }

    public function show(District $district)
    {
        return new DistrictResource($district);
    }

    public function update(Request $request, District $district)
    {
        $validated = $request->validate([
            'city_id' => [
                'required',
                'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('districts', 'code')->ignore($district->id),
            ],
            'name' => 'required|string|max:100',
        ]);

        $district->update($validated);

        return new DistrictResource($district);
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->json([
            'message' => 'District deleted successfully.',
        ]);
    }
}

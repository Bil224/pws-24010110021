<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::orderBy('code')->paginate(10);

        return CityResource::collection($cities);
    }

    public function byProvince(Province $province)
    {
        $cities = $province->cities()
            ->orderBy('code')
            ->paginate(10);

        return CityResource::collection($cities);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'province_id' => [
                'required',
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => 'required|string|max:10|unique:cities,code',
            'name' => 'required|string|max:100',
        ]);

        $city = City::create($validated);

        return (new CityResource($city))
            ->response()
            ->setStatusCode(201);
    }

    public function show(City $city)
    {
        return new CityResource($city);
    }

    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'province_id' => [
                'required',
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('cities', 'code')->ignore($city->id),
            ],
            'name' => 'required|string|max:100',
        ]);

        $city->update($validated);

        return new CityResource($city);
    }

    public function destroy(City $city)
    {
        if ($city->districts()->exists()) {
            return response()->json([
                'message' => 'City still has districts.',
            ], 409);
        }

        $city->delete();

        return response()->json([
            'message' => 'City deleted successfully.',
        ]);
    }
}

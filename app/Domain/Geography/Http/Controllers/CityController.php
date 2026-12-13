<?php

namespace App\Domain\Geography\Http\Controllers;

use App\Domain\Geography\Actions\CreateCity;
use App\Domain\Geography\Actions\DeleteCity;
use App\Domain\Geography\Actions\ListCities;
use App\Domain\Geography\Actions\UpdateCity;
use App\Domain\Geography\Models\City;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCityRequest;
use App\Http\Requests\UpdateCityRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class CityController extends Controller
{
    /**
     * List Cities.
     */
    public function index(ListCities $listCities): JsonResponse
    {
        return response()->json($listCities->handle());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCityRequest $request, CreateCity $createCity): JsonResponse
    {
        return reSponse()->json(
            $createCity->handle($request->validated()),
            Response::HTTP_CREATED,
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city): JsonResponse
    {
        return response()->json($city);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateCityRequest $request,
        City $city,
        UpdateCity $updateCity,
    ): JsonResponse {
        return response()->json(
            $updateCity->handle($city, $request->validated()),
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city, DeleteCity $deleteCity): Response
    {
        $deleteCity->handle($city);

        return response()->noContent();
    }
}

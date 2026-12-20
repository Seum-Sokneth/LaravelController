<?php

namespace App\Http\Controllers;

use App\Services\Data;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    public function index(): JsonResponse
    {
        $companies_data = Data::$companies_data;

        return response()->json($companies_data);
    }

    public function show(string $id): JsonResponse
    {
        $companies_data = Data::$companies_data;

        if (!isset($companies_data[$id])) {
            return response()->json(['error' => 'Company not found'], 404);
        }

        return response()->json($companies_data[$id]);
    }
}
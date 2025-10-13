<?php

namespace App\Http\Controllers\Api;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LookupController
{
    public function __construct(
        private GoogleSheetsService $sheetsService,
    ) {}

    public function user(Request $request): JsonResponse
    {
        $request->validate([
            'ops_id' => 'required|string',
        ]);

        $opsId = $request->input('ops_id');

        // Read the 'User' sheet (assuming it's named 'User' in your Google Sheet)
        // Header row is A1:C1 (Ops ID | Name | Role)
        $userSheetData = $this->sheetsService->readRange('User!A2:C1000'); // Adjust range as needed

        // Find the user by Ops ID
        $userRow = collect($userSheetData)->first(fn ($row) => isset($row[0]) && $row[0] === $opsId);

        if (!$userRow) {
            return response()->json(['error' => 'Ops ID not found'], 404);
        }

        return response()->json([
            'ops_id' => $userRow[0],
            'name' => $userRow[1],
            'role' => $userRow[2],
            'is_first_time' => false, // Determine from another source if needed
            'must_change_password' => false, // Or true if first time
        ]);
    }
}
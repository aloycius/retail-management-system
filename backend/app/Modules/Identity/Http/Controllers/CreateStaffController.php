<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Actions\CreateStaff;
use App\Modules\Identity\Http\Requests\CreateStaffRequest;
use App\Modules\Identity\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class CreateStaffController extends Controller
{
    /**
     * Create a staff member in the signed-in owner's business.
     */
    public function __invoke(CreateStaffRequest $request, CreateStaff $createStaff): JsonResponse
    {
        $staff = $createStaff->handle($request->user(), $request->validated());

        return response()->json([
            'user' => new UserResource($staff),
        ], 201);
    }
}

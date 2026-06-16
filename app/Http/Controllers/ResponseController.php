<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResponseRequest;
use App\Services\ResponseService;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    protected $responseService;

    public function __construct(ResponseService $responseService)
    {
        $this->responseService = $responseService;
    }

    public function store(StoreResponseRequest $request)
    {
        $user = Auth::user();
        $this->responseService->storeResponses($user, $request->validated()['responses']);

        return redirect()->route($user->role.'.dashboard')
            ->with('success', 'Your assessment has been scored successfully.');
    }
}

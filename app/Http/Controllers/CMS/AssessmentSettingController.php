<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\CMS\StoreAssessmentSettingRequest;
use App\Http\Requests\CMS\UpdateAssessmentSettingRequest;
use App\Models\AssessmentSetting;
use App\Support\AssessmentOptions;
use Illuminate\Support\Facades\Auth;

class AssessmentSettingController extends Controller
{
    public function index()
    {
        return view('CMS.assessment-settings.index', [
            'settings' => AssessmentSetting::orderBy('category')->orderBy('min_score')->get(),
            'categories' => AssessmentOptions::CATEGORIES,
            'severities' => AssessmentOptions::SEVERITIES,
        ]);
    }

    public function store(StoreAssessmentSettingRequest $request)
    {
        AssessmentSetting::create($request->validated());

        return redirect()->route(Auth::user()->role.'.assessment-setting.index')
            ->with('success', 'Assessment setting created.');
    }

    public function edit(AssessmentSetting $assessmentSetting)
    {
        return view('CMS.assessment-settings.edit', [
            'setting' => $assessmentSetting,
            'categories' => AssessmentOptions::CATEGORIES,
            'severities' => AssessmentOptions::SEVERITIES,
        ]);
    }

    public function update(
        UpdateAssessmentSettingRequest $request,
        AssessmentSetting $assessmentSetting
    ) {
        $assessmentSetting->update($request->validated());

        return redirect()->route(Auth::user()->role.'.assessment-setting.index')
            ->with('success', 'Assessment setting updated.');
    }

    public function destroy(AssessmentSetting $assessmentSetting)
    {
        $assessmentSetting->delete();

        return redirect()->route(Auth::user()->role.'.assessment-setting.index')
            ->with('success', 'Assessment setting deleted.');
    }
}

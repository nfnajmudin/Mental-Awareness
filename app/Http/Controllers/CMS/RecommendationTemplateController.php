<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\CMS\StoreRecommendationTemplateRequest;
use App\Http\Requests\CMS\UpdateRecommendationTemplateRequest;
use App\Models\RecommendationTemplate;
use App\Support\AssessmentOptions;
use Illuminate\Support\Facades\Auth;

class RecommendationTemplateController extends Controller
{
    public function index()
    {
        return view('CMS.recommendations.index', [
            'recommendations' => RecommendationTemplate::orderBy('category')
                ->orderBy('severity')
                ->get(),
            'categories' => AssessmentOptions::CATEGORIES,
            'severities' => AssessmentOptions::SEVERITIES,
        ]);
    }

    public function store(StoreRecommendationTemplateRequest $request)
    {
        RecommendationTemplate::create($request->validated());

        return redirect()->route(Auth::user()->role.'.recommendation-template.index')
            ->with('success', 'Recommendation created.');
    }

    public function edit(RecommendationTemplate $recommendationTemplate)
    {
        return view('CMS.recommendations.edit', [
            'recommendation' => $recommendationTemplate,
            'categories' => AssessmentOptions::CATEGORIES,
            'severities' => AssessmentOptions::SEVERITIES,
        ]);
    }

    public function update(
        UpdateRecommendationTemplateRequest $request,
        RecommendationTemplate $recommendationTemplate
    ) {
        $recommendationTemplate->update($request->validated());

        return redirect()->route(Auth::user()->role.'.recommendation-template.index')
            ->with('success', 'Recommendation updated.');
    }

    public function destroy(RecommendationTemplate $recommendationTemplate)
    {
        $recommendationTemplate->delete();

        return redirect()->route(Auth::user()->role.'.recommendation-template.index')
            ->with('success', 'Recommendation deleted.');
    }
}

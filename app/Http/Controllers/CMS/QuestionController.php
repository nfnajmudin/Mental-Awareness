<?php

namespace App\Http\Controllers\CMS;

use App\DataTables\UniversalDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\CMS\StoreQuestionRequest;
use App\Http\Requests\CMS\UpdateQuestionRequest;
use App\Models\Question;
use App\Services\CMS\QuestionService;
use App\Support\AssessmentOptions;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    protected $questionService;

    public function __construct(QuestionService $questionService)
    {
        $this->questionService = $questionService;
    }

    public function index(UniversalDataTable $dataTable)
    {
        $data = Question::getAllQuestions();
        $pageTitle = 'question';
        $columns = ['Name', 'Category', 'Remarks', 'Created by', 'Updated by', 'Action'];
        $categories = AssessmentOptions::CATEGORIES;

        return $dataTable->render('CMS.index', compact(
            'data',
            'pageTitle',
            'columns',
            'categories',
        ));
    }

    public function store(StoreQuestionRequest $request)
    {
        $userRole = Auth::user()->role;
        $this->questionService->store($request->validated());

        return redirect()->route($userRole.'.question.index')
            ->with('success', 'Successfully saved!');
    }

    public function edit(Question $question)
    {
        $pageTitle = 'question';
        $$pageTitle = $question;
        $categories = AssessmentOptions::CATEGORIES;

        return view('CMS.edit', compact(
            $pageTitle,
            'pageTitle',
            'categories'
        ));
    }

    public function update(UpdateQuestionRequest $request, Question $question)
    {
        $userRole = Auth::user()->role;
        $this->questionService->update($request->validated(), $question);

        return redirect()->route($userRole.'.question.edit', $question)
            ->with('success', 'Successfully saved!');
    }

    public function destroy(Question $question)
    {
        $userRole = Auth::user()->role;
        $this->questionService->destroy($question);

        return redirect()->route($userRole.'.question.index')
            ->with('success', 'Deleted successfully!');
    }
}

<?php

namespace App\Http\Controllers\CMS;

use App\DataTables\UniversalDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\CMS\StoreAnswerRequest;
use App\Http\Requests\CMS\UpdateAnswerRequest;
use App\Models\Answer;
use App\Models\Question;
use App\Services\CMS\AnswerService;
use Illuminate\Support\Facades\Auth;

class AnswerController extends Controller
{
    protected $answerService;

    public function __construct(AnswerService $answerService)
    {
        $this->answerService = $answerService;
    }

    public function index(UniversalDataTable $dataTable)
    {
        $data = Answer::getAllAnswers();
        $listOfQuestion = Question::getAllQuestions();
        $pageTitle = 'answer';
        $columns = ['Question', 'Name', 'Score', 'Remarks', 'Created by', 'Updated by', 'Action'];

        return $dataTable->render('CMS.index', compact(
            'data',
            'pageTitle',
            'columns',
            'listOfQuestion',
        ));
    }

    public function store(StoreAnswerRequest $request)
    {
        $userRole = Auth::user()->role;
        $this->answerService->store($request->validated());

        return redirect()->route($userRole.'.answer.index')
            ->with('success', 'Successfully saved!');
    }

    public function edit(Answer $answer)
    {
        $pageTitle = 'answer';
        $$pageTitle = $answer;
        $listOfQuestion = Question::getAllQuestions();

        return view('CMS.edit', compact(
            $pageTitle,
            'pageTitle',
            'listOfQuestion',
        ));
    }

    public function update(UpdateAnswerRequest $request, Answer $answer)
    {
        $userRole = Auth::user()->role;
        $this->answerService->update($request->validated(), $answer);

        return redirect()->route($userRole.'.answer.edit', $answer)
            ->with('success', 'Successfully saved!');
    }

    public function destroy(Answer $answer)
    {
        $userRole = Auth::user()->role;
        $this->answerService->destroy($answer);

        return redirect()->route($userRole.'.answer.index')
            ->with('success', 'Deleted successfully!');
    }
}

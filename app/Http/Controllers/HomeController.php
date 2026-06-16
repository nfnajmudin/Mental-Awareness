<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Recommendation;
use App\Models\Response;
use App\Models\Summary;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user()->id;
        $listOfAnswer = Answer::with('question')
            ->get()
            ->sortBy([
                ['question.category', 'asc'],
                ['question_id', 'asc'],
                ['score', 'asc'],
            ]);
        $summary = Summary::where('user_id', $user)->first();

        return view('home', compact(
            'listOfAnswer',
            'summary'
        ));
    }

    public function answerAgain()
    {
        $user = Auth::user()->id;

        Recommendation::where('user_id', $user)->delete();
        Response::where('user_id', $user)->delete();
        Summary::where('user_id', $user)->delete();

        return redirect()->route(Auth::user()->role.'.dashboard')
            ->with('success', 'You can now complete the assessment again.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\{
    Http\Request,
    Support\Facades\Auth,
};
use App\{
    Models\Question,
    Models\Answer,
    Models\Recommendation,
    Models\Summary,
    Models\Response,
};

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user()->id;
        $listOfAnswer = Answer::with('question')->get();
        $recommendations = Recommendation::getRecommendationPerUser($user);
        $recomCheck = Recommendation::recommendationCheck($user);
        $summary = Summary::getSummary($user)->get();
    
        return view('home', compact(
            'listOfAnswer',
            'recommendations',
            'recomCheck',
            'summary'
        ));
    }
    public function answerAgain()
    {
        $user = Auth::user()->id;
        
            Response::where('user_id', $user)->delete(); // Delete all responses for the user
            Recommendation::where('user_id', $user)->delete(); // Delete all recommendations for the user
            Summary::where('user_id', $user)->delete(); // Delete all summaries for the user
        

        $listOfAnswer = Answer::with('question')->get();
        $recommendations = Recommendation::getRecommendationPerUser($user);
        $recomCheck = Recommendation::recommendationCheck($user);
        $summary = Summary::getSummary($user)->get();
    
        return view('home', compact(
            'listOfAnswer',
            'recommendations',
            'recomCheck',
            'summary'
        ));
    
}
}

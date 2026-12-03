<?php

namespace App\Http\Controllers;

use App\Models\AnswerApplication;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AnswerApplicationController extends Controller
{

    public function create(Application $application)
    {
        /** @var User|null $user */
        $user = Auth::user();    

        if (! Gate::allows('answer-application', $user)) {
            abort(403);
        }

        return view('answers.create', compact('application'));
    }

    public function store(Application $application, Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();    

        if (! Gate::allows('answer-application', $user)) {
            abort(403);
        }
        
        $request->validate(['body' => 'required']);

        AnswerApplication::create([
            'application_id' => $application->id,
            'body' => $request->body
        ]);

        return redirect()->back()->with('success', 'Ответ на заявку успешно отправлена');
    }
}

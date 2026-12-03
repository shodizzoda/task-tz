<?php

namespace App\Http\Controllers;

use App\Models\AnswerApplication;
use App\Models\Application;
use Illuminate\Http\Request;

class AnswerApplicationController extends Controller
{
    public function create(Application $application)
    {
        return view('answers.create', compact('application'));

    }

    public function store(Application $application, Request $request)
    {
        $request->validate(['body' => 'required']);
        
        AnswerApplication::create([
            'application_id' => $application->id,
            'body' => $request->body
        ]);
        
        return redirect()->back()->with('success', 'Ответ на заявку успешно отправлена');
    }

}

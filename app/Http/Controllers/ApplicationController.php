<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationStoreRequest;
use App\Jobs\SendEmailJob;
use App\Mail\ApplicationCreated;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ViewErrorBag;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var User|null $user */
        $user = Auth::user();

        $applications = $user->applications()->latest()->paginate(10);
        return view('applications.index', compact('applications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ApplicationStoreRequest $request)
    {

        if ($this->checkDate()) {
            return redirect()->back()->with('error', 'Вы можете оставить заявку только один раз в день');
        }

        if ($request->hasFile('file')) {
            $name = $request->file('file')->getClientOriginalName();
            $path = $request->file('file')->storeAs('files', $name, 'public');
        }

        $application = Application::create([
            'user_id' => Auth::user()->id,
            'subject' => $request->subject,
            'message' => $request->message,
            'file_url' => $path ?? null,
        ]);

        dispatch(new SendEmailJob($application));

        return redirect()->back();
    }

    public function checkDate()
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (!$latestApplication = $user
            ->applications()
            ->latest()
            ->first()) {
            return false;
        }

        $latestApplication = $user
            ->applications()
            ->latest()
            ->first();
        $lastAppDate = Carbon::parse($latestApplication->created_at)->format('Y:m:d');
        $today = Carbon::now()->format('Y:m:d');
        

        if ($lastAppDate == $today) {
            return true;
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

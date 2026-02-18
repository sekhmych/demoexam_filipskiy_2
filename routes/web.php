<?php

use App\Models\Application;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $courses = Course::all();
    $applications = Application::all();

    $reviews = [];
    foreach($applications as $application) {
        if($application->review != '') {
            $reviews[] = [
                'title' => $application->course->title,
                'user' => $application->user->email,
                'review' => $application->review,
            ];
        }
    }

    return view('index', [
        'courses' => $courses,
        'reviews' => $reviews,
    ]);
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::post('/register', function (Request $request) {

    $validated = $request->validate([
        'login' => ['required', 'unique:users', 'regex:/[A-Za-z0-9]{6,}/', 'min:6'],
        'password' => ['required', 'confirmed', 'min:8'],
        'fio' => ['required', 'regex:/[А-Яа-я]{2,25}\s[А-Яа-я]{2,25}\s[А-Яа-я]{2,25}/u'],
        'phone' => ['required', 'unique:users', 'regex:/8[0-9]{10}/'],
        'email' => ['required', 'unique:users', 'email'],
    ]);

    $user = User::create([
        'login' => $validated['login'],
        'password' => ($validated['password']),
        'fio' => $validated['fio'],
        'phone' => $validated['phone'],
        'email' => $validated['email'],
        'role' => 'user',
    ]);
    Auth::login($user);

    return redirect('/');

    return view('auth.register');
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::post('/login', function (Request $request) {
    $validated = $request->validate([
        'login' => ['required', 'regex:/[A-Za-z0-9]{5,}/', 'min:5'],
        'password' => ['required', 'min:8'],
    ]);

    if(!Auth::attempt($validated, true)) {
        return back();
    }

    return redirect('/');
});

Route::get('/logout', function () {
    Auth::logout();
    return redirect('/');
});

Route::get('/applications', function () {
    $applications = \Illuminate\Support\Facades\Auth::user()->applications()->get();
    return view('applications.index', ['applications' => $applications]);
})->middleware('auth');

Route::get('/applications/create', function () {
    $courses = \App\Models\Course::all();
    return view('applications.create', ['courses' => $courses]);
})->middleware('auth');

Route::post('/applications/create', function (Request $request) {
    $validated = $request->validate([
        'course' => ['required', 'integer', 'exists:courses,id'],
        'start_at'=> ['required', 'date', 'after:today'],
        'payment_type' => ['required'],
    ]);

    $application = Application::create([
        'course_id' => $validated['course'],
        'user_id' => \Illuminate\Support\Facades\Auth::id(),
        'start_at' => $validated['start_at'],
        'payment_type' => $validated['payment_type'],
        'status' => 'new',
    ]);

    return redirect('/applications');

})->middleware('auth');

Route::post('/applications/{application}/review', function (Application $application, Request $request) {
    $validated = $request->validate([
        'review' => ['required', 'string', 'min:4', 'max:255'],
    ]);

    $application->review = $validated['review'];
    $application->save();
    return redirect('/applications');
})->middleware('auth');


Route::get('/admin-panel', function (Request $request) {
    if (\Illuminate\Support\Facades\Auth::user()->role != "admin") {
        return redirect('/');
    }

    $applications = Application::query();

    if($request->has('hiddenDenied')) {
        $applications->where('status', '!=', 'decline');
    }

    if($request->has('hiddenDone')) {
        $applications->where('status', '!=', 'done');
    }

    return view('admin-panel.index', ['applications' => $applications->paginate(5)]);

})->middleware('auth');

Route::get('/applications/{application}/update', function (Application $application, Request $request) {
    if(!$request->user()->role == 'admin') {
        return redirect('/applications');
    }

    $validated = $request->validate([
        'status' => ['required', 'in:processing,done,decline'],
    ]);

    $application->status = $validated['status'];
    $application->save();

    return redirect('/admin-panel');
});

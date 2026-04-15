<?php

use App\Models\About;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

Route::get('/', function () {
    return view('welcome', [
        'about' => About::first(),
        'skills' => Skill::all(),
        'experiences' => Experience::latest()->get(),
        'projects' => Project::latest()->get(),
        'contacts' => Contact::latest()->get(),
    ]);
});

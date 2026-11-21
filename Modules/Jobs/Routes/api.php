<?php

use Illuminate\Support\Facades\Route;

// Public jobs routes
Route::get('/jobs', 'Api\JobController@index');
Route::get('/jobs/filters', 'Api\JobController@filters');
Route::get('/jobs/{id}', 'Api\JobController@show');
Route::get('/jobs/{id}/similar', 'Api\JobController@similar');
Route::post('/jobs/{id}/apply', 'Api\JobController@apply');

// Public companies routes
Route::get('/companies', 'Api\CompanyController@index');
Route::get('/companies/{slug}', 'Api\CompanyController@show');

// Candidate authenticated routes
Route::middleware('auth:sanctum')->prefix('candidate')->group(function () {
    // Applied jobs
    Route::get('/applications', 'Api\CandidateApplicationController@index');
    Route::get('/applications/count', 'Api\CandidateApplicationController@count');
    Route::get('/applications/shortlisted', 'Api\CandidateApplicationController@shortlisted');
    Route::get('/applications/{id}', 'Api\CandidateApplicationController@show');

    // Saved jobs
    Route::get('/saved-jobs', 'Api\SavedJobController@index');
    Route::get('/saved-jobs/count', 'Api\SavedJobController@count');
    Route::post('/saved-jobs/{jobId}', 'Api\SavedJobController@store');
    Route::delete('/saved-jobs/{jobId}', 'Api\SavedJobController@destroy');
    Route::post('/saved-jobs/{jobId}/toggle', 'Api\SavedJobController@toggle');
    Route::get('/saved-jobs/{jobId}/check', 'Api\SavedJobController@check');
});

// Employer authenticated routes
Route::middleware('auth:sanctum')->group(function () {
    // Company profile management
    Route::get('/company', 'Api\CompanyController@myCompany');
    Route::post('/company', 'Api\CompanyController@store');
    Route::put('/company', 'Api\CompanyController@update');
    Route::post('/company/logo', 'Api\CompanyController@uploadLogo');

    // Employer job management
    Route::get('/employer/jobs', 'Api\EmployerJobController@index');
    Route::post('/employer/jobs', 'Api\EmployerJobController@store');
    Route::get('/employer/jobs/{id}', 'Api\EmployerJobController@show');
    Route::put('/employer/jobs/{id}', 'Api\EmployerJobController@update');
    Route::delete('/employer/jobs/{id}', 'Api\EmployerJobController@destroy');

    // Employer applicant management
    Route::get('/employer/applicants', 'Api\EmployerApplicantController@index');
    Route::get('/employer/applicants/counts', 'Api\EmployerApplicantController@counts');
    Route::get('/employer/applicants/shortlisted', 'Api\EmployerApplicantController@shortlisted');
    Route::post('/employer/applicants/bulk-shortlist', 'Api\EmployerApplicantController@bulkShortlist');
    Route::get('/employer/applicants/{id}', 'Api\EmployerApplicantController@show');
    Route::post('/employer/applicants/{id}/status', 'Api\EmployerApplicantController@updateStatus');
    Route::post('/employer/applicants/{id}/shortlist', 'Api\EmployerApplicantController@shortlist');
    Route::delete('/employer/applicants/{id}/shortlist', 'Api\EmployerApplicantController@removeShortlist');
    Route::delete('/employer/applicants/{id}', 'Api\EmployerApplicantController@destroy');
});

<?php

use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

require __DIR__ . '/auth.php';

Route::middleware('auth')->prefix('app')->group(function () {
    //profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //invitations
    Route::get('/invitations', [InvitationController::class, 'invitation'])->name('team.invite.invitation');

    //teams
    Route::get('/teams', [TeamController::class, 'index'])->name('team');
    Route::post('/teams', [TeamController::class, 'store'])->name('team.store');
    Route::get('teams/{team:slug}/members', [TeamController::class, 'members'])->name('team.members');
    Route::get('teams/{team:slug}/invitations', [TeamController::class, 'invitations'])->name('team.invitations');
    Route::get('teams/{team:slug}/settings', [TeamController::class, 'settings'])->name('team.settings');
    Route::get('/teams/{team:slug}', [TeamController::class, 'show'])->name('team.show');
    Route::patch('/teams/{team:slug}', [TeamController::class, 'update'])->name('team.update');
    Route::delete('/teams/{team:slug}', [TeamController::class, 'destroy'])->name('team.destroy');


    // invitation routes inside team routes
    Route::get('teams/{team:slug}/my-invites', [InvitationController::class, 'index'])->name('team.invite.index');
    Route::get('teams/{team:slug}/invites', [InvitationController::class, 'acceptSuccess'])->name('team.invite.accept-success');
    Route::get('/teams/{team:slug}/invite', [InvitationController::class, 'create'])->name('team.invite.create');
    Route::post('/teams/{team:slug}/invite', [InvitationController::class, 'store'])->name('team.invite.store');
    Route::post('/teams/{team:slug}/{invitation:token}/accept', [InvitationController::class, 'accept'])->name('team.invite.accept');
    Route::delete('/teams/{team:slug}/invite', [InvitationController::class, 'destroy'])->name('team.invite.destroy');

    //project routes inside team routes
    Route::get('/teams/{team:slug}/projects', [ProjectController::class, 'index'])->name('team.projects');
    Route::get('/teams/{team:slug}/projects/{project:slug}/tasks', [ProjectController::class, 'tasks'])->name('team.project.tasks');
    Route::get('/teams/{team:slug}/projects/create', [ProjectController::class, 'create'])->name('project.create');
    Route::get('/teams/{team:slug}/projects/{project:slug}', [ProjectController::class, 'show'])->name('project.show');
    Route::post('/teams/{team:slug}/projects', [ProjectController::class, 'store'])->name('project.store');
    Route::patch('/teams/{team:slug}/projects/{project:slug}', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/teams/{team:slug}/projects/{project:slug}', [ProjectController::class, 'destroy'])->name('project.destroy');

    //task routes 
    Route::get('/team/{team:slug}/projects/{project:slug}/task', [TaskController::class, 'index'])->name('task.index');
    Route::get('/team/{team:slug}/projects/{project:slug}/task/create', [TaskController::class, 'create'])->name('task.create');
    Route::post('/team/{team:slug}/projects/{project:slug}/task', [TaskController::class, 'store'])->name('task.store');
    Route::patch('/team/{team:slug}/projects/{project:slug}/task/update', [TaskController::class, 'update'])->name('task.update');
    Route::patch('/team/{team:slug}/projects/{project:slug}/task/{task:slug}/todo', [TaskController::class, 'updateTodo'])->name('task.update.todo');
    Route::patch('/team/{team:slug}/projects/{project:slug}/task/{task:slug}/in_progress', [TaskController::class, 'updateInProgress'])->name('task.update.in_progress');
    Route::patch('/team/{team:slug}/projects/{project:slug}/task/{task:slug}/done', [TaskController::class, 'updateDone'])->name('task.update.done');
    Route::patch('/team/{team:slug}/projects/{project:slug}/task/assign', [TaskController::class, 'updateAssign'])->name('task.update.assign');
    Route::delete('/team/{team:slug}/projects/{project:slug}/task', [TaskController::class, 'destroy'])->name('task.destroy');

    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
});

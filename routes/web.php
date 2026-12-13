<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CallController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\CoopSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ThreadController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/terminos', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/normas', [LegalController::class, 'guidelines'])->name('legal.guidelines');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/registro', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1');

    Route::get('/entrar', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/entrar', [AuthenticatedSessionController::class, 'store']);

    Route::get('/olvide-contrasena', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/olvide-contrasena', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/restablecer-contrasena/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/restablecer-contrasena', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/salir', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/inicio', DashboardController::class)->name('dashboard');
    Route::get('/buscar', SearchController::class)->name('search');

    Route::get('/juegos', [GameController::class, 'index'])->name('games.index');
    Route::get('/juegos/ranking', [GameController::class, 'ranking'])->name('games.ranking');
    Route::get('/juegos/{game}', [GameController::class, 'show'])->name('games.show');

    Route::get('/jugadores', [ProfileController::class, 'index'])->name('players.index');
    Route::get('/u/{user}', [ProfileController::class, 'show'])->name('profiles.show');
    Route::get('/perfil/editar', [ProfileController::class, 'edit'])->name('profiles.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profiles.update');
    Route::put('/perfil/contrasena', [ProfileController::class, 'updatePassword'])->name('profiles.password');

    Route::get('/amistades', [FriendController::class, 'index'])->name('friends.index');
    Route::patch('/amistades/{friendship}/aceptar', [FriendController::class, 'accept'])->name('friends.accept');
    Route::delete('/amistades/{friendship}', [FriendController::class, 'destroy'])->name('friends.destroy');
    Route::post('/amistades/{user}', [FriendController::class, 'store'])->name('friends.store');

    Route::get('/mensajes', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/mensajes/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::get('/mensajes/{user}/feed', [MessageController::class, 'feed'])->name('messages.feed');
    Route::post('/mensajes/{user}', [MessageController::class, 'store'])->name('messages.store');

    Route::get('/llamadas', [CallController::class, 'index'])->name('calls.index');
    Route::get('/llamadas/entrante', [CallController::class, 'incoming'])->name('calls.incoming');
    Route::get('/llamadas/{call}/estado', [CallController::class, 'status'])->name('calls.status');
    Route::get('/llamadas/{call}', [CallController::class, 'show'])->name('calls.show');
    Route::post('/llamadas/{call}/rechazar', [CallController::class, 'decline'])->name('calls.decline');
    Route::post('/llamadas/{call}/finalizar', [CallController::class, 'end'])->name('calls.end');
    Route::post('/llamadas/{friend}', [CallController::class, 'store'])->name('calls.store');

    Route::get('/comunidades', [CommunityController::class, 'index'])->name('communities.index');
    Route::get('/comunidades/crear', [CommunityController::class, 'create'])->name('communities.create');
    Route::post('/comunidades', [CommunityController::class, 'store'])->name('communities.store');
    Route::get('/comunidades/{community}', [CommunityController::class, 'show'])->name('communities.show');
    Route::get('/comunidades/{community}/editar', [CommunityController::class, 'edit'])->name('communities.edit');
    Route::patch('/comunidades/{community}', [CommunityController::class, 'update'])->name('communities.update');
    Route::delete('/comunidades/{community}', [CommunityController::class, 'destroy'])->name('communities.destroy');
    Route::post('/comunidades/{community}/unirse', [CommunityController::class, 'join'])->name('communities.join');
    Route::delete('/comunidades/{community}/salir', [CommunityController::class, 'leave'])->name('communities.leave');
    Route::patch('/comunidades/{community}/solicitudes/{membership}', [CommunityController::class, 'approveMembership'])->name('communities.requests.approve');
    Route::delete('/comunidades/{community}/solicitudes/{membership}', [CommunityController::class, 'rejectMembership'])->name('communities.requests.reject');
    Route::delete('/comunidades/{community}/miembros/{membership}', [CommunityController::class, 'removeMember'])->name('communities.members.remove');
    Route::patch('/comunidades/{community}/miembros/{membership}/moderador', [CommunityController::class, 'toggleModerator'])->name('communities.members.moderator');

    Route::get('/comunidades/{community}/temas/crear', [ThreadController::class, 'create'])->name('threads.create');
    Route::post('/comunidades/{community}/temas', [ThreadController::class, 'store'])->name('threads.store');
    Route::get('/temas/{thread}', [ThreadController::class, 'show'])->name('threads.show');
    Route::get('/temas/{thread}/editar', [ThreadController::class, 'edit'])->name('threads.edit');
    Route::patch('/temas/{thread}', [ThreadController::class, 'update'])->name('threads.update');
    Route::delete('/temas/{thread}', [ThreadController::class, 'destroy'])->name('threads.destroy');
    Route::post('/temas/{thread}/reaccionar', [ThreadController::class, 'toggleLike'])->name('threads.like');
    Route::patch('/temas/{thread}/fijar', [ThreadController::class, 'pin'])->name('threads.pin');
    Route::patch('/temas/{thread}/bloquear', [ThreadController::class, 'lock'])->name('threads.lock');
    Route::post('/temas/{thread}/respuestas', [ReplyController::class, 'store'])->name('replies.store');
    Route::patch('/temas/{thread}/respuestas/{reply}/solucion', [ReplyController::class, 'markSolution'])->name('replies.solution');
    Route::delete('/temas/{thread}/respuestas/{reply}', [ReplyController::class, 'destroy'])->name('replies.destroy');

    Route::get('/partidas', [CoopSessionController::class, 'index'])->name('sessions.index');
    Route::get('/partidas/crear', [CoopSessionController::class, 'create'])->name('sessions.create');
    Route::post('/partidas', [CoopSessionController::class, 'store'])->name('sessions.store');
    Route::get('/partidas/{session}', [CoopSessionController::class, 'show'])->name('sessions.show');
    Route::post('/partidas/{session}/unirse', [CoopSessionController::class, 'join'])->name('sessions.join');
    Route::delete('/partidas/{session}/salir', [CoopSessionController::class, 'leave'])->name('sessions.leave');
    Route::post('/partidas/{session}/cancelar', [CoopSessionController::class, 'cancel'])->name('sessions.cancel');
    Route::get('/partidas/{session}/voz', [CoopSessionController::class, 'voice'])->name('sessions.voice');

    Route::get('/notificaciones', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notificaciones/leer-todas', [NotificationController::class, 'markAll'])->name('notifications.read-all');

    Route::post('/denunciar', [ReportController::class, 'store'])->name('reports.store');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::get('/juegos', [AdminGameController::class, 'index'])->name('games.index');
        Route::get('/juegos/crear', [AdminGameController::class, 'create'])->name('games.create');
        Route::post('/juegos', [AdminGameController::class, 'store'])->name('games.store');
        Route::get('/juegos/{game}/editar', [AdminGameController::class, 'edit'])->name('games.edit');
        Route::patch('/juegos/{game}', [AdminGameController::class, 'update'])->name('games.update');
        Route::delete('/juegos/{game}', [AdminGameController::class, 'destroy'])->name('games.destroy');
        Route::get('/denuncias', [AdminReportController::class, 'index'])->name('reports.index');
        Route::patch('/denuncias/{report}', [AdminReportController::class, 'update'])->name('reports.update');
    });
});

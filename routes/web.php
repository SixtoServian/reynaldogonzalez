<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdminActivityController;
use App\Http\Controllers\AdminAdvertisementController;
use App\Http\Controllers\AdminAuditLogController;
use App\Http\Controllers\AdminContactSettingsController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminHeroSettingsController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminMatchController;
use App\Http\Controllers\AdminPasswordController;
use App\Http\Controllers\AdminPlayerController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\AdminSocialLinkController;
use App\Http\Controllers\AdminTeamController;
use App\Http\Controllers\AdminTeamPlayerController;
use App\Http\Controllers\AdminTournamentController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\ClubPostController;
use App\Http\Controllers\ClubTeamStatsController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// El prototipo anterior usaba archivos .html; la app Laravel mantiene las rutas
// nuevas y redirige las URLs históricas para no romper enlaces o pestañas abiertas.
Route::permanentRedirect('/index.html', '/');
Route::permanentRedirect('/prototipo.html', '/');
Route::permanentRedirect('/diagnostico.html', '/');
Route::permanentRedirect('/club.html', '/club');
Route::permanentRedirect('/actividades.html', '/actividades');
Route::permanentRedirect('/eventos.html', '/eventos');
Route::permanentRedirect('/admin.html', '/logincampus');
Route::get('/actividades', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/eventos', [EventController::class, 'index'])->name('events.index');
Route::get('/club', [ClubController::class, 'index'])->name('club.index');
Route::get('/club/actualidad', [ClubPostController::class, 'index'])->name('club.posts.index');
Route::get('/club/estadisticas/{team}', [ClubTeamStatsController::class, 'show'])->name('club.team-stats.show');

Route::get('/logincampus', [AdminLoginController::class, 'create'])->name('login');
Route::post('/logincampus', [AdminLoginController::class, 'store'])
    ->middleware('throttle:admin-login');
Route::post('/admin/logout', [AdminLoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin.active', 'admin.password'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::get('/auditoria', [AdminAuditLogController::class, 'index'])->name('audit.index');

        Route::get('/password', [AdminPasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [AdminPasswordController::class, 'update'])->name('password.update');

        Route::get('/actividades', [AdminActivityController::class, 'index'])->name('activities.index');
        Route::get('/actividades/crear', [AdminActivityController::class, 'create'])->name('activities.create');
        Route::post('/actividades', [AdminActivityController::class, 'store'])->name('activities.store');
        Route::get('/actividades/{activity}/editar', [AdminActivityController::class, 'edit'])->name('activities.edit');
        Route::put('/actividades/{activity}', [AdminActivityController::class, 'update'])->name('activities.update');
        Route::patch('/actividades/{activity}/estado', [AdminActivityController::class, 'toggleStatus'])->name('activities.toggle');

        Route::get('/eventos', [AdminEventController::class, 'index'])->name('events.index');
        Route::get('/eventos/crear', [AdminEventController::class, 'create'])->name('events.create');
        Route::post('/eventos', [AdminEventController::class, 'store'])->name('events.store');
        Route::get('/eventos/{event}/editar', [AdminEventController::class, 'edit'])->name('events.edit');
        Route::put('/eventos/{event}', [AdminEventController::class, 'update'])->name('events.update');
        Route::patch('/eventos/{event}/estado', [AdminEventController::class, 'toggleStatus'])->name('events.toggle');

        Route::get('/equipos', [AdminTeamController::class, 'index'])->name('teams.index');
        Route::get('/equipos/crear', [AdminTeamController::class, 'create'])->name('teams.create');
        Route::post('/equipos', [AdminTeamController::class, 'store'])->name('teams.store');
        Route::get('/equipos/{team}/editar', [AdminTeamController::class, 'edit'])->name('teams.edit');
        Route::put('/equipos/{team}', [AdminTeamController::class, 'update'])->name('teams.update');
        Route::patch('/equipos/{team}/estado', [AdminTeamController::class, 'toggleStatus'])->name('teams.toggle');

        Route::get('/equipos/{team}/jugadores', [AdminTeamPlayerController::class, 'index'])->name('teams.players.index');
        Route::get('/equipos/{team}/jugadores/crear', [AdminTeamPlayerController::class, 'create'])->name('teams.players.create');
        Route::post('/equipos/{team}/jugadores', [AdminTeamPlayerController::class, 'store'])->name('teams.players.store');
        Route::get('/equipos/{team}/jugadores/{teamPlayer}/editar', [AdminTeamPlayerController::class, 'edit'])->name('teams.players.edit');
        Route::put('/equipos/{team}/jugadores/{teamPlayer}', [AdminTeamPlayerController::class, 'update'])->name('teams.players.update');
        Route::patch('/equipos/{team}/jugadores/{teamPlayer}/estado', [AdminTeamPlayerController::class, 'toggleStatus'])->name('teams.players.toggle');

        Route::get('/actualidad', [AdminPostController::class, 'index'])->name('posts.index');
        Route::get('/actualidad/crear', [AdminPostController::class, 'create'])->name('posts.create');
        Route::post('/actualidad', [AdminPostController::class, 'store'])->name('posts.store');
        Route::get('/actualidad/{post}/editar', [AdminPostController::class, 'edit'])->name('posts.edit');
        Route::put('/actualidad/{post}', [AdminPostController::class, 'update'])->name('posts.update');
        Route::patch('/actualidad/{post}/estado', [AdminPostController::class, 'toggleStatus'])->name('posts.toggle');

        Route::get('/jugadores', [AdminPlayerController::class, 'index'])->name('players.index');
        Route::get('/jugadores/crear', [AdminPlayerController::class, 'create'])->name('players.create');
        Route::post('/jugadores', [AdminPlayerController::class, 'store'])->name('players.store');
        Route::get('/jugadores/{player}/editar', [AdminPlayerController::class, 'edit'])->name('players.edit');
        Route::put('/jugadores/{player}', [AdminPlayerController::class, 'update'])->name('players.update');

        Route::get('/campeonatos', [AdminTournamentController::class, 'index'])->name('tournaments.index');
        Route::get('/campeonatos/crear', [AdminTournamentController::class, 'create'])->name('tournaments.create');
        Route::post('/campeonatos', [AdminTournamentController::class, 'store'])->name('tournaments.store');
        Route::get('/campeonatos/{tournament}/editar', [AdminTournamentController::class, 'edit'])->name('tournaments.edit');
        Route::put('/campeonatos/{tournament}', [AdminTournamentController::class, 'update'])->name('tournaments.update');

        Route::get('/partidos', [AdminMatchController::class, 'index'])->name('matches.index');
        Route::get('/partidos/crear', [AdminMatchController::class, 'create'])->name('matches.create');
        Route::post('/partidos', [AdminMatchController::class, 'store'])->name('matches.store');
        Route::get('/partidos/{matchGame}/editar', [AdminMatchController::class, 'edit'])->name('matches.edit');
        Route::put('/partidos/{matchGame}', [AdminMatchController::class, 'update'])->name('matches.update');
        Route::patch('/partidos/{matchGame}/baja', [AdminMatchController::class, 'toggleCancelled'])->name('matches.toggle');

        Route::get('/publicidades', [AdminAdvertisementController::class, 'index'])->name('advertisements.index');
        Route::get('/publicidades/crear', [AdminAdvertisementController::class, 'create'])->name('advertisements.create');
        Route::post('/publicidades', [AdminAdvertisementController::class, 'store'])->name('advertisements.store');
        Route::get('/publicidades/{advertisement}/editar', [AdminAdvertisementController::class, 'edit'])->name('advertisements.edit');
        Route::put('/publicidades/{advertisement}', [AdminAdvertisementController::class, 'update'])->name('advertisements.update');
        Route::patch('/publicidades/{advertisement}/estado', [AdminAdvertisementController::class, 'toggleStatus'])->name('advertisements.toggle');

        Route::get('/hero', [AdminHeroSettingsController::class, 'edit'])->name('hero.edit');
        Route::put('/hero', [AdminHeroSettingsController::class, 'update'])->name('hero.update');

        Route::get('/contacto', [AdminContactSettingsController::class, 'edit'])->name('contact.edit');
        Route::put('/contacto', [AdminContactSettingsController::class, 'update'])->name('contact.update');

        Route::get('/redes', [AdminSocialLinkController::class, 'index'])->name('social-links.index');
        Route::get('/redes/crear', [AdminSocialLinkController::class, 'create'])->name('social-links.create');
        Route::post('/redes', [AdminSocialLinkController::class, 'store'])->name('social-links.store');
        Route::get('/redes/{socialLink}/editar', [AdminSocialLinkController::class, 'edit'])->name('social-links.edit');
        Route::put('/redes/{socialLink}', [AdminSocialLinkController::class, 'update'])->name('social-links.update');
        Route::patch('/redes/{socialLink}/estado', [AdminSocialLinkController::class, 'toggleStatus'])->name('social-links.toggle');
    });

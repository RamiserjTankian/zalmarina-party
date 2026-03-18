<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DjController;
use App\Http\Controllers\EmailTrackingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestListCheckInController;
use App\Http\Controllers\GuestListController;
use App\Http\Controllers\GuestListInviteController;
use App\Http\Controllers\GuestListRegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadCaptureController;
use App\Http\Controllers\MercadoPagoOAuthController;
use App\Http\Controllers\MercadoPagoWebhookController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\TicketAttendeeController;
use App\Http\Controllers\TicketCheckInController;
use App\Http\Controllers\TicketCheckoutController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/djs', [DjController::class, 'index'])->name('djs.index');
Route::get('/djs/{dj}', [DjController::class, 'show'])->name('djs.show');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/videos/{video}', [VideoController::class, 'show'])->name('videos.show');

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');

Route::post('/reservaciones', [HomeController::class, 'storeReservation'])->name('reservations.store');
Route::post('/guest-list/landing/register', [HomeController::class, 'storeLandingGuestList'])
    ->name('guestlist.landing.store');

Route::post('/guest-list', [GuestListController::class, 'store'])->name('guestlist.store');
Route::get('/guest-list/register/{token}', [GuestListRegisterController::class, 'show'])->name('guestlist.register');
Route::post('/guest-list/register/{token}', [GuestListRegisterController::class, 'store'])->name('guestlist.register.store');
Route::get('/guest-list/register/{token}/success', [GuestListRegisterController::class, 'success'])->name('guestlist.register.success');
Route::get('/guest-list/register/{token}/thank-you', [GuestListRegisterController::class, 'thankyou'])->name('guestlist.register.thankyou');
Route::get('/guest-list/invite/{token}', [GuestListInviteController::class, 'show'])->name('guestlist.invite.show');
Route::post('/guest-list/invite/{token}', [GuestListInviteController::class, 'confirm'])->name('guestlist.invite.confirm');

Route::get('/guest-list/check-in/{token}', [GuestListCheckInController::class, 'show'])
    ->middleware('signed')
    ->name('guestlist.checkin.show');
Route::post('/guest-list/check-in/{token}', [GuestListCheckInController::class, 'confirm'])
    ->middleware('signed')
    ->name('guestlist.checkin.confirm');
Route::get('/guest-list/check-in/{token}/qr', [GuestListCheckInController::class, 'qr'])->name('guestlist.checkin.qr');

Route::get('/tickets/{event}', [TicketCheckoutController::class, 'show'])->name('tickets.checkout.show');
Route::post('/tickets/{event}/checkout', [TicketCheckoutController::class, 'checkout'])->name('tickets.checkout.store');
Route::get('/tickets/manage/{order}', [TicketCheckoutController::class, 'manage'])
    ->middleware('signed')
    ->name('tickets.manage');
Route::get('/tickets/orders/{order}/success', [TicketCheckoutController::class, 'success'])->name('tickets.success');
Route::get('/tickets/orders/{order}/pending', [TicketCheckoutController::class, 'pending'])->name('tickets.pending');
Route::post('/tickets/orders/{order}/retry', [TicketCheckoutController::class, 'retryPayment'])->name('tickets.retry');
Route::get('/tickets/orders/{order}/failure', [TicketCheckoutController::class, 'failure'])->name('tickets.failure');
Route::post('/tickets/orders/{order}/attendees', [TicketAttendeeController::class, 'store'])->name('tickets.attendees.store');

Route::get('/tickets/check-in/{token}', [TicketCheckInController::class, 'show'])
    ->middleware('signed')
    ->name('tickets.checkin.show');
Route::post('/tickets/check-in/{token}', [TicketCheckInController::class, 'confirm'])
    ->middleware('signed')
    ->name('tickets.checkin.confirm');
Route::get('/tickets/check-in/{token}/qr', [TicketCheckInController::class, 'qr'])->name('tickets.checkin.qr');
Route::get('/tickets/check-in/{token}/pdf', [TicketCheckInController::class, 'pdf'])->name('tickets.checkin.pdf');

Route::get('/mi-cuenta/acceso', [CustomerAuthController::class, 'showLogin'])->name('customers.login');
Route::post('/mi-cuenta/acceso', [CustomerAuthController::class, 'login'])->name('customers.login.store');
Route::post('/mi-cuenta/logout', [CustomerAuthController::class, 'logout'])->name('customers.logout');
Route::get('/mi-cuenta', [CustomerController::class, 'portal'])
    ->middleware('customer.auth')
    ->name('customers.portal');

Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::post('/leads/capture', [LeadCaptureController::class, 'capture'])->name('leads.capture');
Route::match(['get', 'post'], '/unsubscribe', [LeadCaptureController::class, 'unsubscribe'])->name('customer.unsubscribe');

Route::post('/analytics/collect', [AnalyticsController::class, 'collect'])->name('analytics.collect');
Route::get('/email/track/open/{token}', [EmailTrackingController::class, 'trackOpen'])->name('email.track.open');
Route::get('/email/track/click/{token}', [EmailTrackingController::class, 'trackClick'])->name('email.track.click');
Route::post('/webhooks/mailtrap/events', [EmailTrackingController::class, 'mailtrapWebhook'])->name('webhooks.mailtrap.events');
Route::post('/webhooks/mercadopago', [MercadoPagoWebhookController::class, 'handle'])->name('webhooks.mercadopago');
Route::post('/webhooks/stripe', [StripeWebhookController::class, 'handle'])->name('webhooks.stripe');

Route::middleware('auth')->prefix('admin/integrations/mercadopago')->group(function (): void {
    Route::get('/connect', [MercadoPagoOAuthController::class, 'redirect'])->name('mercadopago.oauth.redirect');
    Route::get('/callback', [MercadoPagoOAuthController::class, 'callback'])->name('mercadopago.oauth.callback');
});

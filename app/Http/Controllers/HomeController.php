<?php

namespace App\Http\Controllers;

use App\Jobs\SendEventConfirmationJob;
use App\Jobs\SendWelcomeEmailJob;
use App\Models\Customer;
use App\Models\Event;
use App\Models\GuestListEntry;
use App\Models\GuestListInviteLink;
use App\Models\Rp;
use App\Services\InstagramProfileService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class HomeController extends Controller
{
    public function index(InstagramProfileService $instagramProfileService): View
    {
        $featuredEvent = Event::query()
            ->with(['djs', 'location', 'ticketProducts' => fn ($q) => $q->active()])
            ->where('is_featured', true)
            ->orderByDesc('priority')
            ->orderByDesc('starts_at')
            ->orderByDesc('created_at')
            ->first()
            ?? Event::query()
                ->with(['djs', 'location', 'ticketProducts' => fn ($q) => $q->active()])
                ->orderByDesc('starts_at')
                ->orderByDesc('created_at')
                ->first();

        $landingInviteLink = $featuredEvent
            ? $this->resolveLandingInviteLink($featuredEvent)
            : null;

        $instagramHandle = $this->resolveInstagramHandle();
        $instagramProfile = $instagramHandle
            ? $instagramProfileService->getProfile($instagramHandle)
            : null;
        $instagramEmbedUrl = data_get($instagramProfile, 'media.0.post_url');

        return view('home', [
            'featuredEvent' => $featuredEvent,
            'instagramEmbedUrl' => $instagramEmbedUrl,
            'landingInviteLink' => $landingInviteLink,
        ]);
    }

    public function storeReservation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:190'],
            'people_count' => ['required', 'integer', 'min:1', 'max:20'],
            'area_interest' => ['required', 'in:general,backstage'],
        ]);

        $customer = Customer::query()->firstOrNew(['email' => $validated['email']]);

        $customer->fill([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'whatsapp' => $validated['phone'],
            'source' => 'reservation_form',
            'status' => 'lead',
        ]);

        $metadata = is_array($customer->metadata) ? $customer->metadata : [];
        $metadata['reservation_request'] = [
            'people_count' => (int) $validated['people_count'],
            'area_interest' => $validated['area_interest'],
            'requested_at' => now()->toIso8601String(),
            'minimum_consumption_mxn' => $validated['area_interest'] === 'backstage' ? 1500 : 1000,
        ];
        $customer->metadata = $metadata;
        $customer->last_interaction_at = now();
        $customer->save();

        return redirect()
            ->to(route('home') . '#reservaciones')
            ->with('reservation_success', true);
    }

    public function storeLandingGuestList(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'instagram_handle' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'in:femenino,masculino,otro'],
            'consent_marketing' => ['accepted'],
        ], [
            'consent_marketing.accepted' => 'Debes aceptar el consentimiento para registrarte.',
        ]);

        $event = Event::query()->findOrFail($validated['event_id']);
        $inviteLink = $this->resolveLandingInviteLink($event);
        $filled = static fn ($value): bool => $value !== null && $value !== '';

        if (! $inviteLink || ! $inviteLink->canAcceptMoreRegistrations()) {
            return redirect()
                ->to(route('home') . '#reservaciones')
                ->withErrors([
                    'guestlist' => 'La guest list de este evento ya no está disponible.',
                ]);
        }

        $customer = Customer::query()->firstOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'phone' => $validated['whatsapp'],
                'whatsapp' => $validated['whatsapp'],
                'instagram_handle' => $validated['instagram_handle'] ?? null,
                'source' => 'guestlist',
                'status' => 'lead',
                'utm_source' => $request->input('utm_source'),
                'utm_medium' => $request->input('utm_medium'),
                'utm_campaign' => $request->input('utm_campaign'),
                'utm_term' => $request->input('utm_term'),
                'utm_content' => $request->input('utm_content'),
                'subscribed_whatsapp' => true,
                'subscribed_sms' => true,
            ]
        );

        $isNewCustomer = $customer->wasRecentlyCreated;

        if (! $isNewCustomer) {
            $customer->update([
                'name' => $validated['name'],
                'phone' => $validated['whatsapp'],
                'whatsapp' => $validated['whatsapp'],
                'instagram_handle' => $validated['instagram_handle'] ?? $customer->instagram_handle,
                'subscribed_whatsapp' => true,
                'subscribed_sms' => true,
                'last_interaction_at' => now(),
            ]);
        } else {
            $customer->update(['last_interaction_at' => now()]);
        }

        $customerMetadata = is_array($customer->metadata) ? $customer->metadata : [];
        $customerMetadata['landing_guestlist'] = array_filter([
            'event_id' => $event->id,
            'event_title' => $event->title,
            'invite_link_id' => $inviteLink->id,
            'invite_token' => $inviteLink->token,
            'landing_page' => $request->input('landing_page'),
            'landing_url' => $request->input('landing_url'),
            'page_type' => $request->input('page_type'),
            'page_name' => $request->input('page_name'),
            'referrer' => $request->input('referrer'),
            'analytics_visitor_id' => $request->input('analytics_visitor_id'),
            'analytics_session_id' => $request->input('analytics_session_id'),
            'fbp' => $request->input('fbp'),
            'fbc' => $request->input('fbc'),
            'captured_at' => now()->toIso8601String(),
        ], $filled);

        $customer->forceFill([
            'utm_source' => $customer->utm_source ?: $request->input('utm_source'),
            'utm_medium' => $customer->utm_medium ?: $request->input('utm_medium'),
            'utm_campaign' => $customer->utm_campaign ?: $request->input('utm_campaign'),
            'utm_term' => $customer->utm_term ?: $request->input('utm_term'),
            'utm_content' => $customer->utm_content ?: $request->input('utm_content'),
            'ip_address' => $customer->ip_address ?: $request->ip(),
            'user_agent' => $customer->user_agent ?: $request->userAgent(),
            'metadata' => $customerMetadata,
        ])->save();

        $entry = GuestListEntry::query()
            ->where('invite_link_id', $inviteLink->id)
            ->where('customer_id', $customer->id)
            ->whereIn('status', ['pending', 'confirmed', 'attended'])
            ->first();

        if ($entry) {
            return redirect()
                ->to(route('home') . '#reservaciones')
                ->with('guestlist_info', 'Ya estás registrado en la guest list de este evento.');
        }

        $entry = GuestListEntry::create([
            'event_id' => $event->id,
            'customer_id' => $customer->id,
            'dj_id' => $inviteLink->dj_id,
            'rp_id' => $inviteLink->rp_id,
            'invite_link_id' => $inviteLink->id,
            'status' => 'confirmed',
            'plus_ones' => 0,
            'gender' => $validated['gender'] ?? null,
        ]);

        $inviteLink->incrementRegistrations();

        try {
            if ($isNewCustomer) {
                SendWelcomeEmailJob::dispatch($customer)->delay(now()->addSeconds(5));
            }

            SendEventConfirmationJob::dispatch($entry)->delay(now()->addSeconds(10));
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->to(route('home') . '#reservaciones')
            ->with('guestlist_success', true);
    }

    private function resolveLandingInviteLink(Event $event): GuestListInviteLink
    {
        $landingRp = Rp::query()->firstOrCreate(
            ['name' => 'Landing Page'],
            [
                'status' => 'active',
                'notes' => 'RP automático para la landing principal.',
            ]
        );

        $link = GuestListInviteLink::query()
            ->where('event_id', $event->id)
            ->where('rp_id', $landingRp->id)
            ->latest('id')
            ->first();

        if ($link) {
            if (! $link->is_active) {
                $link->update(['is_active' => true]);
            }

            return $link;
        }

        return GuestListInviteLink::query()->create([
            'event_id' => $event->id,
            'rp_id' => $landingRp->id,
            'token' => $this->generateUniqueInviteToken(),
            'name' => 'Landing Page',
            'is_active' => true,
        ]);
    }

    private function generateUniqueInviteToken(): string
    {
        do {
            $token = GuestListInviteLink::generateToken();
        } while (GuestListInviteLink::query()->where('token', $token)->exists());

        return $token;
    }

    private function resolveInstagramHandle(): ?string
    {
        $handle = ltrim((string) config('lapsique.instagram_handle', ''), '@');

        if ($handle !== '') {
            return $handle;
        }

        $url = (string) config('lapsique.instagram_url', '');
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        return $path !== '' ? $path : null;
    }
}

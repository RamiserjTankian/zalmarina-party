<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Event;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ZalMarinaLaunchSeeder extends Seeder
{
    private const REBOLLEDO_IMAGE_URL = 'https://s3.amazonaws.com/media.kompakt.fm/01/assets/photos/d2nV5hrFhvsS-original.jpg';

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'ramiro@lapsique.media'],
            [
                'name' => 'Ramiro',
                'password' => 'Ramiro2026!',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'Trascendentalby@gmail.com'],
            [
                'name' => 'Trascendental',
                'password' => 'Trascendental2026!',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        Customer::updateOrCreate(
            ['email' => 'ramiro@lapsique.media'],
            [
                'name' => 'Ramiro',
                'password' => 'Ramiro2026!',
                'subscribed_newsletter' => true,
                'status' => 'customer',
                'lifecycle_stage' => 'customer',
                'lead_score' => 100,
                'source' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $location = Location::updateOrCreate(
            ['slug' => 'zal-marina-merida'],
            [
                'name' => 'Zal Marina',
                'description' => 'Restaurante en Merida con experiencias de cocina, cocteleria y musica.',
                'city' => 'Progreso',
                'country' => 'Mexico',
                'maps_url' => 'https://maps.google.com/?q=Progreso+Yucatan',
                'is_featured' => true,
                'priority' => 1,
            ]
        );

        $event = Event::updateOrCreate(
            ['slug' => 'rebolledo-zal-marina-merida'],
            [
                'title' => 'REBOLEDO Live at Zal Marina',
                'headline' => 'Un encuentro musical en la costa de Yucatan que comienza al atardecer y evoluciona hacia la noche.',
                'description' => 'Una experiencia de musica electronica cuidadosamente curada donde el sonido y el mar se encuentran. Capacidad limitada. Acceso unicamente por reservacion.',
                'starts_at' => '2026-04-04 17:00:00',
                'venue' => 'Zal Marina',
                'city' => 'Progreso, Yucatan',
                'location_id' => $location->id,
                'ticket_url' => 'mailto:ramiro@lapsique.media?subject=Reservacion%20Rebolledo%20Zal%20Marina',
                'is_featured' => true,
                'priority' => 100,
                'featured_poster' => 'cover',
                'has_vertical_poster' => true,
                'has_horizontal_poster' => true,
                'tags' => ['restaurant', 'electronic', 'special-night'],
            ]
        );

        Event::query()
            ->where('id', '!=', $event->id)
            ->update(['is_featured' => false]);

        $this->attachEventImage($event);
    }

    private function attachEventImage(Event $event): void
    {
        try {
            $response = Http::timeout(30)->get(self::REBOLLEDO_IMAGE_URL);

            if (! $response->successful()) {
                $this->command?->warn('No se pudo descargar la imagen de Rebolledo para el evento inicial.');
                return;
            }

            $tmpFile = sys_get_temp_dir() . '/rebolledo-' . Str::uuid() . '.jpg';
            file_put_contents($tmpFile, $response->body());

            $event->clearMediaCollection('cover');
            $event->clearMediaCollection('cover_vertical');
            $event->clearMediaCollection('cover_horizontal');

            $event->addMedia($tmpFile)->preservingOriginal()->toMediaCollection('cover');
            $event->addMedia($tmpFile)->preservingOriginal()->toMediaCollection('cover_vertical');
            $event->addMedia($tmpFile)->toMediaCollection('cover_horizontal');

            @unlink($tmpFile);
        } catch (\Throwable $e) {
            $this->command?->warn('No se pudo adjuntar la imagen de Rebolledo: ' . $e->getMessage());
        }
    }
}

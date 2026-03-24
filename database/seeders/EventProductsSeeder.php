<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\TicketProduct;
use Illuminate\Database\Seeder;

/**
 * Crea los productos de acceso para el evento en Zal Marina.
 *
 * Capacidad total: 300 personas
 *   - Acceso General (standing): 216 personas
 *   - Mesas frente al DJ: 6 mesas × 6 personas = 36 personas
 *   - Mesas Backstage (A/C): 6 mesas × 8 personas = 48 personas
 *
 * Todos los precios ya incluyen el 15% de cargo de servicio.
 *
 * Cálculo de precios:
 *   Local:      $600 base × 1.15 = $690 por persona
 *   General:    $1,000 base × 1.15 = $1,150 por persona
 *   Mesa DJ:    $6,000 base × 1.15 = $6,900 por mesa (6 personas)
 *   Mesa Back:  $14,400 base × 1.15 = $16,560 por mesa (8 personas)
 */
class EventProductsSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::query()
            ->where('slug', 'rebolledo-zal-marina-merida')
            ->orWhere('slug', 'rebolledo-at-zal-marina')
            ->orWhere('is_featured', true)
            ->orderByDesc('priority')
            ->first();

        if (! $event) {
            $this->command?->warn('Evento no encontrado. Ejecuta primero ZalMarinaLaunchSeeder.');
            return;
        }

        // Renombrar si existe el nombre anterior
        TicketProduct::query()
            ->where('event_id', $event->id)
            ->where('name', 'Acceso General')
            ->update(['name' => 'Acceso con $1,000 MXN de consumo']);

        $products = [
            [
                'category'           => 'ticket',
                'name'               => 'Ticket Local Progreso',
                'description'        => 'Acceso local con $600 MXN de consumo. Presentar ID de Puerto Progreso al ingreso.',
                'price'              => 690.00,
                'service_charge_pct' => 15.00,
                'access_units'       => 1,
                'check_in_limit'     => 1,
                'stock'              => 40,
                'max_per_order'      => 4,
                'currency'           => 'MXN',
                'is_active'          => true,
            ],
            [
                'category'           => 'ticket',
                'name'               => 'Acceso con $1,000 MXN de consumo',
                'description'        => 'Standing · Acceso libre a las áreas públicas del venue. El 100% del monto pagado se convierte en crédito para consumo de bebidas durante el evento.',
                'price'              => 1150.00,
                'service_charge_pct' => 15.00,
                'access_units'       => 1,
                'check_in_limit'     => 1,
                'stock'              => 176,
                'max_per_order'      => 10,
                'currency'           => 'MXN',
                'is_active'          => true,
            ],
            [
                'category'           => 'table',
                'name'               => 'Mesa Frente al DJ (6 personas)',
                'description'        => 'Área premium frente a la cabina · Mesa para 6 personas. El monto pagado se convierte en crédito para consumo de alimentos y bebidas durante el evento.',
                'price'              => 8280.00,
                'service_charge_pct' => 15.00,
                'access_units'       => 6,
                'check_in_limit'     => 6,
                'stock'              => 6,
                'max_per_order'      => 1,
                'currency'           => 'MXN',
                'is_active'          => true,
            ],
            [
                'category'           => 'table',
                'name'               => 'Mesa Backstage A/C (8 personas)',
                'description'        => 'Zona backstage climatizada · Mesa para 8 personas. El monto pagado se convierte en crédito para consumo de alimentos y bebidas durante el evento.',
                'price'              => 16560.00,
                'service_charge_pct' => 15.00,
                'access_units'       => 8,
                'check_in_limit'     => 8,
                'stock'              => 6,
                'max_per_order'      => 1,
                'currency'           => 'MXN',
                'is_active'          => true,
            ],
        ];

        foreach ($products as $data) {
            TicketProduct::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'name'     => $data['name'],
                ],
                array_merge($data, ['event_id' => $event->id])
            );
        }

        $this->command?->info('✅ Productos del evento creados/actualizados: ' . count($products) . ' productos para "' . $event->title . '".');
    }
}

<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema as SchemaFacade;
use UnitEnum;

class SiteSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Configuración';

    protected static ?string $title = 'Configuración del Sitio';

    protected static UnitEnum|string|null $navigationGroup = 'Sistema';

    protected static ?int $navigationSort = 10;

    public ?array $data = [];

    public $logo_watermark = null;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->submit('save'),
        ];
    }

    public function getView(): string
    {
        return 'filament.pages.site-settings';
    }

    public function mount(): void
    {
        $logoPath = $this->getLogoPath();
        $settings = SchemaFacade::hasTable('site_settings') ? SiteSetting::current() : null;
        
        $this->logo_watermark = $logoPath ? 'images/logo-watermark.png' : null;
        
        $this->schema->fill([
            'logo_watermark' => $this->logo_watermark,
            'meta_pixel_id' => $settings?->meta_pixel_id,
        ]);
    }

    public function schema(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Logo del Sitio')
                    ->description('Configura el logo que se usará como marca de agua en las fotografías del portafolio.')
                    ->schema([
                        FileUpload::make('logo_watermark')
                            ->label('Logo para Marca de Agua')
                            ->helperText('Sube un logo en formato PNG con transparencia. Se guardará automáticamente en public/images/logo-watermark.png')
                            ->acceptedFileTypes(['image/png'])
                            ->maxSize(2048) // 2MB
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                null,
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->disk('public')
                            ->directory('images')
                            ->visibility('public')
                            ->downloadable()
                            ->previewable()
                            ->openable(),
                    ]),
                Section::make('Meta Pixel')
                    ->description('Define el Pixel ID de Meta que se inyectará en la landing y en el funnel de venta.')
                    ->schema([
                        TextInput::make('meta_pixel_id')
                            ->label('Meta Pixel ID')
                            ->helperText('Ingresa el ID numérico del pixel. Si este campo está vacío, el sitio seguirá usando META_PIXEL_ID del archivo .env.')
                            ->placeholder('123456789012345')
                            ->maxLength(255)
                            ->inputMode('numeric'),
                    ]),
            ]);
    }

    protected function getLogoPath(): ?string
    {
        $logoPath = public_path('images/logo-watermark.png');
        
        return file_exists($logoPath) ? $logoPath : null;
    }

    protected function saveLogo(string $filePath): void
    {
        try {
            // Si la ruta ya es absoluta y existe, usarla directamente
            if (file_exists($filePath)) {
                $sourcePath = $filePath;
            } else {
                // Intentar desde storage/public
                $sourcePath = Storage::disk('public')->path($filePath);
                
                // Si no existe ahí, intentar como ruta relativa desde public
                if (!file_exists($sourcePath)) {
                    $sourcePath = public_path($filePath);
                }
            }

            $destinationPath = public_path('images/logo-watermark.png');

            // Crear directorio si no existe
            if (! file_exists(public_path('images'))) {
                mkdir(public_path('images'), 0755, true);
            }

            // Copiar el archivo a la ubicación final
            if (file_exists($sourcePath)) {
                copy($sourcePath, $destinationPath);
                
                // Limpiar caché de vistas
                \Artisan::call('view:clear');
            } else {
                throw new \Exception("No se pudo encontrar el archivo en: {$filePath}");
            }
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error al guardar el logo')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    protected function deleteLogo(): void
    {
        $logoPath = public_path('images/logo-watermark.png');
        
        if (file_exists($logoPath)) {
            unlink($logoPath);
            
            Notification::make()
                ->title('Logo eliminado')
                ->success()
                ->send();
        }
    }

    public function save(): void
    {
        $data = $this->schema->getState();

        if (SchemaFacade::hasTable('site_settings')) {
            $settings = SiteSetting::currentOrNew();
            $settings->meta_pixel_id = filled($data['meta_pixel_id'] ?? null)
                ? trim((string) $data['meta_pixel_id'])
                : null;
            $settings->save();
        }

        if (isset($data['logo_watermark']) && $data['logo_watermark']) {
            $uploadedPath = is_array($data['logo_watermark']) 
                ? ($data['logo_watermark'][0] ?? null)
                : $data['logo_watermark'];
                
            if ($uploadedPath) {
                $this->saveLogo($uploadedPath);
            }
        }

        // Actualizar la propiedad y el schema con la nueva ruta
        $this->logo_watermark = $this->getLogoPath() ? 'images/logo-watermark.png' : null;
        
        $this->schema->fill([
            'logo_watermark' => $this->logo_watermark,
            'meta_pixel_id' => $data['meta_pixel_id'] ?? null,
        ]);

        Notification::make()
            ->title('Configuración guardada correctamente')
            ->success()
            ->send();
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Katalog Website';
    protected static ?string $navigationLabel = 'Produk';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Produk')->schema([
                Forms\Components\Select::make('product_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('name')->label('Nama')->required()->maxLength(200)->reactive()
                    ->afterStateUpdated(function (Forms\Set $set, $state) {
                        $set('slug', Str::slug($state));
                    }),
                Forms\Components\TextInput::make('series_code')->label('Kode Seri')->maxLength(100),
                Forms\Components\TextInput::make('slug')->label('Slug URL')->required()->maxLength(220)
                    ->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('short_description')->label('Deskripsi Singkat (Hero Intro)')->maxLength(300)->columnSpanFull()
                    ->helperText('Tampilkan di bagian hero/banner. Contoh: "ASR series pumps with AC servo motor drive."'),
                Forms\Components\Textarea::make('description')->label('Deskripsi Lengkap')->rows(7)->columnSpanFull(),
                Forms\Components\Select::make('applications')
                    ->label('Aplikasi')
                    ->relationship('applications', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->columnSpanFull(),
            ])->columns(2),
            Forms\Components\Section::make('Tampilan Halaman Produk (Hero)')->schema([
                Forms\Components\TextInput::make('hero_kicker')->label('Kicker Hero')->maxLength(120)
                    ->placeholder('Kosongkan = nama kategori, mis. Yuken pump series')
                    ->helperText('Teks kecil di atas judul banner. Contoh ASR: "Yuken pump series".'),
                Forms\Components\TagsInput::make('highlights')->label('Sorotan Hero (Highlights)')->columnSpanFull()
                    ->placeholder('Ketik lalu Enter, mis. 39.5–200 L/min maximum flow')
                    ->helperText('Chip sorotan di banner. Kosongkan = otomatis dari jumlah variant. Contoh ASR: "39.5–200 L/min maximum flow" dan "AC servo motor drive".'),
                Forms\Components\Textarea::make('spec_notes')->label('Catatan Tabel Spesifikasi')->rows(3)->columnSpanFull()
                    ->helperText('Catatan kaki di bawah tabel perbandingan model. Contoh ASR: daya kipas pendingin dan kondisi ambient.'),
            ])->columns(2),
            Forms\Components\Section::make('Spesifikasi & Variants')->schema([
                Forms\Components\Repeater::make('variant_specs')
                    ->label('Model Variants')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('model_code')->label('Kode Model')->required()->maxLength(100),
                            Forms\Components\TextInput::make('capacity_code')->label('Kode Kapasitas')->maxLength(100)
                                ->placeholder('Power capacity code'),
                        ]),
                        Forms\Components\Grid::make(4)->schema([
                            Forms\Components\TextInput::make('max_flow')->label('Max Flow')->maxLength(50)
                                ->placeholder('L/min, mis. 39.5–200'),
                            Forms\Components\TextInput::make('max_pressure')->label('Max Pressure')->maxLength(50)
                                ->placeholder('MPa'),
                            Forms\Components\TextInput::make('motor_output')->label('Motor Output')->maxLength(50)
                                ->placeholder('kW'),
                            Forms\Components\Select::make('cooling')
                                ->label('Cooling')
                                ->options([
                                    'fan' => 'Fan-cooled',
                                    'self' => 'Self-cooled',
                                ])
                                ->default('self'),
                        ]),
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('mass_single')->label('Mass Single')->maxLength(50)
                                ->placeholder('kg'),
                            Forms\Components\TextInput::make('mass_dual')->label('Mass Dual')->maxLength(50)
                                ->placeholder('kg'),
                        ]),
                        Forms\Components\KeyValue::make('specs')
                            ->label('Spesifikasi Lengkap (opsional)')
                            ->keyLabel('Parameter')
                            ->valueLabel('Nilai')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->itemLabel(fn ($state): string => filled($state['model_code'] ?? null) ? $state['model_code'] : 'Model variant baru')
                    ->addActionLabel('Tambah Model Variant')
                    ->columnSpanFull()
                    ->dehydrated(false)
                    ->saveRelationshipsUsing(function (Forms\Components\Repeater $component, $state, $record) {
                        if ($record instanceof Product) {
                            self::syncVariants($record, is_array($state) ? $state : []);
                        }
                    })
                    ->helperText('Satu baris = satu model variant. Tersimpan ke tabel product_variants dan ditampilkan sebagai tabel perbandingan + spesifikasi lengkap di halaman produk.'),
            ])->columns(2),
            Forms\Components\Section::make('Media dan Status')->schema([
                Forms\Components\FileUpload::make('image')->label('Gambar Produk')->image()->directory('images/product')->disk('web_images'),
                Forms\Components\FileUpload::make('catalog_pdf')->label('Katalog PDF')->acceptedFileTypes(['application/pdf'])->directory('catalogs')->disk('public'),
                Forms\Components\Toggle::make('is_active')->label('Tampilkan di Website')->default(true),
                Forms\Components\Toggle::make('needs_review')->label('Perlu Ditinjau'),
            ])->columns(2),
        ]);
    }

    /**
     * Spec keys shared with the ASR-style product templates (comparison table columns).
     */
    public static function variantSpecKeys(): array
    {
        return [
            'Power capacity code',
            'Max flow (L/min)',
            'Max operating pressure (MPa)',
            'Rated output (kW)',
            'Cooling system',
            'Mass single displacement (kg)',
            'Mass dual displacement (kg)',
        ];
    }

    public static function specsFromVariantInput(array $input): array
    {
        $cooling = $input['cooling'] ?? null;

        $specs = array_filter([
            'Power capacity code' => $input['capacity_code'] ?? null,
            'Max flow (L/min)' => $input['max_flow'] ?? null,
            'Max operating pressure (MPa)' => $input['max_pressure'] ?? null,
            'Rated output (kW)' => $input['motor_output'] ?? null,
            'Cooling system' => $cooling === 'fan' ? 'Fan-cooled' : ($cooling === 'self' ? 'Self-cooled' : null),
            'Mass single displacement (kg)' => $input['mass_single'] ?? null,
            'Mass dual displacement (kg)' => $input['mass_dual'] ?? null,
        ], fn ($value) => $value !== null && $value !== '');

        $extra = $input['specs'] ?? [];
        if (is_array($extra)) {
            foreach ($extra as $key => $value) {
                if ($value !== null && $value !== '' && ! array_key_exists($key, $specs)) {
                    $specs[$key] = $value;
                }
            }
        }

        return $specs;
    }

    public static function variantInputFromVariant(ProductVariant $variant): array
    {
        $specs = is_array($variant->specs) ? $variant->specs : [];

        return [
            'model_code' => $variant->model_code,
            'capacity_code' => $specs['Power capacity code'] ?? null,
            'max_flow' => $specs['Max flow (L/min)'] ?? null,
            'max_pressure' => $specs['Max operating pressure (MPa)'] ?? null,
            'motor_output' => $specs['Rated output (kW)'] ?? null,
            'cooling' => str_contains(strtolower($specs['Cooling system'] ?? ''), 'fan') ? 'fan' : 'self',
            'mass_single' => $specs['Mass single displacement (kg)'] ?? null,
            'mass_dual' => $specs['Mass dual displacement (kg)'] ?? null,
            'specs' => collect($specs)->except(self::variantSpecKeys())->all(),
        ];
    }

    /**
     * Replace the product's variants with the repeater state from the form.
     */
    public static function syncVariants(Product $product, array $inputs): void
    {
        $product->variants()->delete();

        foreach ($inputs as $input) {
            $code = trim((string) ($input['model_code'] ?? ''));
            if ($code === '') {
                continue;
            }

            $slug = Str::slug($code);
            $base = $slug;
            $counter = 2;
            while (ProductVariant::where('slug', $slug)->where('model_code', '!=', $code)->exists()) {
                $slug = $base.'-'.$counter++;
            }

            ProductVariant::updateOrCreate(
                ['model_code' => $code],
                [
                    'product_id' => $product->id,
                    'slug' => $slug,
                    'specs' => self::specsFromVariantInput($input),
                    'is_active' => true,
                ]
            );
        }
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Gambar')->square()
                    ->getStateUsing(fn ($record) => optional($record)->image_url)
                    ->defaultImageUrl(fn () => asset('images/smc-logo.png')),
                Tables\Columns\TextColumn::make('name')->label('Produk')->searchable()->sortable()->wrap(),
                Tables\Columns\TextColumn::make('series_code')->label('Kode Seri')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category.name')->label('Kategori')->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Tayang')->boolean(),
                Tables\Columns\IconColumn::make('needs_review')->label('Review')->boolean(),
                Tables\Columns\TextColumn::make('updated_at')->label('Diubah')->dateTime('d M Y H:i')->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('product_category_id')->label('Kategori')->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('is_active')->label('Status tayang'),
                Tables\Filters\TernaryFilter::make('needs_review')->label('Perlu ditinjau'),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}

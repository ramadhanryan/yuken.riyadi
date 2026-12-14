<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductVariantResource\Pages;
use App\Models\ProductVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductVariantResource extends Resource
{
    protected static ?string $model = ProductVariant::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube-transparent';
    protected static ?string $navigationGroup = 'Katalog Website';
    protected static ?string $navigationLabel = 'Varian Produk';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('product_id')->label('Produk')->relationship('product', 'name')->searchable()->preload()->required(),
            Forms\Components\TextInput::make('model_code')->label('Kode Model')->required()->maxLength(160)->unique(ignoreRecord: true)->reactive()->afterStateUpdated(function (Forms\Set $set, $state) {
                $set('slug', Str::slug($state));
            }),
            Forms\Components\TextInput::make('slug')->label('Slug URL')->required()->maxLength(200)->unique(ignoreRecord: true),
            Forms\Components\KeyValue::make('specs')->label('Spesifikasi')->keyLabel('Parameter')->valueLabel('Nilai')->columnSpanFull(),
            Forms\Components\Textarea::make('review_note')->label('Catatan Review')->rows(3)->columnSpanFull()
                ->visible(fn (Forms\Get $get): bool => (bool) $get('needs_review')),
            Forms\Components\Toggle::make('is_active')->label('Tampilkan di Website')->default(true),
            Forms\Components\Toggle::make('needs_review')->label('Perlu Ditinjau'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('model_code')->label('Kode Model')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('product.name')->label('Produk')->searchable()->sortable()->wrap(),
                Tables\Columns\IconColumn::make('is_active')->label('Tayang')->boolean(),
                Tables\Columns\IconColumn::make('needs_review')->label('Review')->boolean(),
                Tables\Columns\TextColumn::make('updated_at')->label('Diubah')->dateTime('d M Y H:i')->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('product_id')->label('Produk')->relationship('product', 'name'),
                Tables\Filters\TernaryFilter::make('is_active')->label('Status tayang'),
                Tables\Filters\TernaryFilter::make('needs_review')->label('Perlu ditinjau'),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductVariants::route('/'),
            'create' => Pages\CreateProductVariant::route('/create'),
            'edit' => Pages\EditProductVariant::route('/{record}/edit'),
        ];
    }
}

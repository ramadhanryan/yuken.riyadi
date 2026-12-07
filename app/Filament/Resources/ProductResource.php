<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Models\ProductCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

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
                Forms\Components\TextInput::make('name')->label('Nama')->required()->maxLength(200),
                Forms\Components\TextInput::make('series_code')->label('Kode Seri')->maxLength(100),
                Forms\Components\TextInput::make('slug')->label('Slug URL')->required()->maxLength(220)
                    ->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('short_description')->label('Deskripsi Singkat')->maxLength(300)->columnSpanFull(),
                Forms\Components\Textarea::make('description')->label('Deskripsi Lengkap')->rows(7)->columnSpanFull(),
                Forms\Components\Select::make('applications')
                    ->label('Aplikasi')
                    ->relationship('applications', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->columnSpanFull(),
            ])->columns(2),
            Forms\Components\Section::make('Media dan Status')->schema([
                Forms\Components\FileUpload::make('image')->label('Gambar Produk')->image()->directory('products')->disk('public'),
                Forms\Components\FileUpload::make('catalog_pdf')->label('Katalog PDF')->acceptedFileTypes(['application/pdf'])->directory('catalogs')->disk('public'),
                Forms\Components\Toggle::make('is_active')->label('Tampilkan di Website')->default(true),
                Forms\Components\Toggle::make('needs_review')->label('Perlu Ditinjau'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Gambar')->disk('public')->square()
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

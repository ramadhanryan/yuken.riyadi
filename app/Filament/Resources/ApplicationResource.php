<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Models\Application;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationGroup = 'Konten Website';
    protected static ?string $navigationLabel = 'Aplikasi';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Nama Aplikasi')->required()->maxLength(150),
            Forms\Components\TextInput::make('slug')->label('Slug URL')->required()->maxLength(160)->unique(ignoreRecord: true),
            Forms\Components\Textarea::make('description')->label('Deskripsi')->rows(6)->columnSpanFull(),
            Forms\Components\FileUpload::make('image')->label('Gambar')->image()->directory('applications')->disk('public'),
            Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0)->required(),
            Forms\Components\Toggle::make('is_active')->label('Tampilkan di Website')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Gambar')->disk('public')->square()
                    ->getStateUsing(fn ($record) => optional($record)->image_url)
                    ->defaultImageUrl(fn () => asset('images/smc-logo.png')),
                Tables\Columns\TextColumn::make('name')->label('Aplikasi')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')->label('Slug')->searchable(),
                Tables\Columns\TextColumn::make('products_count')->label('Produk terkait')->counts('products')->sortable(),
                Tables\Columns\TextColumn::make('sort_order')->label('Urutan')->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Tayang')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->filters([Tables\Filters\TernaryFilter::make('is_active')->label('Status tayang')])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplications::route('/'),
            'create' => Pages\CreateApplication::route('/create'),
            'edit' => Pages\EditApplication::route('/{record}/edit'),
        ];
    }
}

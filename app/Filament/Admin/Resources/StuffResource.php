<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StuffResource\Pages;
use App\Filament\Admin\Resources\StuffResource\RelationManagers;
use App\Models\Stuff;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;

class StuffResource extends Resource
{
    protected static ?string $model = Stuff::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->required(),
                    
                RichEditor::make('description')
                    ->required()
                    ->columnSpan('full'),
                
                TextInput::make('quantity')
                ->label('quantity')
                ->required()
                ->columnSpan('full'),
                
                TextInput::make('price')
                    ->required(),

                FileUpload::make('thumbnail')
                    ->image()
                    ->directory('thumbnails')
                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ImageColumn::make('thumbnail')->circular(),
                Tables\Columns\TextColumn::make('price')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->label('Published'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStuffs::route('/'),
            'create' => Pages\CreateStuff::route('/create'),
            'edit' => Pages\EditStuff::route('/{record}/edit'),
        ];
    }
}
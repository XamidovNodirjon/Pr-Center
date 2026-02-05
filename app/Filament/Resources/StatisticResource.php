<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatisticResource\Pages;
use App\Filament\Resources\StatisticResource\RelationManagers;
use App\Models\Statistic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StatisticResource extends Resource
{
    protected static ?string $model = Statistic::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Statistika';
    protected static ?string $modelLabel = 'Statistika';
    protected static ?string $pluralModelLabel = 'Statistikalar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Sarlavha')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('value')
                            ->label('Qiymat (Raqam)')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('icon')
                            ->label('Icon')
                            ->options([
                                'heroicon-o-globe-alt' => 'Globe (Xalqaro)',
                                'heroicon-o-map-pin' => 'Map Pin (Mahalliy)',
                                'heroicon-o-video-camera' => 'Video (Media)',
                                'heroicon-o-document-text' => 'Document (Materiallar)',
                                'heroicon-o-users' => 'Users (Jamoa)',
                                'heroicon-o-chart-bar' => 'Chart (Statistika)',
                                'heroicon-o-star' => 'Star (Yutuqlar)',
                                'heroicon-o-academic-cap' => 'Academic (Ta\'lim)',
                            ])
                            ->searchable()
                            ->required(),
                        Forms\Components\Textarea::make('description')
                            ->label('Tavsif')
                            ->rows(3)
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Sarlavha')
                    ->searchable(),
                Tables\Columns\TextColumn::make('value')
                    ->label('Qiymat')
                    ->searchable(),
                Tables\Columns\TextColumn::make('icon')
                    ->label('Icon'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListStatistics::route('/'),
            'create' => Pages\CreateStatistic::route('/create'),
            'edit' => Pages\EditStatistic::route('/{record}/edit'),
        ];
    }
}

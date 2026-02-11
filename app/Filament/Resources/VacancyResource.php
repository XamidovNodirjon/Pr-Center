<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VacancyResource\Pages;
use App\Filament\Resources\VacancyResource\RelationManagers;
use App\Models\Vacancy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VacancyResource extends Resource
{
    protected static ?string $model = Vacancy::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->columnSpanFull(),

                Forms\Components\Tabs::make('Title')
                    ->label('Название')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Uzbek')
                            ->label('Узбекский')
                            ->schema([
                                Forms\Components\TextInput::make('title.uz')
                                    ->label('Название (UZ)')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn(Forms\Set $set, ?string $state) => $set('slug', \Illuminate\Support\Str::slug($state))),
                            ]),
                        Forms\Components\Tabs\Tab::make('Russian')
                            ->label('Русский')
                            ->schema([Forms\Components\TextInput::make('title.ru')->label('Название (RU)')->required()]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->label('Английский')
                            ->schema([Forms\Components\TextInput::make('title.en')->label('Название (EN)')->required()]),
                    ])->columnSpanFull(),

                Forms\Components\Tabs::make('Description')
                    ->label('Описание')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Uzbek')
                            ->label('Узбекский')
                            ->schema([Forms\Components\RichEditor::make('description.uz')->label('Описание (UZ)')->required()]),
                        Forms\Components\Tabs\Tab::make('Russian')
                            ->label('Русский')
                            ->schema([Forms\Components\RichEditor::make('description.ru')->label('Описание (RU)')->required()]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->label('Английский')
                            ->schema([Forms\Components\RichEditor::make('description.en')->label('Описание (EN)')->required()]),
                    ])->columnSpanFull(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Активен')
                    ->required()
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title.uz')
                    ->label('Название')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Активен'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Дата создания'),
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
            'index' => Pages\ListVacancies::route('/'),
            'create' => Pages\CreateVacancy::route('/create'),
            'edit' => Pages\EditVacancy::route('/{record}/edit'),
        ];
    }
}

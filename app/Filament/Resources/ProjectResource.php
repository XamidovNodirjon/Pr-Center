<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Select::make('category_id')
                    ->relationship('category', 'slug')
                    ->getOptionLabelFromRecordUsing(fn($record) => $record->name['ru'] ?? $record->slug)
                    ->required(),
                \Filament\Forms\Components\Tabs::make('Title')
                    ->tabs([
                        \Filament\Forms\Components\Tabs\Tab::make('Uzbek')
                            ->schema([\Filament\Forms\Components\TextInput::make('title.uz')->label('Title (UZ)')->required()]),
                        \Filament\Forms\Components\Tabs\Tab::make('Russian')
                            ->schema([\Filament\Forms\Components\TextInput::make('title.ru')->label('Title (RU)')->required()]),
                        \Filament\Forms\Components\Tabs\Tab::make('English')
                            ->schema([\Filament\Forms\Components\TextInput::make('title.en')->label('Title (EN)')->required()]),
                    ])->columnSpanFull(),
                \Filament\Forms\Components\Tabs::make('Description')
                    ->tabs([
                        \Filament\Forms\Components\Tabs\Tab::make('Uzbek')
                            ->schema([\Filament\Forms\Components\RichEditor::make('description.uz')->label('Description (UZ)')]),
                        \Filament\Forms\Components\Tabs\Tab::make('Russian')
                            ->schema([\Filament\Forms\Components\RichEditor::make('description.ru')->label('Description (RU)')]),
                        \Filament\Forms\Components\Tabs\Tab::make('English')
                            ->schema([\Filament\Forms\Components\RichEditor::make('description.en')->label('Description (EN)')]),
                    ])->columnSpanFull(),
                \Filament\Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('projects')
                    ->required()
                    ->columnSpanFull(),
                \Filament\Forms\Components\TextInput::make('client'),
                \Filament\Forms\Components\DatePicker::make('completion_date'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('image'),
                \Filament\Tables\Columns\TextColumn::make('title.ru')->label('Title'),
                \Filament\Tables\Columns\TextColumn::make('category.name.ru')->label('Category'),
                \Filament\Tables\Columns\TextColumn::make('client'),
                \Filament\Tables\Columns\TextColumn::make('completion_date')->date(),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Filament\Resources\NewsResource\RelationManagers;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image')
                    ->label('Изображение')
                    ->image()
                    ->directory('news')
                    ->columnSpanFull(),

                Forms\Components\Tabs::make('Title')
                    ->label('Заголовок')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Uzbek')
                            ->label('Узбекский')
                            ->schema([Forms\Components\TextInput::make('title.uz')->label('Заголовок (UZ)')->required()]),
                        Forms\Components\Tabs\Tab::make('Russian')
                            ->label('Русский')
                            ->schema([Forms\Components\TextInput::make('title.ru')->label('Заголовок (RU)')->required()]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->label('Английский')
                            ->schema([Forms\Components\TextInput::make('title.en')->label('Заголовок (EN)')->required()]),
                    ])->columnSpanFull(),

                Forms\Components\Toggle::make('is_main')
                    ->label('Главная новость (Слайдер)')
                    ->onColor('success')
                    ->offColor('danger')
                    ->inline(false),
                Forms\Components\DateTimePicker::make('published_at')
                    ->label('Дата публикации')
                    ->default(now()),

                Forms\Components\Tabs::make('Content')
                    ->label('Содержание')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Uzbek')
                            ->label('Узбекский')
                            ->schema([Forms\Components\RichEditor::make('content.uz')->label('Содержание (UZ)')->required()]),
                        Forms\Components\Tabs\Tab::make('Russian')
                            ->label('Русский')
                            ->schema([Forms\Components\RichEditor::make('content.ru')->label('Содержание (RU)')->required()]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->label('Английский')
                            ->schema([Forms\Components\RichEditor::make('content.en')->label('Содержание (EN)')->required()]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Изображение'),
                Tables\Columns\TextColumn::make('title.uz') // Displaying Uzbek title by default in admin listing
                    ->label('Заголовок')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Дата публикации')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_main')
                    ->label('Главная новость')
                    ->boolean(),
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
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}

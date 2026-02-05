<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnnouncementResource\Pages;
use App\Filament\Resources\AnnouncementResource\RelationManagers;
use App\Models\Announcement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('announcements')
                    ->columnSpanFull(),

                Forms\Components\Tabs::make('Title')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Uzbek')
                            ->schema([Forms\Components\TextInput::make('title.uz')->label('Title (UZ)')->required()]),
                        Forms\Components\Tabs\Tab::make('Russian')
                            ->schema([Forms\Components\TextInput::make('title.ru')->label('Title (RU)')->required()]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->schema([Forms\Components\TextInput::make('title.en')->label('Title (EN)')->required()]),
                    ])->columnSpanFull(),

                Forms\Components\DateTimePicker::make('published_at')
                    ->default(now()),

                Forms\Components\Tabs::make('Content')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Uzbek')
                            ->schema([Forms\Components\RichEditor::make('content.uz')->label('Content (UZ)')->required()]),
                        Forms\Components\Tabs\Tab::make('Russian')
                            ->schema([Forms\Components\RichEditor::make('content.ru')->label('Content (RU)')->required()]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->schema([Forms\Components\RichEditor::make('content.en')->label('Content (EN)')->required()]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('title.uz')
                    ->label('Title')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('published_at')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListAnnouncements::route('/'),
            'create' => Pages\CreateAnnouncement::route('/create'),
            'edit' => Pages\EditAnnouncement::route('/{record}/edit'),
        ];
    }
}

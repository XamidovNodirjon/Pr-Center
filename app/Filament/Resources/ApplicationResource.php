<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Filament\Resources\ApplicationResource\RelationManagers;
use App\Models\Application;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('full_name')
                    ->label('ФИО')
                    ->required(),
                Forms\Components\Select::make('vacancy_id')
                    ->label('Вакансия')
                    ->options(\App\Models\Vacancy::all()->pluck('title', 'id'))
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('phone')
                    ->label('Телефон'),
                Forms\Components\TextInput::make('email')
                    ->label('Email'),
                Forms\Components\Textarea::make('message')
                    ->label('Сообщение')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('resume')
                    ->label('Резюме')
                    ->directory('resumes')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('ФИО')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('vacancy.title.ru')
                    ->label('Вакансия')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Дата создания'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'new' => 'danger',
                        'seen' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новый',
                        'seen' => 'Просмотрено',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('mark_as_seen')
                    ->label('Прочитано')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(fn(\App\Models\Application $record) => $record->update(['status' => 'seen']))
                    ->visible(fn(\App\Models\Application $record) => $record->status === 'new'),
                Tables\Actions\Action::make('download_resume')
                    ->label('Резюме')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn(\App\Models\Application $record) => \Illuminate\Support\Facades\Storage::disk('public')->download($record->resume)),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListApplications::route('/'),
            'create' => Pages\CreateApplication::route('/create'),
        ];
    }
}

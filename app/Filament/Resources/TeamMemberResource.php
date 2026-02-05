<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamMemberResource\Pages;
use App\Filament\Resources\TeamMemberResource\RelationManagers;
use App\Models\TeamMember;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TeamMemberResource extends Resource
{
    use \Filament\Resources\Concerns\Translatable;

    protected static ?string $model = TeamMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Group::make()
                    ->schema([
                        \Filament\Forms\Components\Select::make('type')
                            ->options([
                                'leadership' => 'Rahbariyat (Leadership)',
                                'staff' => 'Hodimlar (Staff)',
                            ])
                            ->required()
                            ->default('leadership'),

                        \Filament\Forms\Components\TextInput::make('full_name')
                            ->required()
                            ->label('Full Name'),

                        \Filament\Forms\Components\FileUpload::make('image')
                            ->image()
                            ->imageEditor()
                            ->required()
                            ->directory('team-images'),

                        \Filament\Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('email')
                            ->email(),
                        \Filament\Forms\Components\TextInput::make('website')
                            ->url()
                            ->label('Website'),
                        \Filament\Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ])->columnSpan(1),

                \Filament\Forms\Components\Group::make()
                    ->schema([
                        \Filament\Forms\Components\Section::make('Position & Details')
                            ->schema([
                                \Filament\Forms\Components\TextInput::make('position')
                                    ->required()
                                    ->label('Position'),
                                \Filament\Forms\Components\TextInput::make('department')
                                    ->label('Department'),
                                \Filament\Forms\Components\TextInput::make('address')
                                    ->label('Address'),
                                \Filament\Forms\Components\TextInput::make('reception_days')
                                    ->label('Reception Days'),
                            ])->columns(2),

                        \Filament\Forms\Components\Section::make('Biography')
                            ->schema([
                                \Filament\Forms\Components\RichEditor::make('biography')
                                    ->label('Biography (Description)')
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpan(2),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('image')
                    ->circular(),
                \Filament\Tables\Columns\TextColumn::make('full_name')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('position')
                    ->label('Position')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('department')
                    ->label('Department')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'leadership' => 'Rahbariyat (Leadership)',
                        'staff' => 'Hodimlar (Staff)',
                    ]),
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
            'index' => Pages\ListTeamMembers::route('/'),
            'create' => Pages\CreateTeamMember::route('/create'),
            'edit' => Pages\EditTeamMember::route('/{record}/edit'),
        ];
    }
}

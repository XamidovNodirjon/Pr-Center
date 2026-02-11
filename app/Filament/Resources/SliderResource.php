<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SliderResource\Pages;
use App\Filament\Resources\SliderResource\RelationManagers;
use App\Models\Slider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                    ])
                    ->required()
                    ->default('image')
                    ->reactive(),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('sliders')
                    ->visible(fn(Forms\Get $get) => $get('type') === 'image')
                    ->required(fn(Forms\Get $get) => $get('type') === 'image')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('video') // Video upload
                    ->acceptedFileTypes(['video/*'])
                    ->directory('sliders/videos')
                    ->maxSize(102400) // 100 MB
                    ->visible(fn(Forms\Get $get) => $get('type') === 'video')
                    ->required(fn(Forms\Get $get) => $get('type') === 'video')
                    ->columnSpanFull()
                    ->downloadable(),
                Forms\Components\Tabs::make('Title')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Uzbek')
                            ->schema([Forms\Components\TextInput::make('title.uz')->label('Title (UZ)')->maxLength(255)]),
                        Forms\Components\Tabs\Tab::make('Russian')
                            ->schema([Forms\Components\TextInput::make('title.ru')->label('Title (RU)')->maxLength(255)]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->schema([Forms\Components\TextInput::make('title.en')->label('Title (EN)')->maxLength(255)]),
                    ])->columnSpanFull(),
                Forms\Components\Tabs::make('Description')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Uzbek')
                            ->schema([Forms\Components\Textarea::make('description.uz')->label('Description (UZ)')->rows(3)]),
                        Forms\Components\Tabs\Tab::make('Russian')
                            ->schema([Forms\Components\Textarea::make('description.ru')->label('Description (RU)')->rows(3)]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->schema([Forms\Components\Textarea::make('description.en')->label('Description (EN)')->rows(3)]),
                    ])->columnSpanFull(),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->required()
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('title.uz')
                    ->label('Title')
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('is_active'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'view' => Pages\ViewSlider::route('/{record}'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\Pages\Page;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //componente de formulario
                Forms\Components\TextInput::make('name')//creamo formulario para el nombre
                ->required(),

                Forms\Components\TextInput::make('email')//email
                ->label('Email Address')
                ->email()
                ->maxLength(255)
                ->unique(ignoreRecord: true)
                ->required(),

                Forms\Components\DateTimePicker::make('email_verified_at')//Para verificar el campo de correo 
                ->label('Email Verified At')
                ->default(now()),

                Forms\Components\TextInput::make('password')
                ->password()
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (Page $livewire): bool => $livewire instanceof CreateRecord),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //esta columna me sirve para mostrar datos
                Tables\Columns\TextColumn::make('name')
                ->searchable(),

                 Tables\Columns\TextColumn::make('email')
                 ->searchable(),

                  Tables\Columns\TextColumn::make('email_verified_at')
                  ->dateTime()
                  ->sortable(),

                   Tables\Columns\TextColumn::make('created_at')
                   ->dateTime()
                   ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([ //acciones
                Tables\Actions\ViewAction::make(),//Ver
                Tables\Actions\EditAction::make(),//Editar
                Tables\Actions\DeleteAction::make(),//Eliminar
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}

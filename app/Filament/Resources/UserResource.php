<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    // Icon menu di sidebar (pilih icon yang modern)
    protected static ?string $navigationIcon = 'heroicon-o-users'; 
    
    // Label menu
    protected static ?string $navigationLabel = 'Manajemen User';
    
    // Urutan menu di sidebar
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Akun')
                    ->description('Masukan detail data pengguna.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            // Cek unik, abaikan record ini saat edit
                            ->unique(ignoreRecord: true), 

                        Forms\Components\Select::make('role')
                            ->label('Role Akses')
                            ->options([
                                'admin' => 'Administrator',
                                'user' => 'User Biasa',
                            ])
                            ->default('user')
                            ->required()
                            ->native(false), // UI Select yang lebih modern
                    ])->columns(2), // Grid 2 kolom di layar besar

                Forms\Components\Section::make('Keamanan')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->revealable() // Tombol mata untuk lihat password
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state)) // Hanya update jika diisi
                            ->required(fn (string $context): bool => $context === 'create'), // Wajib hanya saat create
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->weight('bold')
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->icon('heroicon-m-envelope')
                    ->color('gray')
                    ->copyable() // UX: Klik untuk copy email
                    ->searchable(),

                Tables\Columns\TextColumn::make('role')
                    ->badge() // Tampilan seperti chip/badge
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',   // Merah untuk admin
                        'user' => 'success',   // Hijau untuk user
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Sembunyikan default di HP
            ])
            ->filters([
                // Filter berdasarkan Role
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'admin' => 'Administrator',
                        'user' => 'User Biasa',
                    ]),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
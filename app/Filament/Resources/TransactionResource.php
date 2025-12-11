<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('code')->searchable(),
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'unpaid' => 'gray',
                    'pending_approval' => 'warning',
                    'processing' => 'info',
                    'sent' => 'primary',
                    'done' => 'success',
                    'cancelled' => 'danger',
                }),
            Tables\Columns\TextColumn::make('total_amount')->money('IDR'),
            Tables\Columns\ImageColumn::make('payment_proof')->label('Bukti Transfer'),
        ])
        ->actions([
            // Tombol Validasi Admin
            Tables\Actions\Action::make('approve_payment')
                ->label('Validasi Pembayaran')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Transaction $record) => $record->status === 'pending_approval')
                ->action(fn (Transaction $record) => $record->update(['status' => 'processing'])),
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}

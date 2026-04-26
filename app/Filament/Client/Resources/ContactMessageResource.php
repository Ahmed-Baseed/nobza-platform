<?php

namespace App\Filament\Client\Resources;

use App\Filament\Client\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope-open';
    protected static ?string $navigationGroup = 'الرسائل';
    protected static ?string $label = 'رسالة';
    protected static ?string $pluralLabel = 'رسائل التواصل';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('تفاصيل الرسالة')->schema([
                Forms\Components\TextInput::make('name')
                    ->label('اسم المرسل')
                    ->disabled(),
                Forms\Components\TextInput::make('email')
                    ->label('البريد الإلكتروني')
                    ->disabled(),
                Forms\Components\TextInput::make('phone')
                    ->label('الهاتف')
                    ->disabled(),
                Forms\Components\TextInput::make('whatsapp')
                    ->label('واتساب')
                    ->disabled(),
                Forms\Components\TextInput::make('subject')
                    ->label('الموضوع')
                    ->disabled(),
                Forms\Components\Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'new' => 'جديد',
                        'read' => 'مقروء',
                        'replied' => 'تم الرد',
                    ]),
                Forms\Components\Textarea::make('message')
                    ->label('نص الرسالة')
                    ->disabled()
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('المرسل')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('البريد')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject')
                    ->label('الموضوع')
                    ->limit(30),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'primary' => 'new',
                        'warning' => 'read',
                        'success' => 'replied',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'new' => 'جديد',
                        'read' => 'مقروء',
                        'replied' => 'تم الرد',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('التاريخ')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'new' => 'جديد',
                        'read' => 'مقروء',
                        'replied' => 'تم الرد',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('markAsRead')
                    ->label('تم الشعور')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(fn (ContactMessage $record) => $record->markAsRead())
                    ->visible(fn (ContactMessage $record) => $record->status === 'new'),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'view' => Pages\ViewContactMessage::route('/{record}'),
        ];
    }
}

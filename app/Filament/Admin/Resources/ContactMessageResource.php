<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationGroup = 'المحتوى';
    protected static ?string $label = 'رسالة';
    protected static ?string $pluralLabel = 'رسائل التواصل';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('تفاصيل الرسالة')->schema([
                Forms\Components\TextInput::make('name')->label('الاسم')->disabled(),
                Forms\Components\TextInput::make('email')->label('البريد الإلكتروني')->disabled(),
                Forms\Components\TextInput::make('phone')->label('الهاتف')->disabled(),
                Forms\Components\TextInput::make('subject')->label('الموضوع')->disabled(),
                Forms\Components\Select::make('tenant_id')->label('المستأجر')
                    ->relationship('tenant', 'name')->disabled(),
                Forms\Components\Select::make('status')->label('الحالة')
                    ->options(['new' => 'جديد', 'read' => 'مقروء', 'replied' => 'تم الرد']),
                Forms\Components\Textarea::make('message')->label('الرسالة')->disabled()->columnSpanFull()->rows(5),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tenant.name')->label('المستأجر')->searchable()->badge(),
                Tables\Columns\TextColumn::make('name')->label('المرسل')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('البريد')->searchable(),
                Tables\Columns\TextColumn::make('subject')->label('الموضوع')->searchable()->limit(40),
                Tables\Columns\BadgeColumn::make('status')->label('الحالة')
                    ->colors(['primary' => 'new', 'success' => 'replied', 'warning' => 'read'])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'new' => 'جديد', 'read' => 'مقروء', 'replied' => 'تم الرد', default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('التاريخ')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('الحالة')
                    ->options(['new' => 'جديد', 'read' => 'مقروء', 'replied' => 'تم الرد']),
                Tables\Filters\SelectFilter::make('tenant_id')->label('المستأجر')
                    ->relationship('tenant', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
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
            'view'  => Pages\ViewContactMessage::route('/{record}'),
        ];
    }
}

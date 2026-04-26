<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'المستأجرون';
    protected static ?string $label = 'مستخدم';
    protected static ?string $pluralLabel = 'المستخدمون';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('المعلومات الشخصية')->schema([
                Forms\Components\TextInput::make('name')->label('الاسم')->required(),
                Forms\Components\TextInput::make('email')->label('البريد الإلكتروني')->email()->required()->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('phone')->label('الهاتف')->tel(),
                Forms\Components\Select::make('role')->label('الدور')
                    ->options(['super_admin' => 'مدير النظام', 'client' => 'عميل'])->required(),
                Forms\Components\Select::make('tenant_id')
                    ->label('المستأجر')->relationship('tenant', 'name')->searchable()->preload()->nullable(),
            ])->columns(2),

            Forms\Components\Section::make('كلمة المرور')->schema([
                Forms\Components\TextInput::make('password')->label('كلمة المرور')
                    ->password()->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context) => $context === 'create'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('الاسم')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->label('البريد')->searchable(),
                Tables\Columns\TextColumn::make('role')->label('الدور')
                    ->badge()->color(fn ($state) => $state === 'super_admin' ? 'danger' : 'primary')
                    ->formatStateUsing(fn ($state) => $state === 'super_admin' ? 'مدير النظام' : 'عميل'),
                Tables\Columns\TextColumn::make('tenant.name')->label('المستأجر')->searchable(),
                Tables\Columns\TextColumn::make('created_at')->label('تاريخ الإنشاء')->dateTime('d/m/Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')->label('الدور')
                    ->options(['super_admin' => 'مدير النظام', 'client' => 'عميل']),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}

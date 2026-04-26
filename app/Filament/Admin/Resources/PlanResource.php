<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PlanResource\Pages;
use App\Models\Plan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'الاشتراكات';
    protected static ?string $label = 'خطة';
    protected static ?string $pluralLabel = 'خطط الاشتراك';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('معلومات الخطة')->schema([
                Forms\Components\TextInput::make('name')->label('اسم الخطة')->required(),
                Forms\Components\TextInput::make('slug')->label('المعرف')->required()->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('description')->label('الوصف')->rows(2),
                Forms\Components\TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
            ])->columns(2),

            Forms\Components\Section::make('الأسعار — ريال سعودي (SAR)')->schema([
                Forms\Components\TextInput::make('price_monthly_sar')->label('شهري (ر.س)')->numeric()->default(0)->prefix('ر.س'),
                Forms\Components\TextInput::make('price_yearly_sar')->label('سنوي (ر.س)')->numeric()->default(0)->prefix('ر.س'),
            ])->columns(2),

            Forms\Components\Section::make('الأسعار — دولار أمريكي (USD)')->schema([
                Forms\Components\TextInput::make('price_monthly_usd')->label('شهري ($)')->numeric()->default(0)->prefix('$'),
                Forms\Components\TextInput::make('price_yearly_usd')->label('سنوي ($)')->numeric()->default(0)->prefix('$'),
            ])->columns(2),

            Forms\Components\Section::make('الحدود والمميزات')->schema([
                Forms\Components\TextInput::make('max_projects')->label('أقصى عدد مشاريع')->numeric()->default(10),
                Forms\Components\TextInput::make('max_services')->label('أقصى عدد خدمات')->numeric()->default(5),
                Forms\Components\TextInput::make('max_storage_mb')->label('مساحة التخزين (MB)')->numeric()->default(500),
                Forms\Components\Toggle::make('allow_custom_domain')->label('نطاق مخصص'),
                Forms\Components\Toggle::make('allow_custom_css')->label('CSS مخصص'),
                Forms\Components\Toggle::make('remove_branding')->label('إزالة شعار Nobza'),
                Forms\Components\Repeater::make('features')->label('المميزات')
                    ->simple(Forms\Components\TextInput::make('feature')->placeholder('ميزة مثال: دعم أولوي'))
                    ->columnSpanFull(),
            ])->columns(2),

            Forms\Components\Section::make('الحالة')->schema([
                Forms\Components\Toggle::make('is_active')->label('مفعّل')->default(true),
                Forms\Components\Toggle::make('is_featured')->label('مميز (يظهر أولاً)'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')->label('#')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('الخطة')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('price_monthly_sar')->label('شهري (ر.س)')
                    ->formatStateUsing(fn ($state) => number_format($state, 0) . ' ر.س'),
                Tables\Columns\TextColumn::make('price_monthly_usd')->label('شهري ($)')
                    ->formatStateUsing(fn ($state) => '$' . number_format($state, 0)),
                Tables\Columns\TextColumn::make('max_projects')->label('المشاريع'),
                Tables\Columns\TextColumn::make('tenants_count')->label('المشتركون')->counts('tenants')->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->label('مميز')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('نشط')->boolean(),
            ])
            ->reorderable('sort_order')
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPlans::route('/'),
            'create' => Pages\CreatePlan::route('/create'),
            'edit'   => Pages\EditPlan::route('/{record}/edit'),
        ];
    }
}

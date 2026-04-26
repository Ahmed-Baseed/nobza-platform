<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TenantResource\Pages;
use App\Models\Plan;
use App\Models\Tenant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'المستأجرون';
    protected static ?string $label = 'مستأجر';
    protected static ?string $pluralLabel = 'المستأجرون';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('المعلومات الأساسية')->schema([
                Forms\Components\TextInput::make('name')
                    ->label('اسم العميل')->required()->maxLength(255),
                Forms\Components\TextInput::make('slug')
                    ->label('المعرف الفريد (Slug)')->required()->unique(ignoreRecord: true)->maxLength(100)
                    ->helperText('سيكون رابط المحفظة: /p/{slug}'),
                Forms\Components\TextInput::make('email')
                    ->label('البريد الإلكتروني')->email()->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->label('رقم الهاتف')->tel()->maxLength(20),
            ])->columns(2),

            Forms\Components\Section::make('الاشتراك والخطة')->schema([
                Forms\Components\Select::make('plan_id')
                    ->label('الخطة')->relationship('plan', 'name')->searchable()->preload(),
                Forms\Components\Toggle::make('is_active')
                    ->label('نشط')->default(true),
                Forms\Components\DateTimePicker::make('trial_ends_at')
                    ->label('تنتهي التجربة في'),
                Forms\Components\DateTimePicker::make('subscription_ends_at')
                    ->label('تنتهي الاشتراك في'),
            ])->columns(2),

            Forms\Components\Section::make('الشعار')->schema([
                Forms\Components\FileUpload::make('logo')
                    ->label('شعار الشركة')->image()->directory('tenants/logos'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo_url')
                    ->label('')->circular()->defaultImageUrl(asset('images/default-avatar.png')),
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('الرابط')->searchable()
                    ->url(fn ($record) => route('portfolio.index', $record->slug))
                    ->openUrlInNewTab()->color('primary'),
                Tables\Columns\TextColumn::make('plan.name')
                    ->label('الخطة')->badge()->searchable(),
                Tables\Columns\TextColumn::make('projects_count')
                    ->label('المشاريع')->counts('projects')->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('نشط')->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الانضمام')->dateTime('d/m/Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('plan_id')
                    ->label('الخطة')->relationship('plan', 'name'),
                Tables\Filters\TernaryFilter::make('is_active')->label('الحالة'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\Action::make('view_portfolio')
                    ->label('عرض المحفظة')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) => route('portfolio.index', $record->slug))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('toggle_active')
                    ->label(fn ($record) => $record->is_active ? 'إيقاف' : 'تفعيل')
                    ->icon(fn ($record) => $record->is_active ? 'heroicon-o-pause' : 'heroicon-o-play')
                    ->color(fn ($record) => $record->is_active ? 'warning' : 'success')
                    ->action(fn ($record) => $record->update(['is_active' => ! $record->is_active])),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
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
            'index'  => Pages\ListTenants::route('/'),
            'create' => Pages\CreateTenant::route('/create'),
            'edit'   => Pages\EditTenant::route('/{record}/edit'),
        ];
    }
}

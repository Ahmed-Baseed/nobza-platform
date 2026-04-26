<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ThemeResource\Pages;
use App\Models\Theme;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ThemeResource extends Resource
{
    protected static ?string $model = Theme::class;
    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';
    protected static ?string $navigationGroup = 'الإعدادات';
    protected static ?string $label = 'قالب';
    protected static ?string $pluralLabel = 'القوالب والثيمات';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('معلومات القالب')->schema([
                Forms\Components\TextInput::make('name')->label('اسم القالب')->required(),
                Forms\Components\TextInput::make('slug')->label('المعرف')->required()->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('folder_name')
                    ->label('اسم المجلد')->required()
                    ->helperText('مثال: starter — يجب أن يطابق اسم المجلد في resources/views/themes/'),
                Forms\Components\Textarea::make('description')->label('الوصف')->rows(2),
                Forms\Components\TextInput::make('preview_url')->label('رابط المعاينة')->url(),
            ])->columns(2),

            Forms\Components\Section::make('الصورة المصغرة')->schema([
                Forms\Components\FileUpload::make('thumbnail')
                    ->label('صورة القالب')->image()->directory('themes/thumbnails'),
            ]),

            Forms\Components\Section::make('الحالة')->schema([
                Forms\Components\Toggle::make('is_default')->label('قالب افتراضي'),
                Forms\Components\Toggle::make('is_active')->label('نشط')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail_url')->label('معاينة')->square(),
                Tables\Columns\TextColumn::make('name')->label('القالب')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('folder_name')->label('المجلد')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('tenants_count')->label('المستخدمون')->counts('tenants')->sortable(),
                Tables\Columns\IconColumn::make('is_default')->label('افتراضي')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('نشط')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\Action::make('preview')
                    ->label('معاينة')->icon('heroicon-o-eye')
                    ->url(fn ($record) => $record->preview_url)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => (bool) $record->preview_url),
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
            'index'  => Pages\ListThemes::route('/'),
            'create' => Pages\CreateTheme::route('/create'),
            'edit'   => Pages\EditTheme::route('/{record}/edit'),
        ];
    }
}

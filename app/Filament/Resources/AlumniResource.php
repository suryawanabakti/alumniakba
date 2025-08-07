<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlumniResource\Pages;
use App\Filament\Resources\AlumniResource\RelationManagers;
use App\Filament\Resources\AlumniResource\RelationManagers\ResponsesRelationManager;
use App\Filament\Resources\AlumniResource\RelationManagers\PrestasiMahasiswasRelationManager;
use App\Models\Alumni;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section as InfoSection;
use Filament\Infolists\Components\Grid as InfoGrid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\Enums\FontWeight;

class AlumniResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Laporan Alumni';
    protected static ?string $navigationGroup = 'Manajemen Alumni';
    protected static ?string $modelLabel = 'Alumni';
    protected static ?string $pluralModelLabel = 'Data Alumni';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Pribadi')
                    ->description('Data pribadi alumni')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                FileUpload::make('avatar')
                                    ->label('Foto Profil')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '1:1',
                                    ])
                                    ->directory('avatars')
                                    ->visibility('public')
                                    ->columnSpanFull(),
                                
                                TextInput::make('name')
                                    ->label('Nama Lengkap')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Masukkan nama lengkap'),
                                
                                TextInput::make('username')
                                    ->label('NIM')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(20)
                                    ->placeholder('Nomor Induk Mahasiswa'),
                                
                      
                                
                                TextInput::make('no_telp')
                                    ->label('Nomor Telepon')
                                    ->tel()
                                    ->placeholder('08xxxxxxxxxx')
                                    ->maxLength(15),
                            ]),
                    ]),

                Section::make('Informasi Akademik')
                    ->description('Data akademik dan prestasi')
                    ->icon('heroicon-o-book-open')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('prodi')
                                    ->label('Program Studi')
                                    ->required()
                                    ->options([
                                        "Teknik Informatika" => "Teknik Informatika",
                                        "Sistem Informasi" => "Sistem Informasi",
                                        "Bisnis Digital" => "Bisnis Digital",
                                        "Teknologi Informasi" => "Teknologi Informasi",
                                    ])
                                    ->searchable()
                                    ->placeholder('Pilih Program Studi'),
Select::make('angkatan')
    ->label('Tahun Lulus')
    ->required()
    ->options(
        collect(range(now()->year, now()->year - 10))
            ->mapWithKeys(fn ($year) => [$year => $year])
            ->toArray()
    )
    ->searchable()
    ->placeholder('Pilih Tahun Lulus'),
                              
                                
                                TextInput::make('ipk')
                                    ->label('IPK')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(4)
                                    ->step(0.01)
                                    ->placeholder('3.50'),
                            ]),
                        
                      
                        
                        Toggle::make('berprestasi')
                            ->label('Tampilkan di Daftar Prestasi')
                            ->helperText('Aktifkan jika alumni memiliki prestasi yang ingin ditampilkan')
                            ->default(false),
                    ]),

              
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(User::role('alumni'))
            ->columns([
                ImageColumn::make('avatar')
                    ->label('Foto')
                    ->circular()
                    ->size(50)
                    ->defaultImageUrl(url('/images/default-avatar.png')),
                
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium),
                
                TextColumn::make('username')
                    ->label('NIM')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('NIM berhasil disalin'),
                
                BadgeColumn::make('prodi')
                    ->label('Program Studi')
                    ->colors([
                        'primary' => 'Teknik Informatika',
                        'success' => 'Sistem Informasi',
                        'warning' => 'Bisnis Digital',
                        'danger' => 'Teknologi Informasi',
                    ]),
                
                TextColumn::make('angkatan')
                    ->label('Tahun Lulus')
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                
                TextColumn::make('ipk')
                    ->label('IPK')
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => number_format($state, 2))
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 3.5 => 'success',
                        $state >= 3.0 => 'warning',
                        default => 'danger',
                    }),
                
                BooleanColumn::make('berprestasi')
                    ->label('Berprestasi')
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus'),
                
                BadgeColumn::make('status_kerja')
                    ->label('Status')
                    ->colors([
                        'success' => 'bekerja',
                        'primary' => 'wirausaha',
                        'warning' => 'melanjutkan_studi',
                        'danger' => 'mencari_kerja',
                        'gray' => 'lainnya',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'bekerja' => 'Bekerja',
                        'wirausaha' => 'Wirausaha',
                        'melanjutkan_studi' => 'Studi',
                        'mencari_kerja' => 'Mencari Kerja',
                        'lainnya' => 'Lainnya',
                        default => 'Tidak Diketahui',
                    }),
                
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('prodi')
                    ->label('Program Studi')
                    ->options([
                        "Teknik Informatika" => "Teknik Informatika",
                        "Sistem Informasi" => "Sistem Informasi",
                        "Bisnis Digital" => "Bisnis Digital",
                        "Teknologi Informasi" => "Teknologi Informasi",
                    ])
                    ->multiple(),
                
                SelectFilter::make('angkatan')
                    ->label('Tahun Lulus')
                    ->options(function () {
                        $years = [];
                        for ($i = 2015; $i <= date('Y'); $i++) {
                            $years[$i] = $i;
                        }
                        return $years;
                    })
                    ->multiple(),
                
                Filter::make('ipk_tinggi')
                    ->label('IPK ≥ 3.5')
                    ->query(fn (Builder $query): Builder => $query->where('ipk', '>=', 3.5)),
                
                SelectFilter::make('berprestasi')
                    ->label('Status Prestasi')
                    ->options([
                        1 => 'Berprestasi',
                        0 => 'Tidak Berprestasi',
                    ]),
                
                SelectFilter::make('status_kerja')
                    ->label('Status Pekerjaan')
                    ->options([
                        'bekerja' => 'Bekerja',
                        'wirausaha' => 'Wirausaha',
                        'melanjutkan_studi' => 'Melanjutkan Studi',
                        'mencari_kerja' => 'Mencari Kerja',
                        'lainnya' => 'Lainnya',
                    ])
                    ->multiple(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->color('info'),
                Tables\Actions\EditAction::make()
                    ->color('warning'),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation(),
                    Tables\Actions\ExportBulkAction::make()
                        ->label('Export Data'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfoSection::make('Informasi Pribadi')
                    ->schema([
                        InfoGrid::make(2)
                            ->schema([
                                ImageEntry::make('avatar')
                                    ->label('Foto Profil')
                                    ->circular()
                                    ->size(100),
                                
                                InfoGrid::make(1)
                                    ->schema([
                                        TextEntry::make('name')
                                            ->label('Nama Lengkap')
                                            ->weight(FontWeight::Bold),
                                        TextEntry::make('username')
                                            ->label('NIM')
                                            ->copyable(),
                                        TextEntry::make('email')
                                            ->label('Email')
                                            ->copyable(),
                                        TextEntry::make('no_telp')
                                            ->label('Nomor Telepon'),
                                    ]),
                            ]),
                    ]),
                
                InfoSection::make('Informasi Akademik')
                    ->schema([
                        InfoGrid::make(3)
                            ->schema([
                                TextEntry::make('prodi')
                                    ->label('Program Studi')
                                    ->badge(),
                                TextEntry::make('angkatan')
                                    ->label('Angkatan')
                                    ->badge(),
                                TextEntry::make('ipk')
                                    ->label('IPK')
                                    ->formatStateUsing(fn (string $state): string => number_format($state, 2))
                                    ->badge()
                                    ->color(fn (string $state): string => match (true) {
                                        $state >= 3.5 => 'success',
                                        $state >= 3.0 => 'warning',
                                        default => 'danger',
                                    }),
                            ]),
                        
                    ]),
          
                
               
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ResponsesRelationManager::class,
            PrestasiMahasiswasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAlumnis::route('/'),
             'create' => Pages\CreateAlumni::route('/create'),
            'view' => Pages\ViewUser::route('/{record}'),
           
            'edit' => Pages\EditAlumni::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::role('alumni')->count();
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->role('alumni');
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'username', 'email', 'prodi'];
    }
}
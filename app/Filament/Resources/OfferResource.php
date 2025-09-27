<?php

namespace App\Filament\Resources;

use App\Enum\Permission\StatusEnum;
use App\Enum\Status\OfferEnum;
use App\Filament\Resources\OfferResource\Pages;
use App\Filament\Resources\OfferResource\RelationManagers;
use App\Models\Offer;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Illuminate\Validation\Rule;


class OfferResource extends Resource
{
    protected static ?string $model = Offer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('service_provider_id')->relationship('serviceprovider', 'name',
                    function (Builder $query) {
                    $query->where('status','active');})
                    ->default(fn () => auth('serviceProvider')->check() ? auth('serviceProvider')->id() : null)
                    ->disabled(fn () => auth('serviceProvider')->check())

                    ->required(),
                SpatieMediaLibraryFileUpload::make('Image')
                    ->collection(\App\Enum\Image\OfferEnum::Offers_Image->value)
                    ->required(),

                DatePicker::make('start_date')
                    ->required()
                    ->reactive()
                    ->default(Carbon::now()->addDay()->startOfDay())
                    ->minDate(Carbon::now()->addDay()->startOfDay()), // يجب أن يكون بعد اليوم

                DatePicker::make('Expiry_date')
                    ->required()
                    ->default(Carbon::now()->addDay()->endOfDay())
                    ->reactive()
                    ->minDate(function (callable $get) {
                        $startDate = Carbon::parse($get('start_date'));
                        return $startDate->startOfDay(); // يجب أن يكون نفس أو بعد تاريخ البدء
                    })
                    ->rules([
                        fn (callable $get) => 'after_or_equal:' . $get('start_date'),
                    ])
                    ->validationMessages([
                        'after_or_equal' => 'لا يُمكن أن يكون تاريخ الانتهاء قبل تاريخ البدء (يجب أن يكون مُطابقًا أو أكبر منه)',
                    ]),




                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(\App\Enum\Status\OfferEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray())->default(OfferEnum::ACTIVE->value)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('serviceprovider.name')

                    ->sortable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('Expiry_date')
                    ->date()
                    ->sortable(),
               TextColumn::make('status')
                    ->formatStateUsing(fn ($state) => __('enums.tag.' . $state))

                ,
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
//            use Carbon\Carbon;
                Tables\Filters\SelectFilter::make('status')
                    ->options(
                        collect(\App\Enum\Status\OfferEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray()),
                Filter::make('عرض حسب التاريخ')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('to'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($query, $date) =>
                            $query->where('start_date', '>=', Carbon::parse($date)->startOfDay())
                            )
                            ->when($data['to'], fn ($query, $date) =>
                            $query->where('start_date', '<=', Carbon::parse($date)->endOfDay())
                            );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if ($data['from'] && $data['to']) {
                            return 'من ' . $data['from'] . ' إلى ' . $data['to'];
                        }

                        if ($data['from']) {
                            return 'من ' . $data['from'];
                        }

                        if ($data['to']) {
                            return 'حتى ' . $data['to'];
                        }

                        return null;
                    })



        ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\ViewAction::make(),])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ])

            ])->recordUrl(function ($record){
                return static::getUrl('view',['record'=>$record]);
            }) ;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public static function getEloquentQuery(): Builder
    {

        if (auth('serviceProvider')->check()) {
            return parent::getEloquentQuery()
                ->where('service_provider_id', auth('serviceProvider')->id());
        }

        return parent::getEloquentQuery();

    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOffers::route('/'),
            'create' => Pages\CreateOffer::route('/create'),
            'edit' => Pages\EditOffer::route('/{record}/edit'),
            'view'=>Pages\ViewOffer::route('/{record}'),
        ];
    }
}

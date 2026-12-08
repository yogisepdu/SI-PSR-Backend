<?php

namespace App\Filament\Resources\ActivityBudgets\Schemas;

use App\Models\Activity;
use App\Models\FarmerGroup;
use App\Models\Land;
use App\Models\ActivityStage;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\RawJs;

class ActivityBudgetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('farmer_group_id')
                    ->label('Kelompok Tani')
                    ->relationship(
                        name: 'farmerGroup',
                        titleAttribute: 'name'
                    )
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required()
                    ->afterStateUpdated(function ($state, Set $set): void {
                        $area = 0;

                        if ($state) {
                            $area = Land::query()
                                ->whereHas(
                                    'farmer',
                                    fn(Builder $query) => $query
                                        ->where('farmer_group_id', $state)
                                )
                                ->sum('area');
                        }

                        $set('area_snapshot', $area);
                    }),

                Select::make('activity_stage_id')
                    ->label('Tahapan Kegiatan')
                    ->relationship(
                        name: 'activityStage',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn(Builder $query) => $query
                            ->where('is_active', true)
                            ->orderBy('stage_number')
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn(ActivityStage $record): string =>
                        $record->code . ' - ' . $record->name
                    )
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required(),

                TextInput::make('area_snapshot')
                    ->label('Luas Areal Kelompok Tani')
                    ->numeric()
                    ->suffix('Ha')
                    ->readOnly()
                    ->dehydrated()
                    ->default(0)
                    ->required(),

                Textarea::make('notes')
                    ->label('Keterangan Anggaran')
                    ->rows(3)
                    ->columnSpanFull(),

                Repeater::make('items')
                    ->label('Rincian Anggaran Kegiatan')
                    ->relationship('items')
                    ->required()
                    ->minItems(1)
                    ->validationMessages([
                        'required' => 'Rincian anggaran kegiatan wajib diisi.',
                        'min' => 'Anggaran harus memiliki minimal satu rincian kegiatan.',
                    ])
                    ->schema([
                        Select::make('activity_id')
                            ->label('Jenis Kegiatan')
                            ->options(function (Get $get): array {
                                $stageId = $get('../../activity_stage_id');

                                if (! $stageId) {
                                    return [];
                                }

                                return Activity::query()
                                    ->where('is_active', true)
                                    ->whereHas(
                                        'workCategory',
                                        fn(Builder $query) => $query
                                            ->where('is_active', true)
                                            ->where('activity_stage_id', $stageId)
                                            ->whereHas(
                                                'activityStage',
                                                fn(Builder $stageQuery) => $stageQuery
                                                    ->where('is_active', true)
                                            )
                                    )
                                    ->with([
                                        'workCategory.activityStage',
                                    ])
                                    ->orderBy('work_category_id')
                                    ->orderBy('sort_order')
                                    ->get()
                                    ->mapWithKeys(function (Activity $activity): array {
                                        $category = $activity->workCategory;
                                        $stage = $category->activityStage;

                                        $label = $stage->code
                                            . ' / '
                                            . $category->code
                                            . ' / '
                                            . $activity->code
                                            . ' - '
                                            . $activity->name;

                                        return [
                                            $activity->id => $label,
                                        ];
                                    })
                                    ->all();
                            })
                            ->searchable()
                            ->required()
                            ->distinct(),

                        TextInput::make('norm')
                            ->label('Norma')
                            ->maxLength(100)
                            ->placeholder('Contoh: 1 HOK/Ha'),

                        TextInput::make('volume')
                            ->label('Volume')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set): void {
                                self::calculateAmount($get, $set);
                            }),

                        TextInput::make('unit')
                            ->label('Satuan')
                            ->maxLength(50)
                            ->placeholder('Contoh: Ha, Batang, HOK'),


                        TextInput::make('unit_price')
                            ->label('Harga Satuan')
                            ->prefix('Rp')
                            ->mask(RawJs::make(<<<'JS'
        $money($input, ',', '.')
    JS))
                            ->stripCharacters('.')
                            ->default('0')
                            ->minValue(0)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set): void {
                                self::calculateAmount($get, $set);
                            })
                            ->dehydrateStateUsing(
                                fn($state) => (float) str_replace('.', '', (string) $state)
                            ),

                        TextInput::make('amount')
                            ->label('Jumlah')
                            ->prefix('Rp')
                            ->formatStateUsing(
                                fn($state) => number_format((float) $state, 0, ',', '.')
                            )
                            ->readOnly()
                            ->dehydrated(),

                    ])
                    ->columns(2)
                    ->defaultItems(0)
                    ->addActionLabel('Tambah Rincian Kegiatan')
                    ->reorderable(false)
                    ->collapsible()
                    ->columnSpanFull(),
            ]);
    }


    private static function calculateAmount(Get $get, Set $set): void
    {
        $volume = (float) ($get('volume') ?? 0);

        $unitPrice = (float) str_replace(
            '.',
            '',
            (string) ($get('unit_price') ?? 0)
        );

        $amount = round($volume * $unitPrice, 2);

        $set('amount', number_format($amount, 0, ',', '.'));
    }
}

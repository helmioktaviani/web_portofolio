<?php

namespace App\Filament\Resources;

use App\Models\Project;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationGroup = 'Portofolio Management';
    protected static ?string $navigationLabel = 'Projects';

    public static function form(Form $form): Form
    {
        return $form->schema([

            
            Forms\Components\Hidden::make('user_id')
                ->default(fn () => auth()->id()),

            Forms\Components\TextInput::make('project_title')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('project_type')
                ->placeholder('Web App, Mobile App, dll'),

            Forms\Components\TextInput::make('client_name')
                ->placeholder('Nama client (optional)'),

            Forms\Components\TextInput::make('role')
                ->placeholder('Frontend / Backend / Fullstack'),

            Forms\Components\DatePicker::make('start_date'),

            Forms\Components\Toggle::make('is_ongoing')
                ->label('Project masih berjalan')
                ->reactive()
                ->afterStateUpdated(fn ($set) => $set('end_date', null)),

            Forms\Components\DatePicker::make('end_date')
                ->nullable()
                ->visible(fn ($get) => !$get('is_ongoing')),

            Forms\Components\Textarea::make('description')
                ->rows(4)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('technologies')
                ->placeholder('Laravel, React, MySQL...')
                ->helperText('Pisahkan dengan koma')
                ->columnSpanFull(),

            Forms\Components\TextInput::make('project_url')
                ->url()
                ->placeholder('https://...'),

            Forms\Components\TextInput::make('github_url')
                ->url()
                ->placeholder('https://github.com/...'),

            Forms\Components\FileUpload::make('thumbnail')
                ->image()
                ->directory('projects')
                ->imagePreviewHeight('150')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->square(),

                Tables\Columns\TextColumn::make('project_title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('project_type')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('role')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('start_date')
                    ->date('d M Y'),

                Tables\Columns\TextColumn::make('end_date')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->is_ongoing ? 'Ongoing' : ($state ? \Carbon\Carbon::parse($state)->format('d M Y') : '-')
                    ),

                Tables\Columns\IconColumn::make('is_ongoing')
                    ->boolean()
                    ->label('Active'),

                Tables\Columns\TextColumn::make('technologies')
                    ->limit(30),

                Tables\Columns\TextColumn::make('project_url')
                    ->label('Live')
                    ->url(fn ($record) => $record->project_url)
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('github_url')
                    ->label('GitHub')
                    ->url(fn ($record) => $record->github_url)
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([

                Tables\Filters\TernaryFilter::make('is_ongoing')
                    ->label('Ongoing Project'),

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('start_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\ProjectResource\Pages\ListProjects::route('/'),
            'create' => \App\Filament\Resources\ProjectResource\Pages\CreateProject::route('/create'),
            'edit' => \App\Filament\Resources\ProjectResource\Pages\EditProject::route('/{record}/edit'),
        ];
    }

    
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}
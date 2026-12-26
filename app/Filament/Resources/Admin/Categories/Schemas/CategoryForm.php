<?php

namespace App\Filament\Resources\Admin\Categories\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('user_id')
                    ->default(fn (): ?int => Auth::id())
                    ->required(),
                TextInput::make('name')
                    ->required(),
            ]);
    }
}

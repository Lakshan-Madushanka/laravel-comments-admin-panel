<?php

namespace LakM\CommentsAdminPanel\Livewire\Admin;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use LakM\Commenter\Models\Comment;
use LakM\Commenter\Models\Reply;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Mews\Purifier\Facades\Purifier;

/**
 * @property Schema $form
 */
class ReplyForm extends Component implements HasForms
{
    use InteractsWithForms;

    public Reply $reply;
    public Comment $comment;

    public string $modelName;
    public mixed $modelId;

    public ?array $data = [];

    public function mount(Reply $reply, string $modelName, mixed $modelId, Comment $comment): void
    {
        $this->form->fill($reply->toArray());

        $this->modelName = str($modelName)->singular()->studly();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Toggle::make('approved')
                    ->required(),
                RichEditor::make('text')
                    ->disableToolbarButtons(['attachFiles'])
                    ->formatStateUsing(fn (string $state) => Purifier::clean($state))
                    ->label('Comment')
                    ->required(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        if ($this->reply->fill($this->form->getState())->save()) {
            Notification::make()
                ->title('Reply edited successfully')
                ->success()
                ->send();
        }
    }

    #[Layout('comments-admin-panel::layouts.admin')]
    public function render(): View|Factory|Application
    {
        return view('comments-admin-panel::livewire.admin.reply-form');
    }
}

<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Services\AiConnectionTester;
use App\Support\Filament\Concerns\StoresWebpUploads;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\CanUseDatabaseTransactions;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Throwable;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class SiteSettings extends Page
{
    use CanUseDatabaseTransactions;
    use StoresWebpUploads;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 10;

    protected static ?string $slug = 'site-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected ?SiteSetting $record = null;

    public function mount(): void
    {
        $this->record = SiteSetting::current();
        $this->fillForm();
    }

    public function getTitle(): string|Htmlable
    {
        return 'Pengaturan Situs';
    }

    protected function fillForm(): void
    {
        $data = $this->record->attributesToArray();
        $data['ai_api_key'] = '';

        $this->form->fill($data);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->operation('edit')
            ->model($this->record)
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tab::make('Toko & Hero')
                            ->schema([
                                Section::make('Brand')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('brand_name')
                                            ->label('Nama Brand')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('whatsapp_number')
                                            ->label('WhatsApp')
                                            ->tel()
                                            ->placeholder('62812xxxxxxx'),
                                    ]),
                                Section::make('Tautan')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('shopee_store_url')
                                            ->label('Toko Shopee')
                                            ->url(),
                                        TextInput::make('instagram_url')
                                            ->label('Instagram')
                                            ->url(),
                                        TextInput::make('tiktok_url')
                                            ->label('TikTok')
                                            ->url(),
                                    ]),
                                Section::make('Hero')
                                    ->schema([
                                        TextInput::make('hero_title')
                                            ->label('Judul Hero')
                                            ->maxLength(255),
                                        Textarea::make('hero_subtitle')
                                            ->label('Subjudul Hero')
                                            ->rows(3),
                                        self::webpImageUpload('hero_image', 'hero')
                                            ->label('Gambar Hero'),
                                    ]),
                            ]),
                        Tab::make('AI Chatbot')
                            ->schema([
                                Toggle::make('chatbot_enabled')
                                    ->label('Chatbot Aktif')
                                    ->default(true),
                                Select::make('ai_provider')
                                    ->label('Provider AI')
                                    ->options([
                                        'openai' => 'OpenAI',
                                        'anthropic' => 'Anthropic',
                                    ])
                                    ->required()
                                    ->native(false),
                                TextInput::make('ai_model')
                                    ->label('Model')
                                    ->placeholder('gpt-4o-mini / claude-sonnet-4-20250514')
                                    ->maxLength(255),
                                TextInput::make('ai_api_key')
                                    ->label('API Key')
                                    ->password()
                                    ->revealable()
                                    ->dehydrated(fn (?string $state): bool => filled($state))
                                    ->helperText('Kosongkan jika tidak ingin mengubah kunci yang tersimpan.'),
                                Textarea::make('ai_system_prompt')
                                    ->label('System Prompt')
                                    ->rows(8)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('testConnection')
                ->label('Test Connection')
                ->icon(Heroicon::OutlinedSignal)
                ->action(fn () => $this->testAiConnection()),
        ];
    }

    public function testAiConnection(): void
    {
        $state = $this->form->getState();
        $apiKey = filled($state['ai_api_key'] ?? null)
            ? $state['ai_api_key']
            : $this->record->ai_api_key;

        try {
            app(AiConnectionTester::class)->test(
                $state['ai_provider'] ?? $this->record->ai_provider,
                $apiKey ?? '',
                $state['ai_model'] ?? $this->record->ai_model,
            );

            Notification::make()
                ->title('Koneksi berhasil')
                ->success()
                ->send();
        } catch (Throwable $exception) {
            Notification::make()
                ->title('Koneksi gagal')
                ->body($exception->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        try {
            $this->beginDatabaseTransaction();

            $data = [];

            $this->form->getState(afterValidate: function (array $state) use (&$data): void {
                $data = $this->mutateFormDataBeforeSave($state);
            });

            $this->record->fill($data);
            $this->record->save();

            Cache::forget('site_settings');

            $this->fillForm();
        } catch (Halt $exception) {
            $exception->shouldRollbackDatabaseTransaction() ?
                $this->rollBackDatabaseTransaction() :
                $this->commitDatabaseTransaction();

            return;
        } catch (Throwable $exception) {
            $this->rollBackDatabaseTransaction();

            if ($exception instanceof ValidationException) {
                throw $exception;
            }

            throw $exception;
        }

        $this->commitDatabaseTransaction();

        Notification::make()
            ->title('Pengaturan disimpan')
            ->success()
            ->send();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! filled($data['ai_api_key'] ?? null)) {
            unset($data['ai_api_key']);
        }

        return $data;
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('site-settings-form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->alignment($this->getFormActionsAlignment())
                    ->fullWidth($this->hasFullWidthFormActions())
                    ->sticky($this->areFormActionsSticky())
                    ->key('form-actions'),
            ]);
    }

    protected function hasFullWidthFormActions(): bool
    {
        return false;
    }
}

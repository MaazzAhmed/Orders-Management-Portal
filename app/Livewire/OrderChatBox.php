<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderChat;
use App\Models\OrderChatAttachment;
use App\Models\OrderChatMention;
use App\Models\OrderChatNotification;
use App\Services\ChatGoogleDriveUploadService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

use Illuminate\Support\Str;
use App\Models\User;
class OrderChatBox extends Component
{
    use WithFileUploads;

    public int $orderId;
    public string $message = '';
    public array $uploads = [];
    public bool $canViewChat = false;
    public bool $canSendChat = false;

    // REPLY — YEH ADD KARO
    public ?int $replyToId = null;
    public ?array $replyToPreview = null;  // preview ke liye: ['sender'=>'...', 'message'=>'...']

    protected $rules = [
        'message'  => 'nullable|string|max:5000',
        'uploads.*' => 'file|max:20480',
    ];

    public function mount(int $orderId): void
    {
            $this->isAdmin = auth()->user()->hasRole('Admin');

        $this->orderId = $orderId;
        $order = $this->getOrder();
        $this->canViewChat = $this->canViewOrderChat($order);
        $this->canSendChat = $this->canSendOrderChat($order);
        abort_unless($this->canViewChat, 403);
        $this->markMessagesAsSeen();
    }

    // REPLY SET KARO — YEH ADD KARO
    public function setReply(int $chatId): void
    {
        $chat = OrderChat::with('sender')->find($chatId);
        if (!$chat) return;

        $this->replyToId = $chatId;
        $this->replyToPreview = [
            'sender'  => optional($chat->sender)->username ?? 'User',
            'message' => $chat->message
                ? \Illuminate\Support\Str::limit($chat->message, 80)
                : '📎 Attachment',
        ];

        $this->dispatch('focus-input');
    }

    // REPLY CANCEL — YEH ADD KARO
    public function cancelReply(): void
    {
        $this->replyToId = null;
        $this->replyToPreview = null;
    }

    public function pollMessages(): void
    {
        if (!$this->canViewChat) return;
        $this->markMessagesAsSeen();
        $this->dispatch('chat-updated');
    }

    public function send(ChatGoogleDriveUploadService $driveService): void
    {
        $order = $this->getOrder();
        abort_unless($this->canSendOrderChat($order), 403);

        $this->validate([
            'message'   => 'nullable|string|max:5000',
            'uploads'   => 'nullable|array|max:5',
            'uploads.*' => 'file|max:20480',
        ]);

        $messageText = trim($this->message);
        if ($messageText === '' && count($this->uploads) === 0) return;

        DB::beginTransaction();

        try {
            $chat = OrderChat::create([
                'order_id'    => $order->id,
                'sender_id'   => Auth::id(),
                'message'     => $messageText ?: null,
                'reply_to_id' => $this->replyToId,  // YEH ADD KARO
            ]);

            // MENTIONS PARSE KARO — YEH ADD KARO
            $this->saveMentions($chat, $messageText, $order);

            foreach ($this->uploads as $upload) {
                $uploadedFile = $driveService->upload($order, $upload);
                OrderChatAttachment::create([
                    'order_chat_id'  => $chat->id,
                    'file_name'      => $uploadedFile['file_name'],
                    'file_name_user' => $uploadedFile['file_name_user'],
                    'mime_type'      => $uploadedFile['mime_type'],
                    'file_size'      => $uploadedFile['file_size'],
                    'file_url'       => $uploadedFile['file_url'],
                    'file_path'      => $uploadedFile['file_path'],
                    'drive_file_id'  => $uploadedFile['drive_file_id'],
                ]);
            }

            $receiverIds = $this->getReceiverIds($order);
            foreach ($receiverIds as $receiverId) {
                OrderChatNotification::create([
                    'order_chat_id' => $chat->id,
                    'order_id'      => $order->id,
                    'sender_id'     => Auth::id(),
                    'receiver_id'   => $receiverId,
                    'is_seen'       => false,
                    'seen_at'       => null,
                ]);
            }

            DB::commit();

            $this->message = '';
            $this->uploads = [];
            $this->replyToId = null;        // RESET
            $this->replyToPreview = null;   // RESET

            $this->dispatch('chat-sent');
            $this->dispatch('chat-updated');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Order chat send failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'user_id'  => Auth::id(),
            ]);
            $this->addError('message', 'Message could not be sent. Please try again.');
        }
    }

    // MENTIONS SAVE — YEH ADD KARO
    protected function saveMentions(OrderChat $chat, string $message, Order $order): void
    {
        // @username pattern dhoondo message mein
        preg_match_all('/@(\w+)/', $message, $matches);
        if (empty($matches[1])) return;

        $usernames = array_unique($matches[1]);

        // Sirf order ke team members + order creator mention ho sakein
        $allowedIds = $order->teamMembers->pluck('id')->toArray();
        if ($order->user_id) $allowedIds[] = $order->user_id;

        foreach ($usernames as $username) {
            $user = \App\Models\User::where('username', $username)
                ->whereIn('id', $allowedIds)
                ->first();

            if ($user) {
                OrderChatMention::create([
                    'order_chat_id' => $chat->id,
                    'user_id'       => $user->id,
                ]);
            }
        }
    }

    public function removeUpload(int $index): void
    {
        if (isset($this->uploads[$index])) {
            unset($this->uploads[$index]);
            $this->uploads = array_values($this->uploads);
        }
    }



    // TEAM MEMBERS for @ mention — YEH ADD KARO
    public function getTeamMembersProperty(): array
    {
        $order = $this->getOrder();
        $members = $order->teamMembers->map(fn($m) => [
            'id'       => $m->id,
            'username' => $m->username ?? $m->name,
            'avatar'   => $m->profile_image_url ?? asset('assets/images/default-avatar.png'),
        ])->toArray();

        // Order creator bhi add karo agar team mein nahi hai
        if ($order->user_id && $order->user_id !== Auth::id()) {
            $creator = $order->user;
            if ($creator && !collect($members)->contains('id', $creator->id)) {
                $members[] = [
                    'id'       => $creator->id,
                    'username' => $creator->username ?? $creator->name,
                    'avatar'   => $creator->profile_image_url ?? asset('assets/images/default-avatar.png'),
                ];
            }
        }

        return $members;
    }

    protected function markMessagesAsSeen(): void
    {
        OrderChatNotification::where('order_id', $this->orderId)
            ->where('receiver_id', Auth::id())
            ->where('is_seen', false)
            ->update(['is_seen' => true, 'seen_at' => now()]);
    }

    protected function getOrder(): Order
    {
        return Order::with(['teamMembers', 'user'])->findOrFail($this->orderId);
    }

    protected function canViewOrderChat(Order $order): bool
    {
        $user = Auth::user();
        if ($user->hasRole('Admin')) return true;
        if (!$user->can('view_order_chat')) return false;
        return (int) $order->user_id === (int) $user->id
            || $order->teamMembers->contains('id', $user->id);
    }

    protected function canSendOrderChat(Order $order): bool
    {
        $user = Auth::user();
        if ($user->hasRole('Admin')) return true;
        if (!$user->can('send_order_chat_message')) return false;
        return (int) $order->user_id === (int) $user->id
            || $order->teamMembers->contains('id', $user->id);
    }

    protected function getReceiverIds(Order $order): array
    {
        $ids = $order->teamMembers()->pluck('users.id')->toArray();
        if ($order->user_id) $ids[] = $order->user_id;
        $ids = array_unique(array_map('intval', $ids));
        return array_values(array_filter($ids, fn($id) => (int) $id !== (int) Auth::id()));
    }

    protected function getChatMessages()
    {
        return OrderChat::with([
            'sender',
            'attachments',
            'seenReceipts.receiver',
            'receipts.receiver',
            'replyTo.sender',           // REPLY RELATION LOAD KARO
            'replyTo.attachments',
        ])
            ->where('order_id', $this->orderId)
            // ->latest()
            ->take(100)
            ->get();
            // ->sortBy('created_at')
            // ->values();
    }



public function confirmDeleteMessage(int $messageId): void
{
    abort_unless(auth()->user()->hasRole('Admin'), 403);

    $this->dispatch('open-delete-message-modal', messageId: $messageId);
}

public function deleteMessage(int $messageId): void
{
    abort_unless(auth()->user()->hasRole('Admin'), 403);

    OrderChat::where('order_id', $this->orderId)
        ->where('id', $messageId)
        ->delete();

    session()->flash('success', 'Message deleted successfully.');
    $this->dispatch('chat-updated');
}

public function confirmDeleteAllMessages(): void
{
    abort_unless(auth()->user()->hasRole('Admin'), 403);

    $this->dispatch('open-delete-all-chat-modal');
}

public function deleteAllMessages(): void
{
    abort_unless(auth()->user()->hasRole('Admin'), 403);

    OrderChat::where('order_id', $this->orderId)->delete();

    session()->flash('success', 'All chat messages deleted successfully.');
    $this->dispatch('chat-updated');
}
public $isAdmin;



    public function render()
    {
        return view('livewire.order-chat-box', [
            'messages'    => $this->getChatMessages(),
            'teamMembers' => $this->teamMembers,  // computed property
        ]);
    }
}

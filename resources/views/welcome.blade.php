<x-layout title="Whisper Chat">
    <div class="flex flex-col h-screen bg-gray-100">
        <!-- Chat Header -->
        <div class="bg-white border-b border-gray-200 px-4 py-3 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-indigo-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-6a2 2 0 012-2h2m5-4v4h4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-semibold text-gray-900">Public Chat</h1>
                        <p class="text-sm text-gray-500">Everyone can see this conversation</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="flex items-center space-x-1">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-sm text-gray-600">Online</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Container -->
        <div class="flex-1 overflow-y-auto px-4 py-4 space-y-4" id="messages-container">
            @php
                $messages = \App\Models\Message::with('user')->latest()->take(50)->get()->reverse();
            @endphp

            @forelse($messages as $message)
                @php
                    $isOwnMessage = auth()->check() && $message->user_id === auth()->id();
                @endphp
                <div class="flex {{ $isOwnMessage ? 'justify-end' : 'justify-start' }}">
                    <div class="flex items-end space-x-2 max-w-xs lg:max-w-md {{ $isOwnMessage ? 'flex-row-reverse space-x-reverse' : '' }}">
                        <!-- Avatar -->
                        <div class="w-8 h-8 rounded-full {{ $isOwnMessage ? 'bg-indigo-500' : 'bg-gray-400' }} flex items-center justify-center flex-shrink-0">
                            <span class="text-xs font-medium text-white">
                                {{ strtoupper(substr($message->user->name ?? 'A', 0, 1)) }}
                            </span>
                        </div>
                        
                        <!-- Message Bubble -->
                        <div class="relative">
                            <div class="px-4 py-2 rounded-lg {{ $isOwnMessage ? 'bg-indigo-500 text-white' : 'bg-white text-gray-900 border border-gray-200' }}">
                                <p class="text-sm">{{ $message->content }}</p>
                            </div>
                            <div class="flex items-center space-x-1 mt-1 {{ $isOwnMessage ? 'justify-end' : 'justify-start' }}">
                                <span class="text-xs text-gray-500">{{ $message->user->name ?? 'Anonymous' }}</span>
                                <span class="text-xs text-gray-400">•</span>
                                <span class="text-xs text-gray-400">{{ $message->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex-1 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No messages yet</h3>
                        <p class="text-gray-500">Be the first to start the conversation!</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Message Input (Bottom) -->
        @auth
            <div class="bg-white border-t border-gray-200 px-4 py-3">
                <form id="message-form" class="flex items-end space-x-3" action="{{ route('messages.store') }}" method="post">
                    @csrf
                    <div class="flex-1 relative">
                        <textarea
                            id="message-input"
                            name="content"
                            rows="1"
                            class="block w-full pr-12 border border-gray-300 rounded-full resize-none focus:ring-indigo-500 focus:border-indigo-500 text-sm px-4 py-3"
                            placeholder="Type a message..."
                            style="min-height: 48px; max-height: 120px;"
                            required
                        ></textarea>
                        <!-- Emoji Button (Optional) -->
                        <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm7-1a1 1 0 11-2 0 1 1 0 012 0zm-.464 5.535a1 1 0 10-1.415-1.414 3 3 0 01-4.242 0 1 1 0 00-1.415 1.414 5 5 0 007.072 0z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                    <button
                        type="submit"
                        class="flex-shrink-0 w-12 h-12 bg-indigo-500 hover:bg-indigo-600 text-white rounded-full flex items-center justify-center transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </form>
            </div>
        @else
            <!-- Guest Message Input -->
            <div class="bg-white border-t border-gray-200 px-4 py-3">
                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-4 py-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Join the conversation</p>
                            <p class="text-xs text-gray-500">Sign in to send messages</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('register') }}" class="px-3 py-1.5 bg-indigo-500 text-white text-sm rounded-md hover:bg-indigo-600 transition-colors">
                            Sign Up
                        </a>
                        <a href="{{ route('login') }}" class="px-3 py-1.5 border border-gray-300 text-gray-700 text-sm rounded-md hover:bg-gray-50 transition-colors">
                            Sign In
                        </a>
                    </div>
                </div>
            </div>
        @endauth
    </div>

    @auth
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const messageForm = document.getElementById('message-form');
            const messageInput = document.getElementById('message-input');
            const messagesContainer = document.getElementById('messages-container');

            // Auto-resize textarea
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
            });

            // // Handle form submission
            // messageForm.addEventListener('submit', function(e) {
            //     e.preventDefault();
                
            //     const content = messageInput.value.trim();
            //     if (!content) return;

            //     // Disable form during submission
            //     const submitButton = messageForm.querySelector('button[type="submit"]');
            //     const originalButtonContent = submitButton.innerHTML;
            //     submitButton.disabled = true;
            //     submitButton.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';
            //     messageInput.disabled = true;

            //     // Send message
            //     fetch('{{ route("messages.store") }}', {
            //         method: 'POST',
            //         headers: {
            //             'Content-Type': 'application/json',
            //             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            //         },
            //         body: JSON.stringify({
            //             content: content
            //         })
            //     })
            //     .then(response => response.json())
            //     .then(data => {
            //         if (data.success) {
            //             messageInput.value = '';
            //             messageInput.style.height = 'auto';
            //             addMessageToChat(data.message);
            //             scrollToBottom();
            //         }
            //     })
            //     .catch(error => {
            //         console.error('Error:', error);
            //         // You can add error handling here
            //     })
            //     .finally(() => {
            //         submitButton.disabled = false;
            //         submitButton.innerHTML = originalButtonContent;
            //         messageInput.disabled = false;
            //         messageInput.focus();
            //     });
            // });

            // Handle Enter key (send message) and Shift+Enter (new line)
            messageInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    messageForm.dispatchEvent(new Event('submit'));
                }
            });

            function addMessageToChat(message) {
                const isOwnMessage = message.user_id === {{ auth()->id() }};
                const messageHtml = `
                    <div class="flex ${isOwnMessage ? 'justify-end' : 'justify-start'}">
                        <div class="flex items-end space-x-2 max-w-xs lg:max-w-md ${isOwnMessage ? 'flex-row-reverse space-x-reverse' : ''}">
                            <div class="w-8 h-8 rounded-full ${isOwnMessage ? 'bg-indigo-500' : 'bg-gray-400'} flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-medium text-white">
                                    ${message.user.name.charAt(0).toUpperCase()}
                                </span>
                            </div>
                            <div class="relative">
                                <div class="px-4 py-2 rounded-lg ${isOwnMessage ? 'bg-indigo-500 text-white' : 'bg-white text-gray-900 border border-gray-200'}">
                                    <p class="text-sm">${message.content}</p>
                                </div>
                                <div class="flex items-center space-x-1 mt-1 ${isOwnMessage ? 'justify-end' : 'justify-start'}">
                                    <span class="text-xs text-gray-500">${message.user.name}</span>
                                    <span class="text-xs text-gray-400">•</span>
                                    <span class="text-xs text-gray-400">now</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                messagesContainer.insertAdjacentHTML('beforeend', messageHtml);
            }

            function scrollToBottom() {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }

            // Auto-scroll to bottom on page load
            scrollToBottom();
            
            // Focus on input
            messageInput.focus();
        });
    </script>
    @endauth
</x-layout>
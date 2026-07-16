<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Chat RT') }}
        </h2>
    </x-slot>

    <div class="py-6" x-data="chatApp()" x-init="init()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex h-[600px]">
                
                <!-- Sidebar Kontak -->
                <div class="w-1/3 border-r border-gray-200 flex flex-col">
                    <div class="p-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-700">Kontak</h3>
                    </div>
                    <div class="flex-1 overflow-y-auto">
                        <template x-for="user in users" :key="user.id">
                            <div @click="selectUser(user)" 
                                 :class="{'bg-indigo-50 border-l-4 border-indigo-500': selectedUser && selectedUser.id === user.id, 'hover:bg-gray-50': !selectedUser || selectedUser.id !== user.id}"
                                 class="p-4 border-b border-gray-100 cursor-pointer transition flex items-center">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold uppercase mr-3">
                                    <span x-text="user.name.substring(0,2)"></span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-800" x-text="user.name"></h4>
                                    <p class="text-xs text-gray-500" x-text="user.email"></p>
                                </div>
                            </div>
                        </template>
                        <div x-show="users.length === 0" class="p-4 text-center text-gray-500 text-sm">
                            Memuat kontak...
                        </div>
                    </div>
                </div>

                <!-- Area Chat -->
                <div class="w-2/3 flex flex-col bg-gray-50">
                    <template x-if="!selectedUser">
                        <div class="flex-1 flex items-center justify-center text-gray-500 flex-col">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            <p>Pilih kontak untuk mulai mengobrol</p>
                        </div>
                    </template>

                    <template x-if="selectedUser">
                        <div class="flex-1 flex flex-col">
                            <!-- Header Chat -->
                            <div class="p-4 border-b border-gray-200 bg-white flex items-center">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold uppercase mr-3">
                                    <span x-text="selectedUser.name.substring(0,2)"></span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800" x-text="selectedUser.name"></h3>
                                </div>
                            </div>

                            <!-- List Pesan -->
                            <div class="flex-1 overflow-y-auto p-4 space-y-4" id="chat-container">
                                <template x-for="msg in messages" :key="msg.id">
                                    <div :class="msg.sender_id === authId ? 'flex justify-end' : 'flex justify-start'">
                                        <div :class="msg.sender_id === authId ? 'bg-indigo-600 text-white rounded-l-lg rounded-tr-lg' : 'bg-white border border-gray-200 text-gray-800 rounded-r-lg rounded-tl-lg'" 
                                             class="max-w-[75%] px-4 py-2 shadow-sm">
                                            <p class="text-sm" x-text="msg.pesan"></p>
                                            <div :class="msg.sender_id === authId ? 'text-indigo-200' : 'text-gray-400'" class="text-[10px] text-right mt-1" x-text="formatTime(msg.created_at)"></div>
                                        </div>
                                    </div>
                                </template>
                                <div x-show="messages.length === 0" class="text-center text-gray-400 text-sm mt-10">
                                    Belum ada pesan. Mulai sapa sekarang!
                                </div>
                            </div>

                            <!-- Form Kirim Pesan -->
                            <div class="p-4 bg-white border-t border-gray-200">
                                <form @submit.prevent="sendMessage" class="flex items-center space-x-2">
                                    <input type="text" x-model="newMessage" placeholder="Ketik pesan..." 
                                           class="flex-1 rounded-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                    <button type="submit" :disabled="!newMessage.trim()" 
                                            class="inline-flex items-center justify-center w-10 h-10 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 focus:outline-none disabled:opacity-50">
                                        <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function chatApp() {
            return {
                authId: {{ auth()->id() }},
                users: [],
                selectedUser: null,
                messages: [],
                newMessage: '',
                pollingInterval: null,
                
                init() {
                    this.fetchUsers();
                    
                    // Poll users list every 15 seconds to get updates (new users)
                    setInterval(() => {
                        this.fetchUsers();
                    }, 15000);
                },
                
                fetchUsers() {
                    fetch('/chat/users')
                        .then(res => res.json())
                        .then(data => {
                            this.users = data;
                        });
                },
                
                selectUser(user) {
                    this.selectedUser = user;
                    this.fetchMessages();
                    
                    // Clear existing polling
                    if(this.pollingInterval) clearInterval(this.pollingInterval);
                    
                    // Start polling messages for selected user every 3 seconds
                    this.pollingInterval = setInterval(() => {
                        if(this.selectedUser) this.fetchMessages(false);
                    }, 3000);
                },
                
                fetchMessages(scrollToBottom = true) {
                    if(!this.selectedUser) return;
                    
                    fetch(`/chat/messages/${this.selectedUser.id}`)
                        .then(res => res.json())
                        .then(data => {
                            const prevLength = this.messages.length;
                            this.messages = data;
                            
                            // Only scroll to bottom on initial load or if new messages arrived
                            if(scrollToBottom || this.messages.length > prevLength) {
                                setTimeout(() => {
                                    const container = document.getElementById('chat-container');
                                    if(container) container.scrollTop = container.scrollHeight;
                                }, 100);
                            }
                        });
                },
                
                sendMessage() {
                    if(!this.newMessage.trim() || !this.selectedUser) return;
                    
                    const msg = this.newMessage;
                    this.newMessage = ''; // clear input early
                    
                    fetch('/chat/send', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            receiver_id: this.selectedUser.id,
                            pesan: msg
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.messages.push(data);
                        setTimeout(() => {
                            const container = document.getElementById('chat-container');
                            if(container) container.scrollTop = container.scrollHeight;
                        }, 50);
                    });
                },
                
                formatTime(datetimeString) {
                    const date = new Date(datetimeString);
                    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                }
            }
        }
    </script>
    @endpush
</x-app-layout>

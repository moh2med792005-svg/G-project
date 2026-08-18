<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('AI Career Assistant') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col" style="height: 70vh;">
                
                <!-- Chat History -->
                <div id="chat-box" class="flex-1 p-6 overflow-y-auto space-y-4 bg-gray-50">
                    <div class="flex">
                        <div class="bg-indigo-100 text-indigo-900 rounded-lg p-4 max-w-[80%]">
                            <p class="font-semibold text-sm mb-1">AI JobHub Assistant</p>
                            <p>Hello {{ auth()->user()->name }}! I'm your AI career assistant. Ask me anything about improving your resume, preparing for interviews, or finding the right job based on your skills.</p>
                        </div>
                    </div>
                </div>

                <!-- Chat Input -->
                <div class="p-4 bg-white border-t border-gray-200">
                    <form id="chat-form" class="flex gap-2">
                        <input type="text" id="question" class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Type your question here..." required autocomplete="off">
                        <button type="submit" id="submit-btn" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Send
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatForm = document.getElementById('chat-form');
            const chatBox = document.getElementById('chat-box');
            const questionInput = document.getElementById('question');
            const submitBtn = document.getElementById('submit-btn');

            chatForm.addEventListener('submit', function (e) {
                e.preventDefault();
                
                const question = questionInput.value.trim();
                if (!question) return;

                // Append user message
                const userHtml = `
                    <div class="flex justify-end">
                        <div class="bg-blue-600 text-white rounded-lg p-4 max-w-[80%]">
                            <p>${escapeHtml(question)}</p>
                        </div>
                    </div>
                `;
                chatBox.insertAdjacentHTML('beforeend', userHtml);
                chatBox.scrollTop = chatBox.scrollHeight;

                questionInput.value = '';
                questionInput.disabled = true;
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Thinking...';

                // Append loading message
                const loadingId = 'loading-' + Date.now();
                const aiLoadingHtml = `
                    <div id="${loadingId}" class="flex">
                        <div class="bg-indigo-100 text-indigo-900 rounded-lg p-4 max-w-[80%]">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce"></div>
                                <div class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                                <div class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                            </div>
                        </div>
                    </div>
                `;
                chatBox.insertAdjacentHTML('beforeend', aiLoadingHtml);
                chatBox.scrollTop = chatBox.scrollHeight;

                fetch("{{ route('candidate.ai-assistant.ask') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ question: question })
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById(loadingId).remove();
                    
                    const aiHtml = `
                        <div class="flex">
                            <div class="bg-indigo-100 text-indigo-900 rounded-lg p-4 max-w-[80%] prose prose-indigo text-sm">
                                ${data.answer}
                            </div>
                        </div>
                    `;
                    chatBox.insertAdjacentHTML('beforeend', aiHtml);
                    chatBox.scrollTop = chatBox.scrollHeight;
                })
                .catch(error => {
                    document.getElementById(loadingId).remove();
                    
                    const errorHtml = `
                        <div class="flex">
                            <div class="bg-red-100 text-red-900 rounded-lg p-4 max-w-[80%] text-sm">
                                Sorry, there was an error processing your request. Please try again.
                            </div>
                        </div>
                    `;
                    chatBox.insertAdjacentHTML('beforeend', errorHtml);
                    chatBox.scrollTop = chatBox.scrollHeight;
                })
                .finally(() => {
                    questionInput.disabled = false;
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Send';
                    questionInput.focus();
                });
            });

            function escapeHtml(unsafe) {
                return unsafe
                     .replace(/&/g, "&amp;")
                     .replace(/</g, "&lt;")
                     .replace(/>/g, "&gt;")
                     .replace(/"/g, "&quot;")
                     .replace(/'/g, "&#039;");
            }
        });
    </script>
</x-app-layout>

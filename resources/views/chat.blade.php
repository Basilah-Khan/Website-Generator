@extends('layouts.app')

@section('content')
<div class="row g-0 chat-container h-100 shadow-lg overflow-hidden" id="main-container">
    <!-- Left Sidebar: History -->
    <div class="col-auto bg-dark border-end border-secondary d-flex flex-column transition-all" id="sidebar" style="width: 300px; --sidebar-width: 300px;">
        <!-- Sidebar Header with Logo and Toggle -->
        <div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center sidebar-header">
            <div class="logo-container d-flex align-items-center">
                <span class="fs-4 me-2">🚀</span>
                <span class="text-white fw-bold logo-text">AI Builder</span>
            </div>
            <button class="btn btn-sm text-secondary p-0" id="sidebar-toggle" title="Toggle Sidebar">
                <i class="bi bi-layout-sidebar fs-5"></i>
            </button>
        </div>

        <!-- History Content -->
        <div class="flex-grow-1 overflow-auto p-2 history-sidebar">
            <div class="history-label text-secondary small px-3 mb-2 opacity-50 fw-bold mt-2">CHAT HISTORY</div>
            <div id="history-list">
                @forelse($groupedMessages->sortByDesc(fn($m, $date) => $date) as $date => $messages)
                    @php
                        $displayDate = \Carbon\Carbon::parse($date);
                        if ($displayDate->isToday()) $label = 'Today';
                        elseif ($displayDate->isYesterday()) $label = 'Yesterday';
                        else $label = $displayDate->format('M d, Y');
                    @endphp
                    <div class="history-item p-3 mb-1 rounded-3 text-secondary d-flex align-items-center" onclick="scrollToDate('{{ $date }}')" id="history-{{ $date }}">
                        <i class="bi bi-chat-left text-secondary opacity-50 me-2 history-icon"></i>
                        <div class="text-truncate history-text">
                            <div class="small fw-bold text-light opacity-75">{{ $label }}</div>
                            <div class="small opacity-50 h-item-msg">{{ $messages->last()->message }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-secondary text-center p-4 small opacity-50 history-text no-history">
                        No history
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Sidebar Footer with Logout & User Name -->
        <div class="p-3 border-top border-secondary mt-auto">
            @auth
                <form action="{{ route('logout') }}" method="POST" class="w-100 logout-form">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link p-0 text-secondary logout-btn w-100 text-start d-flex align-items-center px-2" title="Logout">
                        <i class="bi bi-box-arrow-right fs-4 me-2"></i>
                        <span class="logout-user-name text-white small text-truncate fw-semibold">{{ Auth::user()->name }}</span>
                    </button>
                </form>
            @endauth
        </div>
    </div>

    <!-- Right Column: Chat Window -->
    <div class="col bg-white d-flex flex-column h-100 position-relative">
        <div id="chat-window" class="flex-grow-1 overflow-auto p-4" style="background: #ffffff; padding-bottom: 200px !important;">
            @if($groupedMessages->isEmpty())
                <div class="welcome-screen h-100 d-flex flex-column align-items-center justify-content-center text-center p-5">
                    <div class="display-1 mb-4">🚀</div>
                    <h1 class="fw-bold mb-3">AI Website Builder</h1>
                    <p class="text-muted mb-5 fs-5" style="max-width: 600px;">Tell me what kind of website you need, and I'll generate the code and design for you instantly.</p>
                    <div class="row g-3 w-100" style="max-width: 700px;">
                        <div class="col-md-4">
                            <div class="p-3 border rounded-4 shadow-sm hover-lift cursor-pointer bg-light" onclick="fillPrompt('Modern Law Firm Website')">
                                <i class="bi bi-balance-scale fs-3 text-primary mb-2 d-block"></i>
                                <div class="small fw-bold">Law Firm</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-4 shadow-sm hover-lift cursor-pointer bg-light" onclick="fillPrompt('Luxury Spa and Wellness center')">
                                <i class="bi bi-droplet fs-3 text-primary mb-2 d-block"></i>
                                <div class="small fw-bold">Spa & Wellness</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-4 shadow-sm hover-lift cursor-pointer bg-light" onclick="fillPrompt('Creative Portfolio for UI/UX Designer')">
                                <i class="bi bi-palette fs-3 text-primary mb-2 d-block"></i>
                                <div class="small fw-bold">Portfolio</div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                @foreach($groupedMessages as $date => $messages)
                    <div id="date-{{ $date }}" class="date-group">
                        <div class="text-center my-4">
                            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill font-monospace small">
                                {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}
                            </span>
                        </div>
                        @foreach($messages as $msg)
                            <div class="chat-bubble {{ $msg->role }} mb-4 @if($msg->role === 'user') d-flex flex-column align-items-end @endif">
                                <div class="d-flex align-items-start @if($msg->role === 'user') flex-row-reverse @endif">
                                    <div class="avatar ms-2 me-2 @if($msg->role === 'user') bg-primary @else bg-dark @endif text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; flex-shrink: 0;">
                                        @if($msg->role === 'user') <i class="bi bi-person-fill fs-5"></i> @else <i class="bi bi-robot fs-5"></i> @endif
                                    </div>
                                    <div class="bubble-content p-3 px-4 rounded-4 shadow-sm @if($msg->role === 'user') bg-primary text-white @else bg-light border @endif" style="max-width: 80%; line-height: 1.6;">
                                        {!! nl2br(e($msg->message)) !!}
                                    </div>
                                </div>
                                <small class="text-muted mt-2 opacity-75 @if($msg->role === 'user') me-5 @else ms-5 @endif">
                                    {{ $msg->created_at->format('H:i') }}
                                </small>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Chat Input Area -->
        <div class="p-3 p-md-4 bg-white border-top position-absolute bottom-0 start-0 w-100 d-flex justify-content-center" style="z-index: 1000;" id="input-area">
            <div class="w-100" style="max-width: 800px;">
                <div id="loading-indicator" class="pb-3 text-primary small d-none animate-pulse text-center">
                    <span class="spinner-grow spinner-grow-sm me-2" role="status"></span>
                    AI is generating your website...
                </div>
                <form id="chat-form" class="position-relative">
                    <input type="text" id="message-input" name="message" class="form-control border shadow-lg bg-white p-3 p-md-4 ps-4 rounded-4 fs-5" placeholder="Send a message..." required autocomplete="off" style="padding-right: 80px; border-color: #dee2e6 !important;">
                    <button class="btn btn-dark btn-icon rounded-3 position-absolute" type="submit" style="right: 15px; top: 50%; transform: translateY(-50%); width: 45px; height: 45px; padding: 0;">
                        <i class="bi bi-arrow-up fs-4"></i>
                    </button>
                </form>
                <p class="text-center text-muted x-small mt-2 mb-0 opacity-50">Built by AI Website Builder • Free preview</p>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-all { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .cursor-pointer { cursor: pointer; }
    
    /* Sidebar Collapsed Styles */
    #sidebar.collapsed { width: 70px !important; --sidebar-width: 70px; }
    #sidebar.collapsed .logo-text,
    #sidebar.collapsed .history-text,
    #sidebar.collapsed .history-label,
    #sidebar.collapsed .logout-user-name { display: none !important; }
    
    #sidebar.collapsed .sidebar-header { justify-content: center !important; }
    #sidebar.collapsed .logo-container span:first-child { margin-right: 0 !important; }
    #sidebar.collapsed .history-icon { margin-right: 0 !important; font-size: 1.2rem; }
    #sidebar.collapsed .history-item { justify-content: center; padding: 1rem 0 !important; }
    #sidebar.collapsed .logout-btn { justify-content: center; padding: 0.5rem 0 !important; }
    
    /* Main Layout */
    .history-item { cursor: pointer; transition: all 0.1s ease; }
    .history-item:hover { background: rgba(255,255,255,0.1) !important; color: #fff !important; }
    .history-item.active { background: rgba(255,255,255,0.15) !important; color: #fff !important; }
    
    #chat-window { scroll-behavior: smooth; }
    .hover-lift { transition: transform 0.2s, box-shadow 0.2s; }
    .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important; }
    .animate-pulse { animation: pulse 2s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    
    /* Custom Scrollbar */
    .overflow-auto::-webkit-scrollbar { width: 6px; }
    .overflow-auto::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 10px; }
    .bg-dark.overflow-auto::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        #sidebar { position: fixed; height: 100%; z-index: 2000; left: 0; }
        #sidebar.collapsed { left: -70px; }
        .row.g-0 > .col { width: 100%; }
        #message-input { font-size: 1rem; padding: 1rem !important; }
    }
</style>

<script>
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebar-toggle');
    const chatWindow = document.getElementById('chat-window');
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const loadingIndicator = document.getElementById('loading-indicator');
    const historyList = document.getElementById('history-list');

    // Sidebar Toggle Logic
    toggle.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
    });

    const scrollToBottom = () => {
        chatWindow.scrollTop = chatWindow.scrollHeight;
    }
    window.onload = scrollToBottom;

    function scrollToDate(date) {
        const el = document.getElementById('date-' + date);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth' });
            document.querySelectorAll('.history-item').forEach(item => item.classList.remove('active'));
            const histItem = document.getElementById('history-' + date);
            if (histItem) histItem.classList.add('active');
        }
    }

    function fillPrompt(text) {
        messageInput.value = text;
        messageInput.focus();
    }

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = messageInput.value.trim();
        if (!message) return;

        const welcome = document.querySelector('.welcome-screen');
        if (welcome) welcome.remove();

        appendBubble('user', message);
        updateHistorySidebar(message);
        messageInput.value = '';
        loadingIndicator.classList.remove('d-none');
        scrollToBottom();

        try {
            const response = await fetch('{{ route("chat.send") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ message })
            });

            const data = await response.json();
            loadingIndicator.classList.add('d-none');
            appendBubble('assistant', data.message, data.website_id);
            scrollToBottom();
        } catch (error) {
            console.error('Error:', error);
            loadingIndicator.classList.add('d-none');
            appendBubble('assistant', 'Sorry, something went wrong.');
        }
    });

    function updateHistorySidebar(message) {
        const today = new Date().toISOString().split('T')[0];
        let todayItem = document.getElementById('history-' + today);
        const noHistory = document.querySelector('.no-history');
        if (noHistory) noHistory.remove();

        if (todayItem) {
            todayItem.querySelector('.h-item-msg').textContent = message;
            // Move to top
            historyList.prepend(todayItem);
        } else {
            const div = document.createElement('div');
            div.className = 'history-item p-3 mb-1 rounded-3 text-secondary d-flex align-items-center active';
            div.id = 'history-' + today;
            div.onclick = () => scrollToDate(today);
            div.innerHTML = `
                <i class="bi bi-chat-left text-secondary opacity-50 me-2 history-icon"></i>
                <div class="text-truncate history-text">
                    <div class="small fw-bold text-light opacity-75">Today</div>
                    <div class="small opacity-50 h-item-msg">${message}</div>
                </div>
            `;
            historyList.prepend(div);
        }
    }

    function appendBubble(role, text, websiteId = null) {
        const today = new Date().toISOString().split('T')[0];
        const dateId = 'date-' + today;
        let container = document.getElementById(dateId);
        
        if (!container) {
            container = document.createElement('div');
            container.id = dateId;
            container.className = 'date-group';
            container.innerHTML = `<div class="text-center my-4"><span class="badge bg-light text-secondary border px-3 py-2 rounded-pill font-monospace small">Today</span></div>`;
            chatWindow.appendChild(container);
        }

        const div = document.createElement('div');
        div.className = `chat-bubble ${role} mb-4 ${role === 'user' ? 'd-flex flex-column align-items-end' : ''}`;
        
        let websiteHtml = '';
        if (websiteId) {
            websiteHtml = `
                <div class="mt-3">
                    <a href="/websites/${websiteId}/preview" target="_blank" class="btn btn-sm btn-light border shadow-sm px-3"><i class="bi bi-eye me-1"></i> Preview</a>
                    <a href="/websites/${websiteId}/download" class="btn btn-sm btn-light border shadow-sm px-3 ms-2"><i class="bi bi-download me-1"></i> Download</a>
                </div>
            `;
        }

        div.innerHTML = `
            <div class="d-flex align-items-start ${role === 'user' ? 'flex-row-reverse' : ''}">
                <div class="avatar ms-2 me-2 ${role === 'user' ? 'bg-primary' : 'bg-dark'} text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; flex-shrink: 0;">
                    <i class="bi ${role === 'user' ? 'bi-person-fill fs-5' : 'bi-robot fs-5'}"></i>
                </div>
                <div class="bubble-content p-3 px-4 rounded-4 shadow-sm ${role === 'user' ? 'bg-primary text-white' : 'bg-light border'}" style="max-width: 80%; line-height: 1.6;">
                    ${text.replace(/\n/g, '<br>')}
                    ${websiteHtml}
                </div>
            </div>
            <small class="text-muted mt-2 opacity-75 ${role === 'user' ? 'me-5' : 'ms-5'}">Just now</small>
        `;
        container.appendChild(div);
    }
</script>
@endsection

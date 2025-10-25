    <!-- Modal Overlay -->
    <div id="modal-overlay"
        class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity z-20"
        aria-hidden="true"></div>

    <!-- Remove Bookmark Modal -->
    <section id="modal"
        class="fixed bottom-0 left-0 w-full max-w-xl mx-auto bg-white rounded-t-3xl shadow-lg p-4 pb-6 translate-y-full transition-transform z-30"
        role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-desc">
        <div class="drag-indicator"></div>
        <div id="modal-content" class="flex space-x-4 p-4 bg-gray-50 rounded-xl shadow">
            <img id="modal-image" src="" alt="" class="w-24 h-24 object-cover rounded-lg flex-shrink-0"
                onerror="this.style.display='none'" />
            <div class="flex flex-col flex-grow justify-between">
                <h3 id="modal-title" class="font-semibold text-gray-900 text-lg leading-snug line-clamp-2"></h3>
                <div class="flex items-center space-x-2 text-xs text-gray-500 mt-2 select-none">
                    <span class="font-bold text-red-600 flex items-center space-x-1">
                        <img id="modal-source-logo" src="https://placehold.co/20x20" alt="Source logo"
                            class="w-4 h-4 rounded-full" />
                        <span id="modal-source-name"></span>
                    </span>
                    <span id="modal-category"
                        class="category-tag border border-red-400 text-red-400 rounded-full px-2 py-0.5 select-none"></span>
                </div>
                <div class="flex items-center mt-2 space-x-6 text-xs text-gray-500 select-none">
                    <div class="flex items-center space-x-1">
                        <svg class="h-4 w-4 text-red-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path
                                d="M3.172 10l4.95-4.95a1 1 0 011.415 0L16.485 10l-6.95 6.95a1 1 0 01-1.414 0L3.172 10z" />
                        </svg>
                        <span id="modal-likes"></span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <svg class="h-4 w-4 text-gray-700" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 8h10M7 12h6m-2 8l4-4H5a2 2 0 01-2-2V6c0-1.105.895-2 2-2h14a2 2 0 012 2v10a2 2 0 01-2 2H7z" />
                        </svg>
                        <span id="modal-comments"></span>
                    </div>
                    <button aria-label="Bookmark this article" class="bookmark-btn ml-auto text-red-400" disabled>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5 3a2 2 0 00-2 2v16l9-5 9 5V5a2 2 0 00-2-2H5z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <p id="modal-desc" class="mt-6 text-center text-gray-700 font-medium">
            Remove from your bookmark?
        </p>
        <div class="mt-6 flex justify-around gap-6">
            <button id="cancel-btn"
                class="px-8 py-2 rounded-full border border-red-400 text-red-400 font-semibold hover:bg-red-50 transition">
                Cancel
            </button>
            <button id="remove-btn"
                class="px-8 py-2 rounded-full bg-gradient-to-r from-red-400 to-red-500 text-white font-semibold hover:brightness-110 transition">
                Yes, Remove
            </button>
        </div>
    </section>

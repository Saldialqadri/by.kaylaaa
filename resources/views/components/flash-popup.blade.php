@if (session('success'))
    <div id="flash-success-popup" class="no-print fixed inset-0 z-50 bg-black/45 backdrop-blur-xs flex items-center justify-center p-4" onclick="this.remove()">
        <div class="bg-white rounded-3xl border border-emerald-100 shadow-2xl max-w-sm w-full p-6 text-center space-y-4" onclick="event.stopPropagation()">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-[#1F2033]">Berhasil!</h3>
                <p class="text-sm text-gray-600 mt-1">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="document.getElementById('flash-success-popup')?.remove()" class="w-full py-2.5 rounded-full bg-[#0F3325] hover:bg-[#164835] text-white text-sm font-semibold transition cursor-pointer">
                OK
            </button>
        </div>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('flash-success-popup')?.remove();
        }, 4000);
    </script>
@endif

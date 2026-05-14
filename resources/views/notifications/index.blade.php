<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                    Notifikasi
                </h1>
                <p class="text-sm text-gray-500 mt-1 dark:text-gray-300">
                    Daftar notifikasi akun Anda
                </p>
            </div>
            <div class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">
                {{ auth()->user()->unreadNotifications->count() }}
                Belum Dibaca
            </div>
        </div>
        <div class="space-y-4">
            @forelse ($notifications as $notification)
                <div class="bg-white shadow-md rounded-2xl p-5 border border-gray-100 hover:shadow-lg transition duration-300 dark:bg-gray-800 border-gray-800">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                                {{ $notification->data['title'] }}
                            </h2>
                            <p class="text-gray-600 mt-2 dark:text-gray-200">
                                {{ $notification->data['message'] }}
                            </p>
                            <p class="text-xs text-gray-400 mt-3 dark:text-gray-100">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <div>
                            @if ($notification->read_at)
                                <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                                    Sudah Dibaca
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-3 py-1 rounded-full">
                                    Belum Dibaca
                                </span>
                            @endif
                        </div>
                    </div>

                    @if (!$notification->read_at)
                        <div class="mt-4">
                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition duration-200">
                                    Tandai Dibaca
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

            @empty
                <div class="bg-white rounded-2xl shadow p-8 text-center">
                    <div class="text-5xl mb-4">
                        🔔
                    </div>

                    <h2 class="text-xl font-semibold text-gray-700">
                        Tidak ada notifikasi
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Semua notifikasi akan muncul di sini.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</x-app-layout>

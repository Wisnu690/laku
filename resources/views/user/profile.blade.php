<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Pengaturan Profil</h2>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            
                            <div class="col-span-1 flex flex-col items-center text-center">
                                <div class="relative w-40 h-40 mb-4">
                                    @if($user->profile && $user->profile->avatar)
                                        <img src="{{ asset('storage/' . $user->profile->avatar) }}" class="w-full h-full object-cover rounded-full border-4 border-yellow-100 shadow-md">
                                    @else
                                        <div class="w-full h-full bg-yellow-100 text-yellow-600 flex items-center justify-center rounded-full text-4xl font-bold border-4 border-white shadow-md">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    @endif
                                    
                                    <label for="avatar" class="absolute bottom-2 right-2 bg-white p-2 rounded-full shadow-lg border border-gray-200 cursor-pointer hover:bg-gray-50 transition">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </label>
                                    <input type="file" name="avatar" id="avatar" class="hidden">
                                </div>
                            </div>

                            <div class="col-span-1 md:col-span-2 space-y-6">
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 shadow-sm transition">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-lg border-gray-200 bg-gray-100 text-gray-500 shadow-sm cursor-not-allowed">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                                    {{-- Perhatikan penggunaan null coalescing operator (??) untuk menghindari error jika profile belum ada --}}
                                    <input type="text" name="phone" value="{{ old('phone', $user->profile->phone ?? '') }}" placeholder="0812..." class="w-full rounded-lg border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 shadow-sm transition">
                                </div>

                                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                                    <label class="block text-sm font-bold text-yellow-800 mb-2">Upload CV / Resume (PDF)</label>
                                    
                                    @if($user->profile && $user->profile->cv_path)
                                        <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-yellow-100 mb-3">
                                            <div class="flex items-center text-yellow-700">
                                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                <span class="text-sm font-medium">CV Tersimpan</span>
                                            </div>
                                            {{-- Link download/view CV --}}
                                            <a href="{{ asset('storage/' . $user->profile->cv_path) }}" target="_blank" class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1 rounded hover:bg-yellow-200 transition">Lihat</a>
                                        </div>
                                    @endif

                                    {{-- Name input harus sama dengan controller: cv_path --}}
                                    <input type="file" name="cv_path" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-100 file:text-yellow-700 hover:file:bg-yellow-200 cursor-pointer">
                                </div>

                                <div class="flex justify-end pt-4">
                                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-yellow-200 transition">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
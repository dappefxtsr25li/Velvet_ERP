<x-guest-layout>
    <div class="flex h-screen w-full overflow-hidden">

        <div class="w-full md:w-1/2 bg-white flex items-center justify-center p-8 md:p-12 overflow-y-auto">
            <div class="w-full max-w-md space-y-8">

                <div class="text-center md:text-left">
                    <h2 class="text-3xl font-bold text-gray-900">Buat Akun Baru 🌟</h2>
                    <p class="text-gray-500 mt-2">Daftarkan diri Anda untuk akses sistem produksi.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input id="name" name="name" type="text" required autofocus autocomplete="name"
                            class="mt-1 block w-full border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 sm:text-sm py-3 transition"
                            placeholder="John Doe" value="{{ old('name') }}">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                        <input id="email" name="email" type="email" required autocomplete="username"
                            class="mt-1 block w-full border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 sm:text-sm py-3 transition"
                            placeholder="nama@velvet.com" value="{{ old('email') }}">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            class="mt-1 block w-full border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 sm:text-sm py-3 transition"
                            placeholder="Minimal 8 karakter">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Ulangi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                            class="mt-1 block w-full border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 sm:text-sm py-3 transition"
                            placeholder="Ketik ulang sandi">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div>
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition transform hover:-translate-y-0.5">
                            DAFTAR SEKARANG
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="text-sm text-gray-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-medium text-gray-900 hover:text-red-600 hover:underline">
                            Login di sini
                        </a>
                    </p>
                </div>

            </div>
        </div>

        <div class="hidden md:flex w-1/2 bg-gray-900 relative items-center justify-center p-12 overflow-hidden text-white">
            <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23b91c1c\' fill-opacity=\'1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E');"></div>

            <div class="relative z-10 text-center max-w-lg">
                <h1 class="text-3xl font-bold mb-4">Bergabung dengan Tim Produksi</h1>
                <p class="text-gray-400 leading-relaxed">
                    "Kualitas adalah prioritas utama kami. Bersama Velvet ERP, mari ciptakan produk fashion terbaik dengan efisiensi tinggi."
                </p>
            </div>
        </div>

    </div>
</x-guest-layout>

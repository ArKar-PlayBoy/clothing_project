<x-guest-layout>
    <div class="mb-12">
        <h2 class="font-display text-3xl text-white font-bold tracking-tighter uppercase italic">Access Vault</h2>
        <p class="font-sans font-black text-[10px] text-white/30 tracking-widest uppercase mt-4">Authorization Required</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-10">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-sans font-black text-[10px] text-white tracking-widest uppercase mb-4 italic">Identity</label>
            <input id="email" class="block w-full bg-black border-2 border-white/10 text-white px-6 py-5 font-sans font-bold text-sm focus:ring-0 focus:border-white transition-all placeholder:text-white/5 uppercase" 
                   type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="EMAIL@VAULT.COM" />
            <x-input-error :messages="$errors->get('email')" class="mt-3 font-sans font-bold text-[10px] text-red-600 uppercase tracking-widest" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <label for="password" class="block font-sans font-black text-[10px] text-white tracking-widest uppercase mb-4 italic">Security Key</label>
            <input id="password" class="block w-full bg-black border-2 border-white/10 text-white px-6 py-5 font-sans font-bold text-sm focus:ring-0 focus:border-white transition-all placeholder:text-white/5"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-3 font-sans font-bold text-[10px] text-red-600 uppercase tracking-widest" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-6">
            <label for="remember_me" class="inline-flex items-center group cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded-none bg-black border-2 border-white/10 text-white focus:ring-0 focus:ring-offset-0 w-5 h-5" name="remember">
                <span class="ms-4 font-sans font-black text-[10px] text-white/40 tracking-widest uppercase group-hover:text-white transition-colors">Persistent Connection</span>
            </label>
        </div>

        <div class="flex flex-col gap-8 mt-12">
            <button type="submit" class="w-full bg-white text-black py-6 font-display font-bold text-sm tracking-[0.5em] uppercase hover:bg-neutral-200 transition-all italic">
                Enter Vault
            </button>

            @if (Route::has('password.request'))
                <a class="text-center font-sans font-black text-[10px] text-white/20 hover:text-white tracking-widest uppercase transition-all italic" href="{{ route('password.request') }}">
                    Recover Access Key?
                </a>
            @endif
        </div>

        <div class="pt-12 border-t-2 border-white/5 text-center">
             <p class="font-sans font-black text-[10px] text-white/20 tracking-widest uppercase mb-6">No Credentials?</p>
             <a href="{{ route('register') }}" class="font-sans font-black text-xs text-white tracking-widest uppercase border-b-4 border-white pb-2 italic hover:opacity-50 transition-all">
                 Initialize Profile
             </a>
        </div>
    </form>
</x-guest-layout>

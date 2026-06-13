<x-guest-layout>
    <div class="mb-12">
        <h2 class="font-display text-3xl text-white font-bold tracking-tighter uppercase italic">Register</h2>
        <p class="font-sans font-black text-[10px] text-white/30 tracking-widest uppercase mt-4">Initialization Required</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-8">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block font-sans font-black text-[10px] text-white tracking-widest uppercase mb-4 italic">Identity Name</label>
            <input id="name" class="block w-full bg-black border-2 border-white/10 text-white px-6 py-5 font-sans font-bold text-sm focus:ring-0 focus:border-white transition-all placeholder:text-white/5 uppercase" 
                   type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="FULL NAME" />
            <x-input-error :messages="$errors->get('name')" class="mt-3 font-sans font-bold text-[10px] text-red-600 uppercase tracking-widest" />
        </div>

        <!-- Email Address -->
        <div class="mt-6">
            <label for="email" class="block font-sans font-black text-[10px] text-white tracking-widest uppercase mb-4 italic">Email Nexus</label>
            <input id="email" class="block w-full bg-black border-2 border-white/10 text-white px-6 py-5 font-sans font-bold text-sm focus:ring-0 focus:border-white transition-all placeholder:text-white/5 uppercase" 
                   type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="EMAIL@VAULT.COM" />
            <x-input-error :messages="$errors->get('email')" class="mt-3 font-sans font-bold text-[10px] text-red-600 uppercase tracking-widest" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <label for="password" class="block font-sans font-black text-[10px] text-white tracking-widest uppercase mb-4 italic">Access Key</label>
            <input id="password" class="block w-full bg-black border-2 border-white/10 text-white px-6 py-5 font-sans font-bold text-sm focus:ring-0 focus:border-white transition-all placeholder:text-white/5"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="MIN 8 CHARS" />
            <x-input-error :messages="$errors->get('password')" class="mt-3 font-sans font-bold text-[10px] text-red-600 uppercase tracking-widest" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-6">
            <label for="password_confirmation" class="block font-sans font-black text-[10px] text-white tracking-widest uppercase mb-4 italic">Verify Key</label>
            <input id="password_confirmation" class="block w-full bg-black border-2 border-white/10 text-white px-6 py-5 font-sans font-bold text-sm focus:ring-0 focus:border-white transition-all placeholder:text-white/5"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" placeholder="RE-ENTER" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-3 font-sans font-bold text-[10px] text-red-600 uppercase tracking-widest" />
        </div>

        <div class="flex flex-col gap-8 mt-12">
            <button type="submit" class="w-full bg-white text-black py-6 font-display font-bold text-sm tracking-[0.5em] uppercase hover:bg-neutral-200 transition-all italic">
                Initialize Profile
            </button>

            <div class="pt-12 border-t-2 border-white/5 text-center">
                <p class="font-sans font-black text-[10px] text-white/20 tracking-widest uppercase mb-6">Already Cleared?</p>
                <a href="{{ route('login') }}" class="font-sans font-black text-xs text-white tracking-widest uppercase border-b-4 border-white pb-2 italic hover:opacity-50 transition-all">
                    Enter Vault
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>

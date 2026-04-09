<x-guest-layout>
	 <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Contact Us') }}
        </h2>
		@if (session('status') === 'contact-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 text-center"
                >{{ __('Saved') }}</p>
            @endif
    <form method="POST" action="{{ route('contact') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
		
		
		<!-- Mobile Address -->
        <div class="mt-4">
            <x-input-label for="mobile" :value="__('Mobile')" />
            <x-text-input id="mobile" class="block mt-1 w-full" type="text" name="mobile" :value="old('mobile')" required autocomplete="mobile" />
            <x-input-error :messages="$errors->get('mobile')" class="mt-2" />
        </div>
		
		<!-- Message Address -->
        <div class="mt-4">
            <x-input-label for="message" :value="__('Message')" />
            <x-text-input id="message" class="block mt-1 w-full" type="text" name="message" :value="old('message')" required autocomplete="message" />
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
        </div>

     

        <div class="flex items-center justify-end mt-4">  
            <x-primary-button class="ms-4">{{ __('Submit') }}</x-primary-button>                
				
			
        </div>
    </form>
</x-guest-layout>

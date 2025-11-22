<x-layouts.main>
     <x-slot:title>
        Custom Title
    </x-slot>

    <div style="font-family: sans-serif; padding: 20px;">
        <h1>Welcome to Laravel!</h1>
        <p>{{ $name }}</p>
        @include('for')
        <div>
            
            <x-forms.button--view class="alert">
                Saqlash 3
            </x-forms.button--view>
        </div>
    </div>
    </x-layouts.main> 




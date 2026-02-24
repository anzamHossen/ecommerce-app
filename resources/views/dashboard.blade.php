<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
@if(session('sso_token'))
<script>
    // Open Foodpanda in a new tab and send SSO token
    var ssoWindow = window.open(
        "http://127.0.0.1:8001/sso-login?token={{ session('sso_token') }}",
        "_blank"
    );

    if (ssoWindow) {
        ssoWindow.focus();
    }
</script>
@endif

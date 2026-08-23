<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('Demo Page') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    {{-- Header --}}
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex items-center justify-between">

                {{-- Logo --}}
                <div>
                    <a href="/" class="text-2xl font-bold text-gray-800">
                        {{ __('My Website') }}
                    </a>
                </div>

                {{-- Language Dropdown --}}
                <div class="relative">

                    <button type="button" onclick="toggleLanguageDropdown()"
                        class="flex items-center gap-2 px-4 py-2 bg-gray-100
               hover:bg-gray-200 rounded-lg border">

                        <span>🌐</span>

                        <span>
                            @switch(currentLanguage())
                                @case('bn')
                                    বাংলা
                                @break

                                @case('ar')
                                    العربية
                                @break

                                @default
                                    English
                            @endswitch
                        </span>

                        <span>▼</span>
                    </button>

                    <div id="languageDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg z-50">
                        {{-- English --}}
                        <a href="{{ route('change.language', 'en') }}" class="block px-4 py-3 hover:bg-gray-100 {{ currentLanguage() === 'en' ? 'bg-gray-50 font-semibold' : '' }}">
                            🇬🇧 English
                            @if (currentLanguage() === 'en')
                                <span class="float-right">✓</span>
                            @endif
                        </a>

                        {{-- Bangla --}}
                        <a href="{{ route('change.language', 'bn') }}" class="block px-4 py-3 hover:bg-gray-100 {{ currentLanguage() === 'bn' ? 'bg-gray-50 font-semibold' : '' }}">
                            🇧🇩 বাংলা
                            @if (currentLanguage() === 'bn')
                                <span class="float-right">✓</span>
                            @endif
                        </a>

                        {{-- Arabic --}}
                        <a href="{{ route('change.language', 'ar') }}" class="block px-4 py-3 hover:bg-gray-100 {{ currentLanguage() === 'ar' ? 'bg-gray-50 font-semibold' : '' }}">
                            🇸🇦 العربية
                            @if (currentLanguage() === 'ar')
                                <span class="float-right">✓</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>


    {{-- Content --}}
    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="bg-white rounded-xl shadow p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                {{ __('Welcome to our website') }}
            </h1>

            <p class="text-gray-600 mb-6">
                {{ __('This is a demo page for Laravel multilingual translation.') }}
            </p>


            <div class="grid md:grid-cols-3 gap-6">

                {{-- Card 1 --}}
                <div class="border rounded-lg p-6">

                    <h2 class="text-xl font-semibold mb-3">
                        {{ __('Home') }}
                    </h2>

                    <p class="text-gray-600">
                        {{ __('Welcome to the home page.') }}
                    </p>

                </div>


                {{-- Card 2 --}}
                <div class="border rounded-lg p-6">

                    <h2 class="text-xl font-semibold mb-3">
                        {{ __('About Us') }}
                    </h2>

                    <p class="text-gray-600">
                        {{ __('Learn more about our company.') }}
                    </p>

                </div>


                {{-- Card 3 --}}
                <div class="border rounded-lg p-6">

                    <h2 class="text-xl font-semibold mb-3">
                        {{ __('Contact Us') }}
                    </h2>

                    <p class="text-gray-600">
                        {{ __('Feel free to contact us anytime.') }}
                    </p>

                </div>

            </div>

        </div>

    </main>


    <script>
        function toggleLanguageDropdown() {
            document
                .getElementById('languageDropdown')
                .classList.toggle('hidden');
        }

        document.addEventListener('click', function (event) {

            const dropdown = document.getElementById('languageDropdown');

            if (
                !dropdown.contains(event.target) &&
                !event.target.closest('button')
            ) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>

</html>

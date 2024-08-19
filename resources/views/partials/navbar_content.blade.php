<header class="mt-10 mb-10">
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex-1 flex items-center gap-4">
                <a class="block text-teal-600" href="#">
                    <span class="sr-only">Home</span>
                    <img src="{{ asset('assets/img/Logo.png') }}" alt="Logo Baznas" width="512px" height="512px" class="w-16 h-16 lg:w-20 lg:h-20">
                </a>
                <div class="flex flex-col">
                    <h1 class="text-2xl lg:text-3xl text-hijaubaznas font-semibold tracking-wide">BAZNAS</h1>
                    <h1 class="text-xs lg:text-sm text-hitambaznas font-normal tracking-tighter lg:tracking-tight">Kab. Lampung Utara</h1>
                </div>
            </div>

            <div class="md:flex md:items-center md:gap-12 ml-auto">
                <nav aria-label="Global" class="hidden lg:block">
                    <ul class="flex items-center gap-6 text-sm lg:text-base">
                        @foreach ($menus as $item)
                        @if (count($item->children) == 0)
                        <li>
                            <a class="text-hitambaznas font-medium hover:text-hijaubaznas transition-all duration-150" href="{{ $item->url }}">{{ $item->label }}</a>
                        </li>
                        @else
                        <li x-data="{ isActive: false }" x-on:click="isActive = !isActive" class="relative flex items-center gap-2 text-hitambaznas font-medium hover:text-hijaubaznas transition-all duration-150 cursor-pointer">
                            <span>{{ $item->label }}</span>
                            <i class="fas fa-chevron-down"></i>

                            <div
                                class="absolute top-8 z-50 mt-2 w-56 rounded-md border border-gray-100 bg-white shadow-lg"
                                role="menu"
                                x-cloak
                                x-transition
                                x-show="isActive"
                                x-on:click.away="isActive = false"
                                x-on:keydown.escape.window="isActive = false">
                                <div class="p-2">
                                    @foreach ($item->children as $itemChild)
                                    <a
                                        href="{{ $itemChild->url }}"
                                        class="block px-4 py-2 text-sm lg:text-base text-hitambaznas hover:text-hijaubaznas"
                                        role="menuitem">
                                        {{ $itemChild->label }}
                                    </a>
                                    @endforeach
                                </div>
                            </div>

                        </li>
                        @endif
                        @endforeach
                    </ul>
                </nav>

                <div class="flex items-center gap-4">
                    <div x-data="{ isActive: false }" class="block lg:hidden">
                        <button x-on:click="isActive = !isActive" class="rounded bg-gray-100 p-2 text-hitambaznas transition hover:text-hitambaznas">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <!-- Mobile Menu -->
                        <ul
                            x-cloak
                            x-transition
                            x-show="isActive"
                            x-on:click.away="isActive = false"
                            x-on:keydown.escape.window="isActive = false"
                            class="fixed top-0 left-0 w-full h-full space-y-1 bg-white">
                            <div class="flex items-center justify-between px-2 py-2">
                                <a class="block text-teal-600" href="#">
                                    <span class="sr-only">Home</span>
                                    <img src="{{ asset('assets/img/Logo.png') }}" alt="Logo Baznas" width="512px" height="512px" class="w-16 h-16 lg:w-20 lg:h-20">
                                </a>

                                <button x-on:click="isActive = false" class="rounded bg-gray-100 p-2 text-hitambaznas transition hover:text-hitambaznas">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-5 w-5" viewBox="0 0 16 16">
                                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                    </svg>
                                </button>
                            </div>

                            @foreach ($menus as $item)
                            @if (count($item->children) == 0)
                            <li>
                                <a href="{{ $item->url }}" class="block px-4 py-2 text-sm lg:text-base font-medium text-hitambaznas hover:text-hijaubaznas">
                                    {{ $item->label }}
                                </a>
                            </li>
                            @else
                            <li>
                                <div x-data="{ isActive: false }">
                                    <button
                                        type="button"
                                        x-on:click="isActive = !isActive"
                                        class="flex w-full cursor-pointer items-center justify-between px-4 py-2 text-hitambaznas hover:text-hijaubaznas">
                                        <span class="text-sm font-medium">{{ $item->label }}</span>

                                        <span class="shrink-0 transition duration-300 group-open:-rotate-180">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5"
                                                viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                    </button>

                                    <ul
                                        x-cloak
                                        x-show="isActive"
                                        x-on:keydown.escape.window="isActive = false"
                                        class="mt-2 space-y-1 px-4">
                                        @foreach ($item->children as $itemChild)
                                        <li>
                                            <a
                                                href="{{ $itemChild->url }}"
                                                class="block px-4 py-2 text-sm font-medium text-hitambaznas hover:text-hijaubaznas">
                                                {{ $itemChild->label }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                        <!-- Mobile Menu -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
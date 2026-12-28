@php
    use App\Helpers\MenuHelper;
    $menuGroups = MenuHelper::getMenuGroups();
    $menuGroups = MenuHelper::filterByPermissions($menuGroups);

    // Get current path
    $currentPath = request()->path();
@endphp

<aside id="sidebar"
    class="fixed flex flex-col mt-0 top-0 px-5 left-0
    bg-[#061B43] dark:bg-[#030D20]
    text-white h-screen
    transition-all duration-300 ease-in-out
    z-99999 border-r border-[#123D78]
    dark:border-[#10294A] overflow-hidden"
    x-data="{
        openSubmenus: {},
        init() {
            // Auto-open Dashboard menu on page load
            this.initializeActiveMenus();
        },
        initializeActiveMenus() {
            const currentPath = '{{ $currentPath }}';

            @foreach ($menuGroups as $groupIndex => $menuGroup)
                @foreach ($menuGroup['items'] as $itemIndex => $item)
                    @if (isset($item['subItems']))
                        // Check if any submenu item matches current path
                        @foreach ($item['subItems'] as $subItem)
                            if (currentPath === '{{ ltrim($subItem['path'], '/') }}' ||
                                window.location.pathname === '{{ $subItem['path'] }}') {
                                this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                            } @endforeach
            @endif
            @endforeach
            @endforeach
        },
        toggleSubmenu(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            const newState = !this.openSubmenus[key];

            // Close all other submenus when opening a new one
            if (newState) {
                this.openSubmenus = {};
            }

            this.openSubmenus[key] = newState;
        },
        isSubmenuOpen(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            return this.openSubmenus[key] || false;
        },
        isActive(path) {
            // 1. Remove qualquer Query String (?clear=1) do path do menu
            const cleanMenuPath = path.split('?')[0];
            
            // 2. Se for o Dashboard (raiz do painel), faz a checagem exata para não acender o menu errado
            if (cleanMenuPath === '/painel/dashboard' || cleanMenuPath === '/painel') {
                return window.location.pathname === cleanMenuPath;
            }

            // 3. ⚡ O PULO DO GATO: Para os outros módulos (ex: /painel/users), 
            // verifica se a URL atual do navegador começa com essa rota básica.
            // Assim, /painel/users/create ou /painel/users/12/edit mantêm o menu ativo!
            return window.location.pathname.startsWith(cleanMenuPath);
        }
    }"
    :class="{
        'w-[290px]': $store.sidebar.isExpanded || $store.sidebar.isMobileOpen || $store.sidebar.isHovered,
        'w-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
        'translate-x-0': $store.sidebar.isMobileOpen,
        '-translate-x-full xl:translate-x-0': !$store.sidebar.isMobileOpen
    }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">

    <!-- Background decorativo Connectta -->
    <div class="absolute inset-0 z-0 pointer-events-none">

        <!-- Imagem tecnológica inferior -->
        <div class="absolute bottom-0 left-0 w-full h-[38%]"
             style="
                background-image: url('/images/backgrounds/connectta-sidebar-bg.png');
                background-position: center bottom;
                background-repeat: no-repeat;
                background-size: cover;
             ">
        </div>

        <!-- Gradiente para preservar a leitura -->
        <div id="sidebar-background-overlay"
             class="absolute inset-0"
             style="
                background: linear-gradient(
                    to bottom,
                    #061B43 0%,
                    rgba(6, 27, 67, 0.97) 48%,
                    rgba(6, 27, 67, 0.72) 75%,
                    rgba(6, 27, 67, 0.35) 100%
                );
             ">
        </div>

    </div>

    <!-- Logo Section -->
    <div class="relative z-10 pt-2 pb-2 flex items-center"
         :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                 'justify-center' :
                 'justify-center px-6'"> {{-- ⚡ Alterado para justify-center e adicionado padding lateral opcional --}}
        
        {{-- Tornamos o link um flex container centralizado para alinhar as imagens internamente --}}
        <a href="/" class="flex items-center justify-center">
            
            {{-- Logo Completo (Visible when Expanded/Hovered/MobileOpen) --}}
            <img x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                 class="dark:hidden" 
                 src="/images/logo/logo-login.png" 
                 alt="Logo" 
                 width="150" 
                 height="40" />
                 
            <img x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                 class="hidden dark:block" 
                 src="/images/logo/logo-login.png" 
                 alt="Logo" 
                 width="150" 
                 height="40" />

            {{-- Logo Ícone (Visible when Collapsed - not Expanded AND not Hovered AND not MobileOpen) --}}
            <img x-show="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen"
                 src="/images/logo/logo-icon.png" 
                 alt="Logo Ícone" 
                 width="32" 
                 height="32" />
        </a>
    </div>

    <!-- Navigation Menu -->
    <div class="relative z-10 flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar min-h-0">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">
                @foreach ($menuGroups as $groupIndex => $menuGroup)
                    <div>
                        <!-- Menu Group Title -->
                        <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400"
                            :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                            'lg:justify-center' : 'justify-start'">
                            <template
                                x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                                <span>{{ $menuGroup['title'] }}</span>
                            </template>
                            <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill="currentColor"/>
                                </svg>
                            </template>
                        </h2>

                        <!-- Menu Items -->
                        <ul class="flex flex-col gap-1">
                            @foreach ($menuGroup['items'] as $itemIndex => $item)
                                <li>
                                    @if (isset($item['subItems']))
                                        <!-- Menu Item with Submenu -->
                                        <button @click="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})"
                                            class="menu-item group w-full"
                                            :class="[
                                                isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ?
                                                'menu-item-active' : 'menu-item-inactive',
                                                !$store.sidebar.isExpanded && !$store.sidebar.isHovered ?
                                                'xl:justify-center' : 'xl:justify-start'
                                            ]">

                                            <!-- Icon -->
                                            <span :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ?
                                                    'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>

                                            <!-- Text -->
                                            <span
                                                x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="menu-item-text flex items-center gap-2">
                                                {{ $item['name'] }}
                                                @if (!empty($item['new']))
                                                    <span class="absolute right-10"
                                                        :class="isActive('{{ $item['path'] ?? '' }}') ?
                                                            'menu-dropdown-badge menu-dropdown-badge-active' :
                                                            'menu-dropdown-badge menu-dropdown-badge-inactive'">
                                                        new
                                                    </span>
                                                @endif
                                            </span>

                                            <!-- Chevron Down Icon -->
                                            <svg x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="ml-auto w-5 h-5 transition-transform duration-200"
                                                :class="{
                                                    'rotate-180 text-brand-500': isSubmenuOpen({{ $groupIndex }},
                                                        {{ $itemIndex }})
                                                }"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </button>

                                        <!-- Submenu -->
                                        <div x-show="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) && ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen)">
                                            <ul class="mt-2 space-y-1 ml-9">
                                                @foreach ($item['subItems'] as $subItem)
                                                    <li>
                                                        <a href="{{ $subItem['path'] }}"
                                                            class="menu-dropdown-item flex items-center gap-2"
                                                            :class="isActive('{{ $subItem['path'] }}') ?
                                                                'menu-dropdown-item-active' :
                                                                'menu-dropdown-item-inactive'">

                                                            {{-- Ícone do subitem (opcional) --}}
                                                            @if (!empty($subItem['icon']))
                                                                <span class="shrink-0 [&>svg]:w-4 [&>svg]:h-4">
                                                                    {!! MenuHelper::getIconSvg($subItem['icon']) !!}
                                                                </span>
                                                            @endif

                                                            {{-- Nome --}}
                                                            <span>
                                                                {{ $subItem['name'] }}
                                                            </span>

                                                            {{-- Badges --}}
                                                            <span class="flex items-center gap-1 ml-auto">
                                                                @if (!empty($subItem['new']))
                                                                    <span
                                                                        :class="isActive('{{ $subItem['path'] }}') ?
                                                                            'menu-dropdown-badge menu-dropdown-badge-active' :
                                                                            'menu-dropdown-badge menu-dropdown-badge-inactive'">
                                                                        new
                                                                    </span>
                                                                @endif

                                                                @if (!empty($subItem['pro']))
                                                                    <span
                                                                        :class="isActive('{{ $subItem['path'] }}') ?
                                                                            'menu-dropdown-badge-pro menu-dropdown-badge-pro-active' :
                                                                            'menu-dropdown-badge-pro menu-dropdown-badge-pro-inactive'">
                                                                        pro
                                                                    </span>
                                                                @endif
                                                            </span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <!-- Simple Menu Item -->
                                        <a href="{{ $item['path'] }}" class="menu-item group"
                                            :class="[
                                                isActive('{{ $item['path'] }}') ? 'menu-item-active' :
                                                'menu-item-inactive',
                                                (!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                                                'xl:justify-center' :
                                                'justify-start'
                                            ]">

                                            <!-- Icon -->
                                            <span
                                                :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' :
                                                    'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>

                                            <!-- Text -->
                                            <span
                                                x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="menu-item-text flex items-center gap-2">
                                                {{ $item['name'] }}
                                                @if (!empty($item['new']))
                                                    <span
                                                        class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-brand-500 text-white">
                                                        new
                                                    </span>
                                                @endif
                                            </span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>

    </div>
</aside>

<!-- Mobile Overlay -->
<div x-show="$store.sidebar.isMobileOpen" @click="$store.sidebar.setMobileOpen(false)" class="fixed z-50 h-screen w-full bg-gray-900/50"></div>


<style>
    /* Textos dos menus */
    #sidebar .menu-item {
        color: #E2EEFF;
    }

    /* Menu inativo */
    #sidebar .menu-item-inactive {
        color: #CBD9ED !important;
        background: transparent;
    }

    #sidebar .menu-item-inactive:hover {
        color: #FFFFFF !important;
        background: rgba(0, 145, 255, 0.16) !important;
    }

    /* Menu ativo */
    #sidebar .menu-item-active {
        color: #FFFFFF !important;
        background: linear-gradient(
            90deg,
            #0755C9,
            #0879E8
        ) !important;
        border-radius: 8px;
    }

    /* Ícones */
    #sidebar .menu-item-icon-inactive {
        color: #A9C7EB !important;
    }

    #sidebar .menu-item-icon-active {
        color: #FFFFFF !important;
    }

    /* Submenus */
    #sidebar .menu-dropdown-item-inactive {
        color: #B9CCE5 !important;
    }

    #sidebar .menu-dropdown-item-inactive:hover {
        color: #FFFFFF !important;
    }

    #sidebar .menu-dropdown-item-active {
        color: #39C8FF !important;
    }

    /* ==========================================
       CONNECTTA SIDEBAR - DARK MODE
    ========================================== */

    /* Fundo */
    .dark #sidebar {
        background-color: #030D20;
        border-color: #10294A;
    }

    /* Gradiente */
    .dark #sidebar-background-overlay {
        background: linear-gradient(
            to bottom,
            #030D20 0%,
            rgba(3, 13, 32, 0.98) 48%,
            rgba(3, 13, 32, 0.82) 75%,
            rgba(3, 13, 32, 0.55) 100%
        ) !important;
    }

    /* Menus inativos */
    .dark #sidebar .menu-item-inactive {
        color: #B8C9DF !important;
        background: transparent !important;
    }

    .dark #sidebar .menu-item-inactive:hover {
        color: #FFFFFF !important;
        background: rgba(0, 145, 255, 0.20) !important;
    }

    /* Menu ativo */
    .dark #sidebar .menu-item-active {
        color: #FFFFFF !important;
        background: linear-gradient(
            90deg,
            #0645A5,
            #075FC5
        ) !important;
    }

    /* Ícones */
    .dark #sidebar .menu-item-icon-inactive {
        color: #8EACD2 !important;
    }

    .dark #sidebar .menu-item-icon-active {
        color: #FFFFFF !important;
    }

    /* Submenus */
    .dark #sidebar .menu-dropdown-item-inactive {
        color: #AFC2DC !important;
    }

    .dark #sidebar .menu-dropdown-item-inactive:hover {
        color: #FFFFFF !important;
    }

    .dark #sidebar .menu-dropdown-item-active {
        color: #39C8FF !important;
    }

    /* Títulos dos grupos */
    .dark #sidebar h2 {
        color: #829BB9;
    }
    
</style>

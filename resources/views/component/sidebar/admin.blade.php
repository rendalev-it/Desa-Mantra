@if (Auth::getUser()->level_user == 1)
    <h3 class="h6 widget--title" style="padding: 20px 0 10px 20px;">Master</h3>

    @php
        $menuItems = [
            'pengguna' => [
                'icon' => 'fas fa-users',
                'label' => 'Pengguna',
                'submenus' => [
                    ['route' => 'userAdmin', 'label' => 'Admin', 'key' => 'admin'],
                    ['route' => 'userOperator', 'label' => 'Operator', 'key' => 'operator'],
                    ['route' => 'userBidang', 'label' => 'Bidang', 'key' => 'bidang'],
                    ['route' => 'userSkpd', 'label' => 'Opd', 'key' => 'opd'],
                    ['route' => 'userKecamatan', 'label' => 'Kecamatan', 'key' => 'kecamatan'],
                    ['route' => 'userDesa', 'label' => 'Desa', 'key' => 'desa'],
                ]
            ],
            'master' => [
                'icon' => 'fas fa-compress',
                'label' => 'Data Master',
                'submenus' => [
                    ['route' => 'bidang', 'label' => 'Data Bidang', 'key' => 'master bidang'],
                    ['route' => 'skpd', 'label' => 'Data OPD', 'key' => 'master opd'],
                    ['route' => 'isu', 'label' => 'Data Isu', 'key' => 'master isu'],
                    ['route' => 'kamus', 'label' => 'Data Kamus', 'key' => 'master kamus'],
                ]
            ],
        ];
    @endphp

    @foreach ($menuItems as $menuKey => $menu)
        <li class="{{ $data['mn_active'] === $menuKey ? 'active is-dropdown open' : 'is-dropdown' }}" style="border-top: white;">
            <a href="javascript:void(0)">
                <i class="{{ $menu['icon'] }}"></i>
                <span>{{ $menu['label'] }}</span>
            </a>
            <ul>
                @foreach ($menu['submenus'] as $submenu)
                    <li>
                        <a href="{{ route($submenu['route']) }}" class="{{ $data['submn_active'] === $submenu['key'] ? 'active' : '' }}">
                            <i class="fa fa-check-square"></i> {{ $submenu['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
    @endforeach

    <h3 class="h6 widget--title" style="padding: 20px 0 10px 20px;">Pengaturan</h3>

    <li class="{{ $data['mn_active'] === 'tahapan' ? 'active is-dropdown open' : 'is-dropdown' }}" style="border-top: white;">
        <a href="javascript:void(0)">
            <i class="fas fa-clock"></i>
            <span>Tahapan</span>
        </a>
        <ul>
            <li>
                <a href="{{ route('tahapan') }}" class="{{ $data['submn_active'] === 'tahapan' ? 'active' : '' }}">
                    <i class="fa fa-check-square"></i> Per Kecamatan
                </a>
            </li>
            <li>
                <a href="{{ route('tahapandesa') }}" class="{{ $data['submn_active'] === 'desa' ? 'active' : '' }}">
                    <i class="fa fa-check-square"></i> Per Desa
                </a>
            </li>
        </ul>
    </li>

    @php
        $singleMenus = [
            ['route' => 'desaPengecualian', 'label' => 'Desa Pengecualian', 'icon' => 'fa fa-exclamation-triangle', 'key' => 'pengecualian'],
            ['route' => 'settingPagu', 'label' => 'Pengaturan Pagu', 'icon' => 'fa fa-money-bill-alt', 'key' => 'pagu'],
            ['route' => 'tahun', 'label' => 'Tahun Aktif', 'icon' => 'fa fa-cog', 'key' => 'tahun'],
            ['route' => 'cutoff', 'label' => 'Cut Off', 'icon' => 'fa fa-cut', 'key' => 'cutoff'],
            ['route' => 'file', 'label' => 'Upload File', 'icon' => 'fa fa-upload', 'key' => 'file'],
        ];
    @endphp

    @foreach ($singleMenus as $menu)
        <li class="{{ $data['submn_active'] === $menu['key'] ? 'active' : '' }}">
            <a href="{{ route($menu['route']) }}">
                <i class="{{ $menu['icon'] }}"></i>
                <span>{{ $menu['label'] }}</span>
            </a>
        </li>
    @endforeach
@endif

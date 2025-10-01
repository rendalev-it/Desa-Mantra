@if (Auth::getUser()->level_user == 2)
    <h3 class="h6 widget--title" style="padding: 20px 0px 10px 20px;">DESA MANTRA</h3>

    @php
        $menuItems = [
            [
                'route' => route('usulanRekapPerKecamatanop') . '?sts=' . base64_encode(100) . '&dsi=' . base64_encode(0) . '&kci=' . base64_encode(0) . '&tahun=' . $tahunaktif,
                'icon' => 'fas fa-file',
                'label' => 'Rekap Usulan',
                'active' => $data['submn_active'] == 'rekap',
            ],
            [
                'route' => route('usulankurang200') . '?sts=' . base64_encode(100) . '&dsi=' . base64_encode(0) . '&kci=' . base64_encode(0),
                'icon' => 'fas fa-file',
                'label' => 'Usulan Kurang 200jt',
                'active' => $data['submn_active'] == 'kurang200',
            ],
            [
                'route' => route('uploadba'),
                'icon' => 'fas fa-list',
                'label' => 'Berita Acara Verifikasi',
                'active' => $data['submn_active'] == 'ba',
            ],
        ];
    @endphp

    @foreach ($menuItems as $item)
        <li class="{{ $item['active'] ? 'active' : '' }}">
            <a href="{{ $item['route'] }}">
                <i class="{{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        </li>
    @endforeach
@endif

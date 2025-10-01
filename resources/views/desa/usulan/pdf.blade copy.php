@foreach ($penerima as $rk)
@php
$no++
@endphp
<div <?php if($no != $jml){ ?>  <?php  } ?>>
<html><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Laporan Kertas Kerja Desa {{ ucwords(strtolower($desa->desa_nama))}} Tahun {{$rk->penerima_tahun}} </title>

<link rel="icon" type="image/png" href="{{ asset('jombang.png') }}"/>    
</head><body>
        <div >
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td rowspan="4" width="15%">
                           
                            <img src="{!!$usulan->usulan_qr!!}" srcset="{!!$usulan->usulan_qr!!}" width="70px" height="70px">
                            &nbsp;
                        </td>
                    <td style="font-size: 12px"><center><b>KERTAS KERJA USULAN KEGIATAN</b>   </center></td>
                        <td rowspan="2" width="20%" >
                            <table width="100%" border="1" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px; padding-top:8px;"><center>Untuk Bappeda <br> &nbsp; </center></td>
                                    </tr>
                                   
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 24px"><center><b>DESA MANTRA TAHUN {{$usulan->usulan_tahun}}</b>   </center></td>
                    </tr>
                  
                    <tr>
                        <td style="font-size: 12px"><center><b>DESA {{$desa->desa_nama}} KECAMATAN {{$kec->kecamatan_nama}}</b>   </center></td>
                        <td>
                            <table width="100%" border="1" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px"><center>No. : {{str_pad($usulan->usulan_id,4,"0",STR_PAD_LEFT) }}</center></td>
                                    </tr>
                                </tbody>
                            </table></td>
                    </tr>
                </tbody>
            </table>
            <table width="100%" border="1" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH DESA
                        </b>   </center></td>
                    </tr>

                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top">  &nbsp;<b>1</b> &nbsp; </td>
                                        <td style="font-size: 12px"><b>Jenis</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"><b>Kegiatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="3" style="font-size: 12px" valign="top">

                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tbody>
                                <tr>
                                    <td style="font-size: 12px" valign="top" > &nbsp;<b>{{$nama_bidang}}</b> </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px" valign="top" > &nbsp;{{$urut.") ".$isu_nama}}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px" valign="top">&nbsp; &nbsp;&nbsp; &nbsp; -{{$kamus->kamus_nama}} </td>
                                </tr>
                               
                                <tr>
                                    <td style="padding-left: 10px;padding-bottom:5px;">
                                        @if($usulan->usulan_tahun>=2023)
                                            {!!$kamus->deskripsi!!}
                                        @else
                                        @if($usulan->kamus_id==2077)
                                        &nbsp; &nbsp; a.	Wajib minimal 5 unit untuk desa yg belum ODF;
                                        <br>&nbsp; &nbsp; b.	Rumah yg tdk memiliki sarana MCK;
                                        <br>&nbsp; &nbsp; c.	Masuk dalam daftar DTKS.
                                        @elseif($usulan->kamus_id==2078)
                                        &nbsp; &nbsp;a.	Masuk dalam daftar DTKS;
                                        <br>&nbsp; &nbsp;b.	Surat pernyataan Kepala Desa bahwa lahan tidak bermasalah;
                                        <br>&nbsp; &nbsp;c.	Foto kondisi saat ini (0%).
                                        @elseif($usulan->kamus_id==2079)
                                        &nbsp; &nbsp; Desa hanya boleh menganggarkan 1 (satu) paket perangkat hardware yang terdiri dari: <br>
                                        &nbsp; &nbsp; <b>a.	Personal Computer (PC) Rp. 7.500.000</b> <br>
                                        &nbsp; &nbsp; Spesifikasi : <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Jenis all in one PC/ desktop PC <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Processor : intel core i3 <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	RAM : 4 GB <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Monitor : 20” <br>
                                        &nbsp; &nbsp; <b>b.	Printer Rp. 5.000.000</b> <br>
                                        &nbsp; &nbsp; Spesifikasi : <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Laserjet <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Paper type : A4/ folio <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Print resolusion : 600 x 600 dpi <br>
                                        &nbsp; &nbsp; <b>c.	Scanner Rp. 5.000.000</b> <br>
                                        &nbsp; &nbsp; Spesifikasi : <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Automatic Document Feeder (ADF) <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Paper type : A4/ folio <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Scan resolution : 300 x 300 dpi <br>
                                        &nbsp; &nbsp; Desa diperkenankan memilih salah satu perangkat hardware apabila telah memiliki perangkat lain sesuai spesifikasi. <br>
                                        &nbsp; &nbsp;<b>Persyaratan :</b> <br>
                                        &nbsp; &nbsp;a.	Desa harus sudah terkoneksi dg jaringan kominfo; <br>
                                        &nbsp; &nbsp;b.	Melampirkan surat kesanggupan menyediakan biaya operasional dan pemeliharaan; <br>
                                        &nbsp; &nbsp;c.	Bagi desa yang pernah terkoneksi jaringan kominfo dan kondisi eksisting tidak berfungsi harus melampirkan surat kesediaan mengalokasikan anggaran desa untuk koneksi ulang sesuai kebutuhan. (biaya pointing ulang, ganti perangkat, dsb) <br>

                                        @elseif($usulan->kamus_id==2080)
                                        &nbsp; &nbsp; a.	Wajib diusulkan oleh desa minimal 1 paket; <br>
                                        &nbsp; &nbsp; b.	Surat pernyataan kesanggupan pemilik lahan (Kades/Kelompok Masyarakat/ Kepala Sekolah/Pribadi) untuk merawat tanaman; <br>
                                        &nbsp; &nbsp; c.	Melampirkan RAB; <br>
                                        &nbsp; &nbsp; d.	Pohon yang ditanam berupa komoditi holtikultura (buah-buahan) misalnya jenis Nangka, alpukat, belimbing, sawo, jambu, dan lain-lain, komoditi kehutanan misalnya jenis kemiri, bambu, dan lain-lain. <br>
                                        &nbsp; &nbsp; e.	Tinggi batang minimal 50 cm <br>
                                        &nbsp; &nbsp; f.	Kualitas bibit normal yaitu bibit yang sehat, yang ditunjukkan warna daun bibit yang hijau cerah dan tidak ada bekas serangan hama atau penyakit, telah ada akar serabut <br>
                                        &nbsp; &nbsp; g.	Setiap batang bibit tanaman ditempatkan pada polybag dengan ukuran menyesuaikan. <br>
                                        &nbsp; &nbsp; h.	Sasaran Lokasi Penanaman berupa zona atau Kawasan seperti: sempadan mata air, sempadan waduk/ embung, ruang terbuka hijau pada fasilitas umum (balai desa, sekolah, hutan desa/taman desa, fasilitas ibadah), RTH Jalan (jalan lingkungan desa). <br>
                                        &nbsp; &nbsp; i.	Penentuan jenis tanaman dapat mempertimbangkan kesesuaian lahan dan iklim, fungsi ekologi. <br>

                                        @elseif($usulan->kamus_id==2081)
                                        &nbsp; &nbsp; a.	PJU dibangun di jalan aset desa/jalan lingkungan desa; <br>
                                        &nbsp; &nbsp; b.	Jarak antar titik PJU kurang lebih 30 meter; <br>
                                        &nbsp; &nbsp; c.	Surat Penyataan dari Kepala Desa bersedia menganggarkan pembayaran rekening listrik bulanan dan pemeliharaan PJU; <br>
                                        &nbsp; &nbsp; d.	Spesifikasi pengadaan PJU harus sesuai rekomendasi dinas teknis. <br>

                                        @elseif($usulan->kamus_id==2082)
                                         &nbsp; &nbsp; a.	Wajib diusulkan oleh desa dengan angka stunting lebih dari 5% untuk Pencegahan dan Penanganan Gizi Buruk dan Stunting; <br>
                                         &nbsp; &nbsp; b.	b.	Data Gizi Buruk, Stunting dan Bumil Kekurangan Energi Kronik (KEK) per dusun mengetahui Kepala Puskesmas; <br>
                                         &nbsp; &nbsp; c.	Penetapan Kader oleh kepala Puskesmas; <br>
                                         &nbsp; &nbsp; d.	Surat Keterangan Kepala Desa tentang kebutuhan untuk kegiatan pencegahan dan penanganan Gizi Buruk dan Stunting. <br>

                                         @elseif($usulan->kamus_id==2083)
                                        &nbsp; &nbsp; a.	Wajib diusulkan oleh desa untuk Kegiatan Posbindu. <br>
                                        &nbsp; &nbsp;b.	Surat Keterangan Kepala Desa tentang Data Posbindu dan kebutuhan sarana prasarana &nbsp; &nbsp; &nbsp; &nbsp;Posbindu mengetahui Kepala Puskesmas setempat. <br>
                                        @elseif($usulan->kamus_id==2084)
                                         &nbsp; &nbsp; a.	Wajib diusulkan oleh desa. <br>
                                         &nbsp; &nbsp; b.	Surat Keterangan dari Kepala Puskesmas  bahwa yang bersangkutan adalah Kader Tuberkulosis mengetahui Kepala Desa; <br>
                                         &nbsp; &nbsp; c.	Surat kesanggupan dari Kader Tuberkulosis untuk melakukan investigasi kontak (IK) diketahui oleh Kepala Desa dan Kepala Puskesmas; <br>
                                         &nbsp; &nbsp; d.	Fasilitasi transport kader sebesar Rp. 50.000,-/investigasi kontak pasien Tuberkulosis. <br>
                                         @elseif($usulan->kamus_id==2103)
                                        &nbsp; &nbsp;   1.	Fasilitasi Penerapan Adaptasi Kebiasaan Baru (New Normal) COVID-19 melalui Desa Siaga Aktif (Kampung Tangguh) maksimal sebesar Rp. 15.000.000,- per paket yang dialokasikan untuk: <br>
                                        &nbsp; &nbsp;  a.	Sosialisasi Penerapan Adaptasi Kebiasaan Baru (New Normal) pada Perangkat Desa, Tokoh Masyarakat dan Tokoh Agama maksimal sebesar Rp.1.500.000,-/paket. (Makmin dan Transport 25 orang) <br>
                                        &nbsp; &nbsp;  b.	Pelatihan P2 COVID-19 bagi Kader maksimal sebesar Rp.1.500.000,-/paket. (Makmin & Transport 25 orang) <br>
                                        &nbsp; &nbsp;  c.	Pelatihan Pemulasaraan Jenazah dan Pemakaman Penyakit Menular maksimal sebesar Rp.1.500.000,-/paket. (Makmin dan transport 25 orang) <br>
                                        &nbsp; &nbsp;  d.	Pelacakan Kontak Erat (Tracing) oleh Kader difasilitasi Bidan Desa maksimal sebesar Rp. 9.000.000,-/paket (Transport Kader dan pengadaan APD). <br>
                                        &nbsp; &nbsp;  e.	Pembuatan Media Promosi Kesehatan COVID-19 Maksimal sebesar Rp. 1.500.000,- (Banner atau Spanduk, 15 buah x @RP. 100.000,-) <br>
                                        &nbsp; &nbsp;  2.	Persyaratan: <br>
                                        &nbsp; &nbsp;  a.	Wajib diusulkan oleh desa untuk Membudayakan Penerapan Kebiasaan Baru (New Normal) COVID-19 di Desa. <br>
                                        &nbsp; &nbsp;  b.	Usulan dari desa untuk kegiatan Penerapan Kebiasaan Baru (New Normal) COVID-19 di tingkat Desa dilengkapi dengan Rencana Anggaran Biaya (RAB) kegiatan yang ditandatangani oleh Kepala Desa mengetahui Kepala Puskesmas Setempat. <br>
                                        @elseif($usulan->isu_id==908)
                                        &nbsp; &nbsp; a.	Usulan Pengadaan Alat Peraga Edukasi (APE) bagi PAUD dari Pimpinan/Pengurus PAUD mengetahui Kepala Desa; <br>
                                        &nbsp; &nbsp; b.	Surat Ijin Operasional dari Dinas Pendidikan dan Kebudayaan/Kementrian Agama; <br>
                                        &nbsp; &nbsp; c.	Surat Pernyataan Kepala Desa bahwa pada tahun 2021 tidak mendapatkan bantuan dari Pemerintah. <br>
                                        @elseif($usulan->kamus_id==2087)
                                        &nbsp; &nbsp; a.	Usulan dari Desa untuk Pengadaan Sarana/Alat Kesenian Tradisional/Non Tradisional yang ditandatangani oleh Kepala Desa; <br>
                                        &nbsp; &nbsp; b.	Group Kesenian  Tradisional/Non Tradisional sudah terdaftar di Dinas Pendidikan dan Kebudayaan. <br>
                                        &nbsp; &nbsp; c.	Surat Pernyataan Kepala Desa bahwa pada tahun 2020 dan 2021 tidak mendapatkan bantuan dari pemerintah. <br>

                                        @elseif($usulan->isu_id==910)
                                        &nbsp; &nbsp; a.	Usulan dari desa untuk kegiatan Bersih Desa/Tasyakuran Desa/ PHBN/PHBA dilengkapi dengan Rencana Anggaran Biaya (RAB) kegiatan yang ditandatangani oleh Kepala Desa; <br>
                                        &nbsp; &nbsp; b.	Untuk kegiatan Hari Jadi/Asal Usul Desa didukung dengan Peraturan Desa (PERDES); <br>
                                        &nbsp; &nbsp; c.	Apabila ada alokasi anggaran untuk honor, maka besaran honor sesuai standar satuan harga daerah. <br>
                                        @elseif($usulan->kamus_id==2089)
                                        &nbsp; &nbsp;1.	Fasilitasi Pengembangan Potensi Desa  dialokasikan untuk: <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;a.	Penguatan Perekonomian Desa melalui Pengembangan Badan Usaha Milik Desa (BUM Desa) dalam bentuk Penyertaaan Modal Usaha. <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;b.	Penguatan Modal BUM Desa maksimal sebesar Rp. 40.000.000,-/paket. <br>
                                        &nbsp; &nbsp;2.	Persyaratan: <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;a.	BUM Desa dalam Kategori Maju, Berkembang dan Tumbuh sesuai data dari Dinas Pemberdayaan Masyarakat dan Desa Kabupaten Jombang. <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;b.	Unit usaha BUM Desa yang diusulkan untuk mendapatkan penguatan modal adalah: a. Perdagangan; b. Perindustrian; c. Pertanian; d. wisata dan usaha produktif lainnya kecuali unit usaha Jasa Keuangan (Simpan-Pinjam). <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;c.	Unit usaha pada poin ke 2b, harus berjalan minimal 1 tahun pada saat pengajuan usulan penguatan modal program Desa Mantra Pemerintah Kab.Jombang dan tercantum dalam AD-ART BUM Desa. <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;d.	Surat permohonan Penguatan Modal BUM Desa dari Ketua/Direktur BUM Desa kepada Desa dengan dilampiri bukti kelayakan usaha dari Dinas Pemberdayaan Masyarakat dan Desa Kabupaten Jombang. <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;e.	Usulan BUM Desa yang telah disepakati dalam Musyawarah Desa (Musdes), yang dibuktikan dengan Berita Acara Musdes. <br>
                                        @elseif($usulan->isu_id==912)
                                        &nbsp; &nbsp; a.	a.	Surat Permohonan dari Takmir/Pengurus tempat ibadah dilengkapi dengan Rincian Anggaran Biaya (RAB) dengan persetujuan Kepala Desa; <br>
                                        &nbsp; &nbsp; b.	Surat Keterangan Keberadaan Tempat Ibadah (Masjid/mushola/ gereja/ vihara/pura) dari Kepala Desa; <br>
                                        &nbsp; &nbsp; c.	Daftar susunan Takmir/Pengurus Tempat Ibadah mengetahui Kepala Desa; <br>
                                        &nbsp; &nbsp; d.	Surat Pernyataan Kepala Desa bahwa pada tahun 2021 tidak mendapatkan bantuan dari pemerintah; <br>
                                        &nbsp; &nbsp; e.	Tidak diperbolehkan mengusulkan poin 1a dan 1b pada lokasi atau tempat ibadah yang sama. <br>
                                        @elseif($usulan->isu_id==913)
                                        &nbsp; &nbsp;  a.	Usulan dari Desa untuk Pengadaan Alat Bantu bagi Disabilitas yang ditandatangani oleh Kepala Desa; <br>
                                        &nbsp; &nbsp;  b.	Daftar usulan penerima bantuan Alat bantu Disabilitas yang ditandatangani oleh Kepala Desa. <br>
                                        &nbsp; &nbsp;  c.	Tidak mendapatkan bantuan tahun 2021 dari pemerintah <br>
                                        @elseif($usulan->kamus_id==2096)
                                        &nbsp; &nbsp; a.	Wajib minimal 3 paket diusulkan bagi desa/dusun dengan potensi  serangan OPT tikus; <br>
                                        &nbsp; &nbsp; b.	Berasal dari usulan Poktan (Didukung adanya surat usulan dari Kelompok Tani dengan persetujuan Kepala Desa); <br>
                                        &nbsp; &nbsp; c.	Surat pernyataan akan melaksanakan gerakan pemberantasan secara bergotong royong. <br>
                                        @elseif($usulan->kamus_id==2097)
                                       &nbsp; &nbsp; a.	1 (satu) unit pagupon mencakup areal seluas 10 ha; <br>
                                       &nbsp; &nbsp; b.	Berasal dari usulan Poktan (Didukung adanya surat usulan dari Kelompok Tani dengan persetujuan Kepala Desa); <br>
                                       &nbsp; &nbsp; c.	Surat pernyataan belum mendapatkan bantuan yang sejenis dari Pemerintah pada tahun 2021. <br>
                                       @elseif($usulan->kamus_id==2098)
                                       &nbsp; &nbsp; a.	Wajib diusulkan untuk seluruh desa, minimal 1 paket; <br>
                                       &nbsp; &nbsp;  b.	Berasal dari usulan Poktan (didukung adanya surat usulan dari Kelompok Tani dengan menyetujui Kepala Desa); <br>
                                       &nbsp; &nbsp;  c.	Pupuk Organik/Bokashi/kompos dibeli dari poktan/ gapoktan/UPPO/BUMDes setempat/ terdekat; <br>
                                       &nbsp; &nbsp;  d.	Dosis 500 kg per ha. <br>
                                       @elseif($usulan->kamus_id==2099)
                                        &nbsp; &nbsp; a.	Jaringan irigasi tersier mengalami kerusakan atau belum pernah dibangun; <br>
                                        &nbsp; &nbsp; b.	Dibangun pada lahan pertanian tanaman pangan, perkebunan dan hortikultura; <br>
                                        &nbsp; &nbsp; c.	Berasal dari usulan Poktan (didukung adanya surat usulan dari Kelompok Tani dengan menyetujui Kepala Desa); <br>
                                        &nbsp; &nbsp; d.	Kelompok yang akan mendapat bantuan tidak mendapat bantuan sejenis pada tahun sebelumnya; <br>
                                        &nbsp; &nbsp; e.	Dibangun dengan menggunakan konstruksi beton bertulang campuran 1 PC (Semen) : 2 Pasir : 3 Coral; <br>
                                        &nbsp; &nbsp; f.	Dilengkapi peta lokasi dan photo kondisi saat ini; <br>
                                        &nbsp; &nbsp; g.	Standar harga mengikuti standar harga untuk kegiatan pembangunan sarana dan prasarana fisik tahun 2022 sesuai keputusan Bupati Jombang. <br>
                                        @elseif($usulan->kamus_id==2100)
                                        &nbsp; &nbsp; a. 	Jalan Usaha Tani mengalami kerusakan atau belum pernah dibangun; <br>
                                        &nbsp; &nbsp; b.	Dibangun pada lahan pertanian tanaman pangan, perkebunan dan hortikultura; <br>
                                        &nbsp; &nbsp; c.	Berasal dari usulan Poktan (Didukung adanya surat usulan dari Kelompok Tani dengan menyetujui Kepala Desa); <br>
                                        &nbsp; &nbsp; d.	Kelompok yang akan mendapat bantuan tidak mendapat bantuan sejenis pada tahun sebelumnya; <br>
                                        &nbsp; &nbsp; e.	Pembangunan JUT Lebar Jalan maksimal 3 m; <br>
                                        &nbsp; &nbsp; f.	Dapat dilakukan pembuatan tembok penahan tanah sebagai pendukung pembangunan jalan usaha tani tetapi tidak boleh hanya digunakan pembangunan tembok penahan jalan; <br>
                                        &nbsp; &nbsp; g.	Jalan rabat beton dengan campuran 1 PC (semen) ; 2 Pasir ; 3 Coral (tebal jalan usaha tani menyesuaikan dengan kebutuhan dan kondisi lapangan); [Opsi 1] <br>
                                        &nbsp; &nbsp; h.	Pengerasan jalan dengan Sirtu; [Opsi 2] <br>
                                        &nbsp; &nbsp; i.	Dilengkapi peta lokasi dan photo kondisi saat ini; <br>
                                        &nbsp; &nbsp; j.	Standar harga mengikuti standar harga untuk kegiatan pembangunan sarana dan prasarana fisik tahun 2022 sesuai keputusan Bupati Jombang. <br>
                                        @elseif($usulan->kamus_id==2101)
                                        &nbsp; &nbsp;  a.	Dibangun pada lahan pertanian tanaman pangan, perkebunan dan hortikultura; <br>
                                        &nbsp; &nbsp;  b.	Berasal dari usulan Poktan (didukung adanya surat usulan dari Kelompok Tani dengan menyetujui Kepala Desa); <br>
                                        &nbsp; &nbsp;  c.	Surat pernyataan bahwa pembangunan sumur dangkal dimanfaatkan untuk seluruh anggota kelompok tani mengetahui Kepala Desa; <br>
                                        &nbsp; &nbsp;  d.	Dilengkapi peta lokasi dan photo kondisi saat ini; <br>
                                        &nbsp; &nbsp;  e.	Kelompok yang akan mendapat bantuan tidak mendapat bantuan sejenis pada tahun sebelumnya. <br>
                                        @elseif($usulan->kamus_id==2102)
                                        &nbsp; &nbsp;   a.	Masuk dalam DTKS (Data Terpadu Kesejahteraan Sosial) Pusat/Daerah; atau <br>
                                        &nbsp; &nbsp;   b.	masyarakat miskin yang masuk di dalam Hasil Musdes Kepala Rumah Tangga Perempuan atau Kepala Rumah <br>
                                        &nbsp; &nbsp;   yang suaminya tidak berdaya secara ekonomi (Sakit); <br>
                                        &nbsp; &nbsp;   c.	Maksimal 20 orang per desa. <br>
                                        &nbsp; &nbsp;   d.	Calon Penerima bantuan belum mendapatkan bantuan sejenis dari Pemerintah pada tahun 2020 dan tahun 2021 yang di buktikan dengan surat keterangan dari desa; <br>
                                        &nbsp; &nbsp;   e.	Sudah punya usaha produktif (mracang, mlijo, penjual makanan, penjahit, usaha kue, usaha kerajinan, tukang rosok; <br>
                                        &nbsp; &nbsp;   &nbsp; &nbsp;	<b>Persyaratan administratif :</b> <br>
                                        &nbsp; &nbsp;   a.	Surat Permohonan dari Calon Penerima dan diketahui oleh Kepala Desa Setempat; <br>
                                         &nbsp; &nbsp;  b.	Foto Copy KTP dan KK Calon Penerima; <br>
                                         &nbsp; &nbsp;  c.	Surat Keterangan Desa bahwa calon Penerima Bantuan merupakan orang yang masuk dalam DTKS Pusat/Daerah atau masyarakat miskin dengan ditunjukkan hasil Berita Acara Hasil Musdes dan lampiran daftar nama DTKS calon Penerima; <br>
                                         &nbsp; &nbsp;  d.	Surat Keterangan bagi calon penerima bantuan yang bukan merupakan kepala rumah tangga perempuan (Janda) dan memiliki suami namun tidak berdaya secara ekonomi (sakit); <br>
                                         &nbsp; &nbsp;  e.	Foto calon penerima bantuan beserta usaha yang sudah dijalani; <br>
                                         &nbsp; &nbsp;  f.	Rencana Alokasi Belanja (RAB) yang akan dibantukan (Berupa alat tidak barang/bahan habis pakai), Misal sepeda, etalase tetapi bukan untuk minyak goreng, tepung dsb; <br>
                                         &nbsp; &nbsp;  g.	Surat Keterangan Usaha dari Kepala Desa. <br>


                                        @endif
                                        @endif

                                    </td>
                                </tr>


                            </tbody>
                        </table>
                    </td>
                    <td style="font-size: 12px " valign="top" width="20%">

                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tbody>
                                <tr>
                                    <td style="font-size: 12px" valign="top" colspan="3" align="center"> &nbsp;<b>Verifikasi Data</b> </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px" valign="top" colspan="3"> &nbsp;{{$usulan->kamus->skpd->SKPD_NAMA}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>

                    </tr>

                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>2</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Lokasi Keg</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td colspan="4" style="font-size: 12px">
                            &nbsp; {{$rk->penerima_lokasi}}
                           
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>3</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Keluaran / </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Volume</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px" valign="top">  &nbsp;
                        <?php
                        $qty = ($rk->penerima_volume)?$rk->penerima_volume:1;
                        if($rk->kamus_id==24){
                            $qty=1;
                        }
                    ?>
                        @if ($usulan->kamus_id==2029)
                            {{$rk->penerima_volume}}  {{$usulan->satuan}}
                        @elseif($usulan->kamus_id==2098)
                        {{ number_format($rk->penerima_rab/2000,0,',','.') }} Kg
                        @elseif($usulan->kamus_id==2096)
                        {{ number_format($rk->penerima_rab/1000000,0,',','.') }} Paket
                        @elseif($usulan->kamus_id==2097)
                        {{ number_format($rk->penerima_rab/6000000,0,',','.') }} Unit
                        @elseif($usulan->kamus_id==2071)
                        {{(float)$rk->penerima_volume*2000}}  {{$usulan->satuan}}
                        @elseif($usulan->kamus_id==24)
                        {{ number_format($rk->penerima_rab/2500,0,',','.') }} Kg
                        @else
                            @if($rk->kamus_id==32)
                            <?php 
                            $sar = explode(',',$rk->penerima_sarpras);
                            $str='';
                            for ($i=0; $i < count($sar); $i++){
                              if($sar[$i]==1){
                            $str.='&nbsp; Personal Computer (PC)';
                          }
                          if($sar[$i]==2){
                            $str.='&nbsp;Printer';
                          }
                          if($sar[$i]==3){
                            $str.='&nbsp;Scanner';
                          }
                          if($sar[$i]==4){
                            $str.='&nbsp;Anjungan';
                          }
                          }
                            ?>
            
                            {!!$str!!}
                            @else
                                {{ $qty }} {{$usulan->satuan}}

                                @if($rk->kamus_id==16 ||$rk->kamus_id==17)
                                ({{ $rk->penerima_sarpras}})
                                @endif
                            @endif
                        @endif
                        {{-- @if ($usulan->isu_id==120 )
                         1 {{$usulan->satuan}}
                         @elseif($usulan->isu_id==127)
                         1 Kegiatan
                         @elseif($usulan->isu_id==121)
                            @if ($usulan->kamus_id==700)
                            1 Kegiatan
                            @else

                            1 Orang
                            @endif
                         @elseif($usulan->isu_id==129)
                         1 Acara
                         @elseif($usulan->isu_id==130||$usulan->isu_id==123)
                         1 Kelompok
                         @elseif ($usulan->kamus_id==892 || $usulan->kamus_id==893 || $usulan->kamus_id==899 || $usulan->kamus_id==900|| $usulan->kamus_id==901|| $usulan->kamus_id==902|| $usulan->kamus_id==903|| $usulan->kamus_id==904|| $usulan->kamus_id==905|| $usulan->kamus_id==911)
                         {{$rk->penerima_volume}}  {{$usulan->satuan}}
                         @elseif($usulan->isu_id==132)
                         1 paket
                         @elseif($usulan->isu_id==124|| $usulan->isu_id==125)
                         {{$rk->penerima_volume}} {{$usulan->satuan}}
                         @else
                         1 {{$usulan->satuan}}
                        @endif --}}
                    </td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>4</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Penerima</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Manfaat</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px" valign="top">
                        &nbsp;
                        <!-- {{$usulan->isu_id}} -->
                    @if ($usulan->isu_id==900 || $usulan->isu_id==907 || $usulan->isu_id==901)
                            @if ($usulan->kamus_id==2077||$usulan->kamus_id==2078)
                            Nama {{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}. Status {{$rk->DTKS}}
                            @elseif($usulan->kamus_id==2084)
                                {{-- Nama  Penerima :{{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}. No SK  {{$rk->penerima_sk}} --}}
                            @else
                            Nama {{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}
                            @endif
                    @elseif(in_array($usulan->kamus_id,[2080,2082,2083]))
                        Nama : {{$rk->penerima_nama}}
                    @elseif($usulan->isu_id==913)
                        Nama : {{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}
                    @elseif($usulan->kamus_id==2079)
                        @php
                            $brg=explode(",",$rk->PENERIMA_BARANG)
                        @endphp
                        Nama : {{$rk->penerima_nama}}. Barang :
                        @for ($i = 0; $i < count($brg); $i++)
                            @if($brg[$i]==1)
                            Personal Computer (PC) ,
                            @elseif($brg[$i]==2)
                            Printer,
                            @else
                            Scanner,
                            @endif
                        @endfor
                    @elseif($usulan->kamus_id==2081)
                        Nama : {{$rk->penerima_nama}} Titik: {{$rk->penerima_volume}}
                    @elseif($usulan->isu_id==850)
                        Nama : {{$rk->penerima_nama}}
                    @elseif($usulan->isu_id==910)
                        Nama Kegiatan :{{$rk->penerima_nama}}
                    @elseif($usulan->isu_id==909)
                        Nama Acara :{{$rk->penerima_nama}} . Jenis Sarana : {{$rk->PENERIMA_JENIS_SARPRAS}}
                    @elseif($usulan->isu_id==912)
                        Nama  Penerima :{{$rk->penerima_nama}}. No SK Kemenag {{$rk->penerima_sk}}  @if ($usulan->kamus_id==2090). Jenis : {{$rk->PENERIMA_JENIS}}  @else . Jenis Sarpras {{$rk->PENERIMA_JENIS_SARPRAS}} @endif
                    @elseif($usulan->isu_id==908)
                        Nama Paud :{{$rk->penerima_nama}}. Jenis Paud :{{$rk->PENERIMA_JENIS_PAUD}} . NO Ijin Operasional {{$rk->penerima_sk}}
                    @elseif($usulan->isu_id==920)
                        Nama  :{{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}. Jenis Usaha :{{$rk->penerima_jenis_usaha}} . Jenis Sarpras {{$rk->PENERIMA_SARPRAS}}
                    @elseif($usulan->isu_id==818 || $usulan->isu_id==819 || $usulan->isu_id==145 || $usulan->isu_id==820 ||$usulan->kamus_id==2097||$usulan->kamus_id==2098||$usulan->kamus_id==2101)
                        Nama  Poktan:{{$rk->penerima_nama}}. SK/BHI : {{$rk->penerima_sk}}.
                    @else
                        Nama : {{$rk->penerima_nama}}
                    @endif
                    <!--  elseif($usulan->isu_id==825)
                        Nama Kelompok :{{$rk->penerima_nama}}. Nama Alat {{$rk->PENERIMA_ALAT}} -->
                    </td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>5</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Manfaat </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Kegiatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px" valign="top">  &nbsp; {{$usulan->manfaat}}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>6</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Usulan </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Anggaran</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                
                                <tbody>
                                    <tr>
                                    <td style="font-size: 12px" width="35%">  &nbsp;Rp {{ number_format($rk->penerima_rab*$qty,0,',','.') }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 7px" width="35%">&nbsp; *Persetujuan	Kepala Dusun utk Bid Praswil,</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 7px" width="35%"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ketua Poktan utk Bid Ekonomi,</td>
                                    </tr>
                                    {{-- <tr>
                                        <td style="font-size: 7px" width="35%"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ketua Grup Kesenian utk Alat Seni</td>
                                    </tr> --}}
                                    <tr>
                                        <td style="font-size: 7px" width="35%"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ketua Ta'mir/Pengelola  utk tempat ibadah</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 7px" width="35%"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kepala Sekolah utk APE PAUD</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"><center>Kepala Desa {{ucwords(strtolower($desa->desa_nama))}}</center></td>
                                    </tr>
                                    {{-- @if($usulan->user->kelurahan->TTD<>null)
                                    <tr>
                                        <td style="font-size: 12px" width="35%">
                                            <center><img src="{{ url('/').$usulan->user->kelurahan->TTD }}" width="70px" height="70px"></center>
                                        </td>
                                    </tr>
                                    @else --}}
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    {{-- @endif --}}
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="35%"><center>
                                                @if (!empty($desa->desa_lurah))
                                                ({{ucwords(strtolower($desa->desa_lurah))}})
                                                @else
                                                (................................................)
                                                @endif

                                        </center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px"  valign="top" colspan="2">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"><center>Kepala/Ketua*......................................</center></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>(................................................)</center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH KECAMATAN
                        </b>   </center></td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="12%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>7</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Catatan</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Kecamatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" colspan="2" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="35%">..................................................................................................................................</td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%">..................................................................................................................................</td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%">  &nbsp;Anggaran Rp.............................................. Volume.............................................. </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp;<img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Surat Proposal Per Desa</td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top" colspan="2">

                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"><center>Camat {{ucwords(strtolower($kec->kecamatan_nama))}}</center></td>
                                    </tr>
                                    {{-- @if($usulan->TGL_USULAN_CATATANKEC<>null&&$usulan->user->kelurahan->kecamatan->TTD<>null)
                                    <tr>
                                        <td style="font-size: 12px" width="35%">
                                            <center><img src="{{ url('/').$usulan->user->kelurahan->kecamatan->TTD }}" width="70px" height="70px"></center>
                                        </td>
                                    </tr>
                                    @else --}}
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    {{-- <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr> --}}
                                    {{-- @endif --}}
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                            @if (!empty($kec->kecamatan_camat))
                                            ({{ucwords(strtolower($kec->kecamatan_camat))}})
                                            @else
                                            (................................................)
                                            @endif

                                        </center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH PERANGKAT DAERAH  VERIFIKATOR
                        </b>   </center></td>
                    </tr>
                    <tr >
                        <td colspan="3" style="font-size: 12px; padding-bottom: 20px;padding-top: 3px;" valign="top" >
                                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tbody>
                                                <tr>
                                                    <td style="50px" >&nbsp;<b>8 Persetujuan PD</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Disetujui &nbsp; <img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Belum disetujui</td>
                                                </tr>
                                                <tr>
                                                    <td width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Anggaran Rp......................................Volume......................................</td>
                                                </tr>
                                        </tbody>
                                    </table>
                        </td>
                        <td style="font-size: 12px " valign="top" colspan="2" rowspan="2">

                                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                    <tbody>
                                        <tr>
                                            <td style="font-size: 12px" width="30%"><center>PD &nbsp;{{$skpd_nama->skpd_nama}}</center></td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px; padding-bottom:10px;" width="30%"><center>
                                               
                                                (................................................)
                                            </center></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="font-size: 12px; padding-bottom: 20px;" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                        <tr>
                                            <td style="50px" >&nbsp;<b>9 Catatan PD</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: ................................................................................................................</td>
                                        </tr>
                                        <tr>
                                            <td width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;..................................................................................................................</td>
                                        </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH BAPPEDA
                        </b>   </center></td>
                    </tr>

                <tr>
                    <td colspan="3" style="font-size: 12px; padding-bottom: 20px;padding-top: 3px;" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                    <tbody>
                                            <tr>
                                                <td style="50px" >&nbsp;<b>10 Persetujuan </b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Disetujui &nbsp; <img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Belum disetujui</td>
                                            </tr>
                                            <tr>
                                                <td width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Bappeda</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Anggaran Rp.......................................Volume.......................................</td>
                                            </tr>
                                    </tbody>
                                </table>
                    </td>
                    <td style="font-size: 12px" valign="top" colspan="2" rowspan="2">

                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"><center>Bappeda&nbsp;{{ucwords(strtolower($nama_bidang))}}</center></td>
                                    </tr>

                                    {{-- @if($usulan->TGL_USULAN_CATATANBIDANG<>null&&$usulan->kamus->isu->bidang->TTD<>null)
                                    <tr>
                                        <td style="font-size: 12px" width="35%">
                                            <center><img src="{{ url('/').$usulan->kamus->isu->bidang->TTD }}" width="70px" height="70px"></center>
                                        </td>
                                    </tr>
                                    @else --}}
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    {{-- @endif --}}
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                            {{-- @if (!empty($usulan->kamus->isu->bidang->NAMA_KABID))
                                            ({{ucwords(strtolower($usulan->kamus->isu->bidang->NAMA_KABID))}})
                                            @else --}}
                                            (................................................)
                                            {{-- @endif --}}
                                           
                                        </center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                </tr>
                <tr>
                    <td colspan="3" style="font-size: 12px; padding-bottom: 20px;" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tbody>
                                    <tr>
                                        <td style="50px" >&nbsp;<b>11 Catatan Bappeda</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: ...............................................................................................................</td>
                                    </tr>
                                    <tr>
                                        <td width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;...............................................................................................................</td>
                                    </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                        {{-- <tr>
                            <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                                    DISEPAKATI DALAM FORUM PERANGKAT DAERAH
                            </b>   </center></td>
                        </tr>
                        <tr>
                            <td colspan="5">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                            <tbody>
                                                <tr>
                                                    <td style="font-size: 12px" width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Disetujui &nbsp; </td>
                                                    <td style="font-size: 12px" width="30%"><img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Belum disetujui</td>
                                                </tr>
                                                <tr>
                                                    <td  style="font-size: 12px" width="30%">&nbsp;&nbsp;&nbsp;&nbsp;Anggaran Rp ..........................................Volume.............................</td>
                                                    <td style="font-size: 12px">...........................................................................................................</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" style="font-size: 12px" width="30%">&nbsp;&nbsp;&nbsp;&nbsp;Catatan..............................................................................................</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                <tbody>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%"><center>Delegasi Kecamatan, </center></td>
                                                        <td style="font-size: 12px" width="30%"><center>Perwakilan PD, </center></td>
                                                        <td style="font-size: 12px" width="30%"><center>Perwakilan Bappeda, </center></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                                
                                                            (................................................)

                                                        </center></td>
                                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                                
                                                            (................................................)
                                                        </center></td>
                                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                                
                                                            (................................................)
                                                        </center></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                            </td>
                        </tr> --}}
                </tbody>
            </table>
            <br>
       <small> Catatan : Hasil Kertas Kerja disepakati dan dituangkan dalam berita acara forum perangkat daerah</small>
         </div>
        
            <div  style="page-break-after: always;" ></div>
            

    </body></html>
</div>
    @endforeach
   
    @foreach ($penerima as $rk)
@php
$no2++;
@endphp
<div <?php if($no2 != $jml){ ?>  <?php  } ?>>
<html><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Laporan Kertas Kerja Desa {{ ucwords(strtolower($desa->desa_nama))}} Tahun {{$rk->penerima_tahun}} </title>

<link rel="icon" type="image/png" href="{{ asset('jombang.png') }}"/>    
</head><body>
        <div >
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td rowspan="4" width="15%">
                           
                            <img src="{!!$usulan->usulan_qr!!}" srcset="{!!$usulan->usulan_qr!!}" width="70px" height="70px">
                            &nbsp;
                        </td>
                    <td style="font-size: 12px"><center><b>KERTAS KERJA USULAN KEGIATAN</b>   </center></td>
                        <td rowspan="2" width="20%" >
                            <table width="100%" border="1" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px; padding-top:8px;"><center>Untuk Perangkat Daerah <br> &nbsp; </center></td>
                                    </tr>
                                   
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"><center><b>JOMBANG Desa Mantra TAHUN {{$usulan->usulan_tahun}}</b>   </center></td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px">&nbsp; &nbsp; &nbsp;</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"><center><b>DESA {{$desa->desa_nama}} KECAMATAN {{$kec->kecamatan_nama}}</b>   </center></td>
                        <td>
                            <table width="100%" border="1" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px"><center>No. : {{str_pad($usulan->usulan_id,4,"0",STR_PAD_LEFT) }}</center></td>
                                    </tr>
                                </tbody>
                            </table></td>
                    </tr>
                </tbody>
            </table>
            <table width="100%" border="1" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH DESA
                        </b>   </center></td>
                    </tr>

                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top">  &nbsp;<b>1</b> &nbsp; </td>
                                        <td style="font-size: 12px"><b>Jenis</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"><b>Kegiatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="3" style="font-size: 12px" valign="top">

                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tbody>
                                <tr>
                                    <td style="font-size: 12px" valign="top" > &nbsp;<b>{{$nama_bidang}}</b> </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px" valign="top" > &nbsp;{{$urut.") ".$isu_nama}}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px" valign="top">&nbsp; &nbsp;&nbsp; &nbsp; -{{$kamus->kamus_nama}} </td>
                                </tr>
                               
                                <tr>
                                    <td style="padding-left: 10px;padding-bottom:5px;">
                                        @if($usulan->usulan_tahun>=2023)
                                            {!!$kamus->deskripsi!!}
                                        @else
                                        @if($usulan->kamus_id==2077)
                                        &nbsp; &nbsp; a.	Wajib minimal 5 unit untuk desa yg belum ODF;
                                        <br>&nbsp; &nbsp; b.	Rumah yg tdk memiliki sarana MCK;
                                        <br>&nbsp; &nbsp; c.	Masuk dalam daftar DTKS.
                                        @elseif($usulan->kamus_id==2078)
                                        &nbsp; &nbsp;a.	Masuk dalam daftar DTKS;
                                        <br>&nbsp; &nbsp;b.	Surat pernyataan Kepala Desa bahwa lahan tidak bermasalah;
                                        <br>&nbsp; &nbsp;c.	Foto kondisi saat ini (0%).
                                        @elseif($usulan->kamus_id==2079)
                                        &nbsp; &nbsp; Desa hanya boleh menganggarkan 1 (satu) paket perangkat hardware yang terdiri dari: <br>
                                        &nbsp; &nbsp; <b>a.	Personal Computer (PC) Rp. 7.500.000</b> <br>
                                        &nbsp; &nbsp; Spesifikasi : <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Jenis all in one PC/ desktop PC <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Processor : intel core i3 <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	RAM : 4 GB <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Monitor : 20” <br>
                                        &nbsp; &nbsp; <b>b.	Printer Rp. 5.000.000</b> <br>
                                        &nbsp; &nbsp; Spesifikasi : <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Laserjet <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Paper type : A4/ folio <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Print resolusion : 600 x 600 dpi <br>
                                        &nbsp; &nbsp; <b>c.	Scanner Rp. 5.000.000</b> <br>
                                        &nbsp; &nbsp; Spesifikasi : <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Automatic Document Feeder (ADF) <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Paper type : A4/ folio <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp; -	Scan resolution : 300 x 300 dpi <br>
                                        &nbsp; &nbsp; Desa diperkenankan memilih salah satu perangkat hardware apabila telah memiliki perangkat lain sesuai spesifikasi. <br>
                                        &nbsp; &nbsp;<b>Persyaratan :</b> <br>
                                        &nbsp; &nbsp;a.	Desa harus sudah terkoneksi dg jaringan kominfo; <br>
                                        &nbsp; &nbsp;b.	Melampirkan surat kesanggupan menyediakan biaya operasional dan pemeliharaan; <br>
                                        &nbsp; &nbsp;c.	Bagi desa yang pernah terkoneksi jaringan kominfo dan kondisi eksisting tidak berfungsi harus melampirkan surat kesediaan mengalokasikan anggaran desa untuk koneksi ulang sesuai kebutuhan. (biaya pointing ulang, ganti perangkat, dsb) <br>

                                        @elseif($usulan->kamus_id==2080)
                                        &nbsp; &nbsp; a.	Wajib diusulkan oleh desa minimal 1 paket; <br>
                                        &nbsp; &nbsp; b.	Surat pernyataan kesanggupan pemilik lahan (Kades/Kelompok Masyarakat/ Kepala Sekolah/Pribadi) untuk merawat tanaman; <br>
                                        &nbsp; &nbsp; c.	Melampirkan RAB; <br>
                                        &nbsp; &nbsp; d.	Pohon yang ditanam berupa komoditi holtikultura (buah-buahan) misalnya jenis Nangka, alpukat, belimbing, sawo, jambu, dan lain-lain, komoditi kehutanan misalnya jenis kemiri, bambu, dan lain-lain. <br>
                                        &nbsp; &nbsp; e.	Tinggi batang minimal 50 cm <br>
                                        &nbsp; &nbsp; f.	Kualitas bibit normal yaitu bibit yang sehat, yang ditunjukkan warna daun bibit yang hijau cerah dan tidak ada bekas serangan hama atau penyakit, telah ada akar serabut <br>
                                        &nbsp; &nbsp; g.	Setiap batang bibit tanaman ditempatkan pada polybag dengan ukuran menyesuaikan. <br>
                                        &nbsp; &nbsp; h.	Sasaran Lokasi Penanaman berupa zona atau Kawasan seperti: sempadan mata air, sempadan waduk/ embung, ruang terbuka hijau pada fasilitas umum (balai desa, sekolah, hutan desa/taman desa, fasilitas ibadah), RTH Jalan (jalan lingkungan desa). <br>
                                        &nbsp; &nbsp; i.	Penentuan jenis tanaman dapat mempertimbangkan kesesuaian lahan dan iklim, fungsi ekologi. <br>

                                        @elseif($usulan->kamus_id==2081)
                                        &nbsp; &nbsp; a.	PJU dibangun di jalan aset desa/jalan lingkungan desa; <br>
                                        &nbsp; &nbsp; b.	Jarak antar titik PJU kurang lebih 30 meter; <br>
                                        &nbsp; &nbsp; c.	Surat Penyataan dari Kepala Desa bersedia menganggarkan pembayaran rekening listrik bulanan dan pemeliharaan PJU; <br>
                                        &nbsp; &nbsp; d.	Spesifikasi pengadaan PJU harus sesuai rekomendasi dinas teknis. <br>

                                        @elseif($usulan->kamus_id==2082)
                                         &nbsp; &nbsp; a.	Wajib diusulkan oleh desa dengan angka stunting lebih dari 5% untuk Pencegahan dan Penanganan Gizi Buruk dan Stunting; <br>
                                         &nbsp; &nbsp; b.	b.	Data Gizi Buruk, Stunting dan Bumil Kekurangan Energi Kronik (KEK) per dusun mengetahui Kepala Puskesmas; <br>
                                         &nbsp; &nbsp; c.	Penetapan Kader oleh kepala Puskesmas; <br>
                                         &nbsp; &nbsp; d.	Surat Keterangan Kepala Desa tentang kebutuhan untuk kegiatan pencegahan dan penanganan Gizi Buruk dan Stunting. <br>

                                         @elseif($usulan->kamus_id==2083)
                                        &nbsp; &nbsp; a.	Wajib diusulkan oleh desa untuk Kegiatan Posbindu. <br>
                                        &nbsp; &nbsp;b.	Surat Keterangan Kepala Desa tentang Data Posbindu dan kebutuhan sarana prasarana &nbsp; &nbsp; &nbsp; &nbsp;Posbindu mengetahui Kepala Puskesmas setempat. <br>
                                        @elseif($usulan->kamus_id==2084)
                                         &nbsp; &nbsp; a.	Wajib diusulkan oleh desa. <br>
                                         &nbsp; &nbsp; b.	Surat Keterangan dari Kepala Puskesmas  bahwa yang bersangkutan adalah Kader Tuberkulosis mengetahui Kepala Desa; <br>
                                         &nbsp; &nbsp; c.	Surat kesanggupan dari Kader Tuberkulosis untuk melakukan investigasi kontak (IK) diketahui oleh Kepala Desa dan Kepala Puskesmas; <br>
                                         &nbsp; &nbsp; d.	Fasilitasi transport kader sebesar Rp. 50.000,-/investigasi kontak pasien Tuberkulosis. <br>
                                         @elseif($usulan->kamus_id==2103)
                                        &nbsp; &nbsp;   1.	Fasilitasi Penerapan Adaptasi Kebiasaan Baru (New Normal) COVID-19 melalui Desa Siaga Aktif (Kampung Tangguh) maksimal sebesar Rp. 15.000.000,- per paket yang dialokasikan untuk: <br>
                                        &nbsp; &nbsp;  a.	Sosialisasi Penerapan Adaptasi Kebiasaan Baru (New Normal) pada Perangkat Desa, Tokoh Masyarakat dan Tokoh Agama maksimal sebesar Rp.1.500.000,-/paket. (Makmin dan Transport 25 orang) <br>
                                        &nbsp; &nbsp;  b.	Pelatihan P2 COVID-19 bagi Kader maksimal sebesar Rp.1.500.000,-/paket. (Makmin & Transport 25 orang) <br>
                                        &nbsp; &nbsp;  c.	Pelatihan Pemulasaraan Jenazah dan Pemakaman Penyakit Menular maksimal sebesar Rp.1.500.000,-/paket. (Makmin dan transport 25 orang) <br>
                                        &nbsp; &nbsp;  d.	Pelacakan Kontak Erat (Tracing) oleh Kader difasilitasi Bidan Desa maksimal sebesar Rp. 9.000.000,-/paket (Transport Kader dan pengadaan APD). <br>
                                        &nbsp; &nbsp;  e.	Pembuatan Media Promosi Kesehatan COVID-19 Maksimal sebesar Rp. 1.500.000,- (Banner atau Spanduk, 15 buah x @RP. 100.000,-) <br>
                                        &nbsp; &nbsp;  2.	Persyaratan: <br>
                                        &nbsp; &nbsp;  a.	Wajib diusulkan oleh desa untuk Membudayakan Penerapan Kebiasaan Baru (New Normal) COVID-19 di Desa. <br>
                                        &nbsp; &nbsp;  b.	Usulan dari desa untuk kegiatan Penerapan Kebiasaan Baru (New Normal) COVID-19 di tingkat Desa dilengkapi dengan Rencana Anggaran Biaya (RAB) kegiatan yang ditandatangani oleh Kepala Desa mengetahui Kepala Puskesmas Setempat. <br>
                                        @elseif($usulan->isu_id==908)
                                        &nbsp; &nbsp; a.	Usulan Pengadaan Alat Peraga Edukasi (APE) bagi PAUD dari Pimpinan/Pengurus PAUD mengetahui Kepala Desa; <br>
                                        &nbsp; &nbsp; b.	Surat Ijin Operasional dari Dinas Pendidikan dan Kebudayaan/Kementrian Agama; <br>
                                        &nbsp; &nbsp; c.	Surat Pernyataan Kepala Desa bahwa pada tahun 2021 tidak mendapatkan bantuan dari Pemerintah. <br>
                                        @elseif($usulan->kamus_id==2087)
                                        &nbsp; &nbsp; a.	Usulan dari Desa untuk Pengadaan Sarana/Alat Kesenian Tradisional/Non Tradisional yang ditandatangani oleh Kepala Desa; <br>
                                        &nbsp; &nbsp; b.	Group Kesenian  Tradisional/Non Tradisional sudah terdaftar di Dinas Pendidikan dan Kebudayaan. <br>
                                        &nbsp; &nbsp; c.	Surat Pernyataan Kepala Desa bahwa pada tahun 2020 dan 2021 tidak mendapatkan bantuan dari pemerintah. <br>

                                        @elseif($usulan->isu_id==910)
                                        &nbsp; &nbsp; a.	Usulan dari desa untuk kegiatan Bersih Desa/Tasyakuran Desa/ PHBN/PHBA dilengkapi dengan Rencana Anggaran Biaya (RAB) kegiatan yang ditandatangani oleh Kepala Desa; <br>
                                        &nbsp; &nbsp; b.	Untuk kegiatan Hari Jadi/Asal Usul Desa didukung dengan Peraturan Desa (PERDES); <br>
                                        &nbsp; &nbsp; c.	Apabila ada alokasi anggaran untuk honor, maka besaran honor sesuai standar satuan harga daerah. <br>
                                        @elseif($usulan->kamus_id==2089)
                                        &nbsp; &nbsp;1.	Fasilitasi Pengembangan Potensi Desa  dialokasikan untuk: <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;a.	Penguatan Perekonomian Desa melalui Pengembangan Badan Usaha Milik Desa (BUM Desa) dalam bentuk Penyertaaan Modal Usaha. <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;b.	Penguatan Modal BUM Desa maksimal sebesar Rp. 40.000.000,-/paket. <br>
                                        &nbsp; &nbsp;2.	Persyaratan: <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;a.	BUM Desa dalam Kategori Maju, Berkembang dan Tumbuh sesuai data dari Dinas Pemberdayaan Masyarakat dan Desa Kabupaten Jombang. <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;b.	Unit usaha BUM Desa yang diusulkan untuk mendapatkan penguatan modal adalah: a. Perdagangan; b. Perindustrian; c. Pertanian; d. wisata dan usaha produktif lainnya kecuali unit usaha Jasa Keuangan (Simpan-Pinjam). <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;c.	Unit usaha pada poin ke 2b, harus berjalan minimal 1 tahun pada saat pengajuan usulan penguatan modal program Desa Mantra Pemerintah Kab.Jombang dan tercantum dalam AD-ART BUM Desa. <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;d.	Surat permohonan Penguatan Modal BUM Desa dari Ketua/Direktur BUM Desa kepada Desa dengan dilampiri bukti kelayakan usaha dari Dinas Pemberdayaan Masyarakat dan Desa Kabupaten Jombang. <br>
                                        &nbsp; &nbsp; &nbsp; &nbsp;e.	Usulan BUM Desa yang telah disepakati dalam Musyawarah Desa (Musdes), yang dibuktikan dengan Berita Acara Musdes. <br>
                                        @elseif($usulan->isu_id==912)
                                        &nbsp; &nbsp; a.	a.	Surat Permohonan dari Takmir/Pengurus tempat ibadah dilengkapi dengan Rincian Anggaran Biaya (RAB) dengan persetujuan Kepala Desa; <br>
                                        &nbsp; &nbsp; b.	Surat Keterangan Keberadaan Tempat Ibadah (Masjid/mushola/ gereja/ vihara/pura) dari Kepala Desa; <br>
                                        &nbsp; &nbsp; c.	Daftar susunan Takmir/Pengurus Tempat Ibadah mengetahui Kepala Desa; <br>
                                        &nbsp; &nbsp; d.	Surat Pernyataan Kepala Desa bahwa pada tahun 2021 tidak mendapatkan bantuan dari pemerintah; <br>
                                        &nbsp; &nbsp; e.	Tidak diperbolehkan mengusulkan poin 1a dan 1b pada lokasi atau tempat ibadah yang sama. <br>
                                        @elseif($usulan->isu_id==913)
                                        &nbsp; &nbsp;  a.	Usulan dari Desa untuk Pengadaan Alat Bantu bagi Disabilitas yang ditandatangani oleh Kepala Desa; <br>
                                        &nbsp; &nbsp;  b.	Daftar usulan penerima bantuan Alat bantu Disabilitas yang ditandatangani oleh Kepala Desa. <br>
                                        &nbsp; &nbsp;  c.	Tidak mendapatkan bantuan tahun 2021 dari pemerintah <br>
                                        @elseif($usulan->kamus_id==2096)
                                        &nbsp; &nbsp; a.	Wajib minimal 3 paket diusulkan bagi desa/dusun dengan potensi  serangan OPT tikus; <br>
                                        &nbsp; &nbsp; b.	Berasal dari usulan Poktan (Didukung adanya surat usulan dari Kelompok Tani dengan persetujuan Kepala Desa); <br>
                                        &nbsp; &nbsp; c.	Surat pernyataan akan melaksanakan gerakan pemberantasan secara bergotong royong. <br>
                                        @elseif($usulan->kamus_id==2097)
                                       &nbsp; &nbsp; a.	1 (satu) unit pagupon mencakup areal seluas 10 ha; <br>
                                       &nbsp; &nbsp; b.	Berasal dari usulan Poktan (Didukung adanya surat usulan dari Kelompok Tani dengan persetujuan Kepala Desa); <br>
                                       &nbsp; &nbsp; c.	Surat pernyataan belum mendapatkan bantuan yang sejenis dari Pemerintah pada tahun 2021. <br>
                                       @elseif($usulan->kamus_id==2098)
                                       &nbsp; &nbsp; a.	Wajib diusulkan untuk seluruh desa, minimal 1 paket; <br>
                                       &nbsp; &nbsp;  b.	Berasal dari usulan Poktan (didukung adanya surat usulan dari Kelompok Tani dengan menyetujui Kepala Desa); <br>
                                       &nbsp; &nbsp;  c.	Pupuk Organik/Bokashi/kompos dibeli dari poktan/ gapoktan/UPPO/BUMDes setempat/ terdekat; <br>
                                       &nbsp; &nbsp;  d.	Dosis 500 kg per ha. <br>
                                       @elseif($usulan->kamus_id==2099)
                                        &nbsp; &nbsp; a.	Jaringan irigasi tersier mengalami kerusakan atau belum pernah dibangun; <br>
                                        &nbsp; &nbsp; b.	Dibangun pada lahan pertanian tanaman pangan, perkebunan dan hortikultura; <br>
                                        &nbsp; &nbsp; c.	Berasal dari usulan Poktan (didukung adanya surat usulan dari Kelompok Tani dengan menyetujui Kepala Desa); <br>
                                        &nbsp; &nbsp; d.	Kelompok yang akan mendapat bantuan tidak mendapat bantuan sejenis pada tahun sebelumnya; <br>
                                        &nbsp; &nbsp; e.	Dibangun dengan menggunakan konstruksi beton bertulang campuran 1 PC (Semen) : 2 Pasir : 3 Coral; <br>
                                        &nbsp; &nbsp; f.	Dilengkapi peta lokasi dan photo kondisi saat ini; <br>
                                        &nbsp; &nbsp; g.	Standar harga mengikuti standar harga untuk kegiatan pembangunan sarana dan prasarana fisik tahun 2022 sesuai keputusan Bupati Jombang. <br>
                                        @elseif($usulan->kamus_id==2100)
                                        &nbsp; &nbsp; a. 	Jalan Usaha Tani mengalami kerusakan atau belum pernah dibangun; <br>
                                        &nbsp; &nbsp; b.	Dibangun pada lahan pertanian tanaman pangan, perkebunan dan hortikultura; <br>
                                        &nbsp; &nbsp; c.	Berasal dari usulan Poktan (Didukung adanya surat usulan dari Kelompok Tani dengan menyetujui Kepala Desa); <br>
                                        &nbsp; &nbsp; d.	Kelompok yang akan mendapat bantuan tidak mendapat bantuan sejenis pada tahun sebelumnya; <br>
                                        &nbsp; &nbsp; e.	Pembangunan JUT Lebar Jalan maksimal 3 m; <br>
                                        &nbsp; &nbsp; f.	Dapat dilakukan pembuatan tembok penahan tanah sebagai pendukung pembangunan jalan usaha tani tetapi tidak boleh hanya digunakan pembangunan tembok penahan jalan; <br>
                                        &nbsp; &nbsp; g.	Jalan rabat beton dengan campuran 1 PC (semen) ; 2 Pasir ; 3 Coral (tebal jalan usaha tani menyesuaikan dengan kebutuhan dan kondisi lapangan); [Opsi 1] <br>
                                        &nbsp; &nbsp; h.	Pengerasan jalan dengan Sirtu; [Opsi 2] <br>
                                        &nbsp; &nbsp; i.	Dilengkapi peta lokasi dan photo kondisi saat ini; <br>
                                        &nbsp; &nbsp; j.	Standar harga mengikuti standar harga untuk kegiatan pembangunan sarana dan prasarana fisik tahun 2022 sesuai keputusan Bupati Jombang. <br>
                                        @elseif($usulan->kamus_id==2101)
                                        &nbsp; &nbsp;  a.	Dibangun pada lahan pertanian tanaman pangan, perkebunan dan hortikultura; <br>
                                        &nbsp; &nbsp;  b.	Berasal dari usulan Poktan (didukung adanya surat usulan dari Kelompok Tani dengan menyetujui Kepala Desa); <br>
                                        &nbsp; &nbsp;  c.	Surat pernyataan bahwa pembangunan sumur dangkal dimanfaatkan untuk seluruh anggota kelompok tani mengetahui Kepala Desa; <br>
                                        &nbsp; &nbsp;  d.	Dilengkapi peta lokasi dan photo kondisi saat ini; <br>
                                        &nbsp; &nbsp;  e.	Kelompok yang akan mendapat bantuan tidak mendapat bantuan sejenis pada tahun sebelumnya. <br>
                                        @elseif($usulan->kamus_id==2102)
                                        &nbsp; &nbsp;   a.	Masuk dalam DTKS (Data Terpadu Kesejahteraan Sosial) Pusat/Daerah; atau <br>
                                        &nbsp; &nbsp;   b.	masyarakat miskin yang masuk di dalam Hasil Musdes Kepala Rumah Tangga Perempuan atau Kepala Rumah <br>
                                        &nbsp; &nbsp;   yang suaminya tidak berdaya secara ekonomi (Sakit); <br>
                                        &nbsp; &nbsp;   c.	Maksimal 20 orang per desa. <br>
                                        &nbsp; &nbsp;   d.	Calon Penerima bantuan belum mendapatkan bantuan sejenis dari Pemerintah pada tahun 2020 dan tahun 2021 yang di buktikan dengan surat keterangan dari desa; <br>
                                        &nbsp; &nbsp;   e.	Sudah punya usaha produktif (mracang, mlijo, penjual makanan, penjahit, usaha kue, usaha kerajinan, tukang rosok; <br>
                                        &nbsp; &nbsp;   &nbsp; &nbsp;	<b>Persyaratan administratif :</b> <br>
                                        &nbsp; &nbsp;   a.	Surat Permohonan dari Calon Penerima dan diketahui oleh Kepala Desa Setempat; <br>
                                         &nbsp; &nbsp;  b.	Foto Copy KTP dan KK Calon Penerima; <br>
                                         &nbsp; &nbsp;  c.	Surat Keterangan Desa bahwa calon Penerima Bantuan merupakan orang yang masuk dalam DTKS Pusat/Daerah atau masyarakat miskin dengan ditunjukkan hasil Berita Acara Hasil Musdes dan lampiran daftar nama DTKS calon Penerima; <br>
                                         &nbsp; &nbsp;  d.	Surat Keterangan bagi calon penerima bantuan yang bukan merupakan kepala rumah tangga perempuan (Janda) dan memiliki suami namun tidak berdaya secara ekonomi (sakit); <br>
                                         &nbsp; &nbsp;  e.	Foto calon penerima bantuan beserta usaha yang sudah dijalani; <br>
                                         &nbsp; &nbsp;  f.	Rencana Alokasi Belanja (RAB) yang akan dibantukan (Berupa alat tidak barang/bahan habis pakai), Misal sepeda, etalase tetapi bukan untuk minyak goreng, tepung dsb; <br>
                                         &nbsp; &nbsp;  g.	Surat Keterangan Usaha dari Kepala Desa. <br>


                                        @endif
                                        @endif

                                    </td>
                                </tr>


                            </tbody>
                        </table>
                    </td>
                    <td style="font-size: 12px " valign="top" width="20%">

                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tbody>
                                <tr>
                                    <td style="font-size: 12px" valign="top" colspan="3" align="center"> &nbsp;<b>Verifikasi Data</b> </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px" valign="top" colspan="3"> &nbsp;{{$usulan->kamus->skpd->SKPD_NAMA}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>

                    </tr>

                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>2</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Lokasi Keg</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td colspan="4" style="font-size: 12px">
                            &nbsp; {{$rk->penerima_lokasi}}
                           
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>3</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Keluaran / </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Volume</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px" valign="top">  &nbsp;
                        <?php
                        $qty = ($rk->penerima_volume)?$rk->penerima_volume:1;
                        if($rk->kamus_id==24){
                            $qty=1;
                        }
                    ?>
                        @if ($usulan->kamus_id==2029)
                            {{$rk->penerima_volume}}  {{$usulan->satuan}}
                        @elseif($usulan->kamus_id==2098)
                        {{ number_format($rk->penerima_rab/2000,0,',','.') }} Kg
                        @elseif($usulan->kamus_id==2096)
                        {{ number_format($rk->penerima_rab/1000000,0,',','.') }} Paket
                        @elseif($usulan->kamus_id==2097)
                        {{ number_format($rk->penerima_rab/6000000,0,',','.') }} Unit
                        @elseif($usulan->kamus_id==2071)
                        {{(float)$rk->penerima_volume*2000}}  {{$usulan->satuan}}
                        @elseif($usulan->kamus_id==24)
                        {{ number_format($rk->penerima_rab/2500,0,',','.') }} Kg
                        @else
                            @if($rk->kamus_id==32)
                            <?php 
                            $sar = explode(',',$rk->penerima_sarpras);
                            $str='';
                            for ($i=0; $i < count($sar); $i++){
                              if($sar[$i]==1){
                            $str.='&nbsp; Personal Computer (PC)';
                          }
                          if($sar[$i]==2){
                            $str.='&nbsp;Printer';
                          }
                          if($sar[$i]==3){
                            $str.='&nbsp;Scanner';
                          }
                          if($sar[$i]==4){
                            $str.='&nbsp;Anjungan';
                          }
                          }
                            ?>
            
                            {!!$str!!}
                           
                            @else
                                {{ $qty }} {{$usulan->satuan}}

                                @if($rk->kamus_id==16 ||$rk->kamus_id==17)
                                ({{ $rk->penerima_sarpras}})
                                @endif
                            @endif
                        @endif
                        {{-- @if ($usulan->isu_id==120 )
                         1 {{$usulan->satuan}}
                         @elseif($usulan->isu_id==127)
                         1 Kegiatan
                         @elseif($usulan->isu_id==121)
                            @if ($usulan->kamus_id==700)
                            1 Kegiatan
                            @else

                            1 Orang
                            @endif
                         @elseif($usulan->isu_id==129)
                         1 Acara
                         @elseif($usulan->isu_id==130||$usulan->isu_id==123)
                         1 Kelompok
                         @elseif ($usulan->kamus_id==892 || $usulan->kamus_id==893 || $usulan->kamus_id==899 || $usulan->kamus_id==900|| $usulan->kamus_id==901|| $usulan->kamus_id==902|| $usulan->kamus_id==903|| $usulan->kamus_id==904|| $usulan->kamus_id==905|| $usulan->kamus_id==911)
                         {{$rk->penerima_volume}}  {{$usulan->satuan}}
                         @elseif($usulan->isu_id==132)
                         1 paket
                         @elseif($usulan->isu_id==124|| $usulan->isu_id==125)
                         {{$rk->penerima_volume}} {{$usulan->satuan}}
                         @else
                         1 {{$usulan->satuan}}
                        @endif --}}
                    </td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>4</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Penerima</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Manfaat</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px" valign="top">
                        &nbsp;
                        <!-- {{$usulan->isu_id}} -->
                    @if ($usulan->isu_id==900 || $usulan->isu_id==907 || $usulan->isu_id==901)
                            @if ($usulan->kamus_id==2077||$usulan->kamus_id==2078)
                            Nama {{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}. Status {{$rk->DTKS}}
                            @elseif($usulan->kamus_id==2084)
                                {{-- Nama  Penerima :{{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}. No SK  {{$rk->penerima_sk}} --}}
                            @else
                            Nama {{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}
                            @endif
                    @elseif(in_array($usulan->kamus_id,[2080,2082,2083]))
                        Nama : {{$rk->penerima_nama}}
                    @elseif($usulan->isu_id==913)
                        Nama : {{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}
                    @elseif($usulan->kamus_id==2079)
                        @php
                            $brg=explode(",",$rk->PENERIMA_BARANG)
                        @endphp
                        Nama : {{$rk->penerima_nama}}. Barang :
                        @for ($i = 0; $i < count($brg); $i++)
                            @if($brg[$i]==1)
                            Personal Computer (PC) ,
                            @elseif($brg[$i]==2)
                            Printer,
                            @else
                            Scanner,
                            @endif
                        @endfor
                    @elseif($usulan->kamus_id==2081)
                        Nama : {{$rk->penerima_nama}} Titik: {{$rk->penerima_volume}}
                    @elseif($usulan->isu_id==850)
                        Nama : {{$rk->penerima_nama}}
                    @elseif($usulan->isu_id==910)
                        Nama Kegiatan :{{$rk->penerima_nama}}
                    @elseif($usulan->isu_id==909)
                        Nama Acara :{{$rk->penerima_nama}} . Jenis Sarana : {{$rk->PENERIMA_JENIS_SARPRAS}}
                    @elseif($usulan->isu_id==912)
                        Nama  Penerima :{{$rk->penerima_nama}}. No SK Kemenag {{$rk->penerima_sk}}  @if ($usulan->kamus_id==2090). Jenis : {{$rk->PENERIMA_JENIS}}  @else . Jenis Sarpras {{$rk->PENERIMA_JENIS_SARPRAS}} @endif
                    @elseif($usulan->isu_id==908)
                        Nama Paud :{{$rk->penerima_nama}}. Jenis Paud :{{$rk->PENERIMA_JENIS_PAUD}} . NO Ijin Operasional {{$rk->penerima_sk}}
                    @elseif($usulan->isu_id==920)
                        Nama  :{{$rk->penerima_nama}}. NIK : {{$rk->penerima_nik}}. Jenis Usaha :{{$rk->penerima_jenis_usaha}} . Jenis Sarpras {{$rk->PENERIMA_SARPRAS}}
                    @elseif($usulan->isu_id==818 || $usulan->isu_id==819 || $usulan->isu_id==145 || $usulan->isu_id==820 ||$usulan->kamus_id==2097||$usulan->kamus_id==2098||$usulan->kamus_id==2101)
                        Nama  Poktan:{{$rk->penerima_nama}}. SK/BHI : {{$rk->penerima_sk}}.
                    @else
                        Nama : {{$rk->penerima_nama}}
                    @endif
                    <!--  elseif($usulan->isu_id==825)
                        Nama Kelompok :{{$rk->penerima_nama}}. Nama Alat {{$rk->PENERIMA_ALAT}} -->
                    </td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>5</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Manfaat </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Kegiatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px" valign="top">  &nbsp; {{$usulan->manfaat}}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>6</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Usulan </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Anggaran</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                
                                <tbody>
                                    <tr>
                                    <td style="font-size: 12px" width="35%">  &nbsp;Rp {{ number_format($rk->penerima_rab*$qty,0,',','.') }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 7px" width="35%">&nbsp; *Persetujuan	Kepala Dusun utk Bid Praswil,</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 7px" width="35%"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ketua Poktan utk Bid Ekonomi,</td>
                                    </tr>
                                    {{-- <tr>
                                        <td style="font-size: 7px" width="35%"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ketua Grup Kesenian utk Alat Seni</td>
                                    </tr> --}}
                                    <tr>
                                        <td style="font-size: 7px" width="35%"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ketua Ta'mir/Pengelola  utk tempat ibadah</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 7px" width="35%"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kepala Sekolah utk APE PAUD</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"><center>Kepala Desa {{ucwords(strtolower($desa->desa_nama))}}</center></td>
                                    </tr>
                                    {{-- @if($usulan->user->kelurahan->TTD<>null)
                                    <tr>
                                        <td style="font-size: 12px" width="35%">
                                            <center><img src="{{ url('/').$usulan->user->kelurahan->TTD }}" width="70px" height="70px"></center>
                                        </td>
                                    </tr>
                                    @else --}}
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    {{-- @endif --}}
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="35%"><center>
                                            @if (!empty($desa->desa_lurah))
                                            ({{ucwords(strtolower($desa->desa_lurah))}})
                                            @else
                                            (................................................)
                                            @endif

                                        </center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px"  valign="top" colspan="2">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"><center>Kepala/Ketua*......................................</center></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>(................................................)</center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH KECAMATAN
                        </b>   </center></td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="12%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>7</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Catatan</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Kecamatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" colspan="2" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="35%">..................................................................................................................................</td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%">..................................................................................................................................</td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%">  &nbsp;Anggaran Rp.............................................. Volume.............................................. </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp;<img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Surat Proposal Per Desa</td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top" colspan="2">

                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"><center>Camat {{ucwords(strtolower($kec->kecamatan_nama))}}</center></td>
                                    </tr>
                                    {{-- @if($usulan->TGL_USULAN_CATATANKEC<>null&&$usulan->user->kelurahan->kecamatan->TTD<>null)
                                    <tr>
                                        <td style="font-size: 12px" width="35%">
                                            <center><img src="{{ url('/').$usulan->user->kelurahan->kecamatan->TTD }}" width="70px" height="70px"></center>
                                        </td>
                                    </tr>
                                    @else --}}
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    {{-- <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr> --}}
                                    {{-- @endif --}}
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                            @if (!empty($kec->kecamatan_camat))
                                            ({{ucwords(strtolower($kec->kecamatan_camat))}})
                                            @else
                                            (................................................)
                                            @endif

                                        </center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH PERANGKAT DAERAH  VERIFIKATOR
                        </b>   </center></td>
                    </tr>
                    <tr >
                        <td colspan="3" style="font-size: 12px; padding-bottom: 20px;padding-top: 3px;" valign="top" >
                                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tbody>
                                                <tr>
                                                    <td style="50px" >&nbsp;<b>8 Persetujuan PD</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Disetujui &nbsp; <img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Belum disetujui</td>
                                                </tr>
                                                <tr>
                                                    <td width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Anggaran Rp......................................Volume......................................</td>
                                                </tr>
                                        </tbody>
                                    </table>
                        </td>
                        <td style="font-size: 12px " valign="top" colspan="2" rowspan="2">

                                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                    <tbody>
                                        <tr>
                                            <td style="font-size: 12px" width="30%"><center>PD &nbsp;{{$skpd_nama->skpd_nama}}</center></td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 12px; padding-bottom:10px;" width="30%"><center>
                                               
                                                (................................................)
                                            </center></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="font-size: 12px; padding-bottom: 20px;" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                        <tr>
                                            <td style="50px" >&nbsp;<b>9 Catatan PD</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: ................................................................................................................</td>
                                        </tr>
                                        <tr>
                                            <td width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;..................................................................................................................</td>
                                        </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH BAPPEDA
                        </b>   </center></td>
                    </tr>

                <tr>
                    <td colspan="3" style="font-size: 12px; padding-bottom: 20px;padding-top: 3px;" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                    <tbody>
                                            <tr>
                                                <td style="50px" >&nbsp;<b>10 Persetujuan </b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Disetujui &nbsp; <img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Belum disetujui</td>
                                            </tr>
                                            <tr>
                                                <td width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Bappeda</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Anggaran Rp.......................................Volume.......................................</td>
                                            </tr>
                                    </tbody>
                                </table>
                    </td>
                    <td style="font-size: 12px" valign="top" colspan="2" rowspan="2">

                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"><center>Bappeda&nbsp;{{ucwords(strtolower($nama_bidang))}}</center></td>
                                    </tr>

                                    {{-- @if($usulan->TGL_USULAN_CATATANBIDANG<>null&&$usulan->kamus->isu->bidang->TTD<>null)
                                    <tr>
                                        <td style="font-size: 12px" width="35%">
                                            <center><img src="{{ url('/').$usulan->kamus->isu->bidang->TTD }}" width="70px" height="70px"></center>
                                        </td>
                                    </tr>
                                    @else --}}
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    {{-- @endif --}}
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                            {{-- @if (!empty($usulan->kamus->isu->bidang->NAMA_KABID))
                                            ({{ucwords(strtolower($usulan->kamus->isu->bidang->NAMA_KABID))}})
                                            @else --}}
                                            (................................................)
                                            {{-- @endif --}}
                                           
                                        </center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                </tr>
                <tr>
                    <td colspan="3" style="font-size: 12px; padding-bottom: 20px;" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tbody>
                                    <tr>
                                        <td style="50px" >&nbsp;<b>11 Catatan Bappeda</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: ...............................................................................................................</td>
                                    </tr>
                                    <tr>
                                        <td width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;...............................................................................................................</td>
                                    </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                        {{-- <tr>
                            <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                                    DISEPAKATI DALAM FORUM PERANGKAT DAERAH
                            </b>   </center></td>
                        </tr>
                        <tr>
                            <td colspan="5">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                            <tbody>
                                                <tr>
                                                    <td style="font-size: 12px" width="25%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Disetujui &nbsp; </td>
                                                    <td style="font-size: 12px" width="30%"><img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Belum disetujui</td>
                                                </tr>
                                                <tr>
                                                    <td  style="font-size: 12px" width="30%">&nbsp;&nbsp;&nbsp;&nbsp;Anggaran Rp ..........................................Volume.............................</td>
                                                    <td style="font-size: 12px">...........................................................................................................</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" style="font-size: 12px" width="30%">&nbsp;&nbsp;&nbsp;&nbsp;Catatan..............................................................................................</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                <tbody>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%"><center>Delegasi Kecamatan, </center></td>
                                                        <td style="font-size: 12px" width="30%"><center>Perwakilan PD, </center></td>
                                                        <td style="font-size: 12px" width="30%"><center>Perwakilan Bappeda, </center></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                                
                                                            (................................................)

                                                        </center></td>
                                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                                
                                                            (................................................)
                                                        </center></td>
                                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                                
                                                            (................................................)
                                                        </center></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                            </td>
                        </tr> --}}
                </tbody>
            </table>
            <br>
       <small> Catatan : Hasil Kertas Kerja disepakati dan dituangkan dalam berita acara forum perangkat daerah</small>
         </div>
         <?php if($no2 != $jml){ ?>  
         <div  style="page-break-after: always;" ></div>
         <?php  } ?>

    </body></html>
</div>
    @endforeach

@extends('component.layout')

@section('content')
<section class="page--header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-4 col-sm-12 col-xs-12">
        <h2 class="page--title h5">{{ $data['title'] }}</h2>
        <ul class="breadcrumb">
          <li class="breadcrumb-item active"><span>{{ $data['smallTitle'] }}</span></li>
        </ul>
      </div>

      <div class="col-md-2 col-sm-12 col-xs-12">
            <select id="tahun" name="tahun"  class="form-control" onchange="window.location.href='?sts={{app('request')->sts}}&tahun='+$(this).val()">
              @for ($i = 2020; $i < date('Y')+3; $i++)
                  
              <option  value="{{$i}}"   @if ($data['tahunAktif']==$i) selected
                @endif >{{$i}}</option>
              @endfor
            </select>
    </div>
  </div>
</section>

  <section class="main--content">
    <div class="row gutter-20">
    
      <div class="col-md-12">
        <div class="loading" align="center" style="display:none;">
          <img src="{!! asset('assets/img/loading.gif') !!}" width="40%">
        </div>

        <div class="main-layer">
         

        <div class="panel">
          <div class="panel-content panel-main">
            <div class="row">
              <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
                <a  class="btn btn-sm btn-rounded btn-primary " href="{{route('proposal')}}?id={{base64_encode(Auth::getUser()->desa_id)}}&tahun={{$data['tahunAktif']}}" target="_blank">
                  <i class="fa fa-print"></i> &nbsp; Cetak Proposal
                </a>
              </div>

              <div class="col-md-8 col-sm-8 col-xs-12 main-layer panelSearch m-b-10 d-none">
                  <div class="form-inline pos-absolute right-10">
                      <div class="form-group">
                          <select class="form-control-sm form-control input-s-sm inline v-middle option-search" id="search-option">
                          </select>
                      </div>
                      <div class="form-group">
                          <input type="text" class="form-control-sm form-control" placeholder="Search" id="search">
                      </div>
                  </div>
              </div>
              <div class='clearfix'></div>

              <div  class="col-md-12 p-0">
                <table id="data-table" class="display table-bordered table-hover table-striped">
                  <thead>
                      <tr>
                          <th >No</th>
                          <th>Aksi</th>
                          <th>Penerima</th>
                          <th>Isu</th>
                          <th>Usulan</th>
                          <th>Jml</th>
                          {{-- <th>Qty</th> --}}
                          <th>Total</th>
                          <th>Status Approve</th>
                          <th>File Pendukung</th>
                          <th>Catatan</th>
                      </tr>
                  </thead>
                </table>
              </div>
              <div class='clearfix'></div>

            </div>
          </div>
        </div>

        

      </div>
      </div>
      <div class="col-12 other-page"></div>
      <div class="col-12 modal-dialog"></div>
    </div>
  </section>
@stop


<div id="qr2" style="display: none;"></div>
@section('extended_js')
<script src="{{ asset('js/qrcode.js') }}"></script>
  <script type="text/javascript">
  var t = $('#data-table').DataTable( {
        "scrollX": true,
        "pageLength": 5,
        "lengthMenu": [[5,10, 25, 50, 100], [5,10, 25, 50, 100]],
        "processing": true,
        "serverSide": true,
        "autoWidth": false,
        "ajax": {
            "url": "{!!route('usulanDatagrid')!!}?is_all=1&sts={{base64_decode(app('request')->sts)}}&tahun={{app('request')->tahun}}&rekap=1",
            "type": "POST"
        }, 
        "columnDefs": [
            { width: 20, targets: 0 },
            { width: 80, targets: 1 },
            { width: 150, targets: 2 },
            { width: 200, targets: 3 },
            { width: 250, targets: 4 },
            { width: 40, targets:5 },
            { width: 70, targets: 6 },
      
            { width: 120, targets: 7 },
            { width: 100, targets: 8 },
            { width: 120, targets: 9 },
            // { width: 70, targets: 10 },  
            // { width: 100, targets: 11 },
        ],
        // "order": [[ 1, 'asc' ]],
        // "lengthMenu": [[10, 25, 50, -1], [5,10, 25, 50, 100]],
        "columns": [
            { "data": null,"class":"number", orderable: false, searchable: false },
            { "data": "menu", "class":"center", orderable: false, searchable: false },
            { "data": "nama_penerima", name:"data_penerima.penerima_nama"},
            { "data": "isu_nama",name:"reff_isu.isu_nama" },
            { "data": "kamus_nama", name:"reff_kamus.kamus_nama" },
            { "data": "usulan_volume"  },
            // { "data": "usulan_qty"  },
            { "data": "nominal", name:"data_usulan.subtotal"   },
            { "data": "status",  searchable:false, orderable:false },
            { "data": "file", searchable:false, orderable:false },
            { "data": "catatan" , searchable:false, orderable:false},
        ]
    } );

 

      t.on( 'draw.dt', function () {
        var PageInfo = $('#data-table').DataTable().page.info();
            t.column(0, { page: 'current' }).nodes().each( function (cell, i) {
                cell.innerHTML = i + 1 + PageInfo.start;
            } );
        });

        function cetak(rowIndex) {
            var qrDiv = document.getElementById('qr2')
            var qrCode = new QRCode(
                qrDiv,
                {
                    text: '{{url('/').'/view?v='.base64_encode(date('dmYhis'))}}',
                    width: 150,
                    height: 150,
                    onSuccess: (value) => {
                        // console.log('value',value);
                    }
                }
            );
            var src = qrDiv.children[0].toDataURL("image/png");

            var rowData = rowIndex;
            $.ajax({
                    url: "{{route('genqr')}}",
                    type: 'POST',
                    data: {id:rowData,usulan_qr:src},
                }).done(function(data) {
                    window.open('{{route("cetakpdf")}}?f='+btoa(rowData));
                });
        }
  </script>
@stop

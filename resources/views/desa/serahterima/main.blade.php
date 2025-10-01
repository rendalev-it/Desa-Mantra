@extends('component.layout')

@section('extended_css')
@stop

@section('content')
  <section class="page--header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-6">
          <h2 class="page--title h5">{{ $data['title'] }}</h2>
          <ul class="breadcrumb">
            <li class="breadcrumb-item active"><span>{{ $data['smallTitle'] }}</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="main--content">
    <div class="row gutter-20">
      <div class="col-md-12">
        <div class="loading" align="center" style="display:none;">
          <img src="{!! asset('assets/img/loading.gif') !!}" width="40%">
        </div>

        <div class="panel main-layer">
          <div class="panel-content panel-main">
            <div class="row">
              <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
               <select name="skpd_id" id="skpd_id" class="form-control">
                @if(app('request')->pd=='')
                 <option value="">--Pilih OPD--</option>
                 @endif
                 @foreach ($skpd as $s)
                 <option @if(app('request')->pd==$s->skpd_id) selected @endif value="{{$s->skpd_id}}">{{$s->skpd_nama}}</option>
                 @endforeach
               </select>
              </div>
              @if(app('request')->pd)
              <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
                <button onclick="Kosong()" type="button" class="btn btn-sm btn-rounded btn-primary btn-print">
                  <i class="fa fa-print"></i> &nbsp; CETAK {{ $data['title'] }}
                </button>
              </div>
              @endif
             
              <div class='clearfix'></div>

              <div  class="col-md-12 p-0">
                  <div class="table-responsive" style="padding:10px;">
                      <table  class="table-bordered table"  >
                        <thead>
                          <tr>
                            <th >NO</th>
                            <th >USULAN</th>
                            <th >PENERIMA</th>
                            <th>PERSYARATAN</th>
                            <th >KECAMATAN</th>
                            <th >PERANGKAT DAERAH</th>
                            <th >BAPPEDA</th>
                          </tr>
                        </thead>
                        <tbody>
                          
                          @foreach ($usulan as $i=>$u)
                                <?php
                                $i++;
                                  $penerima = App\Models\Penerima::where('usulan_id',$u->usulan_id)->get();
                                ?>
                                @foreach ($penerima as $i2=>$p)
                                  <?php
                                  $i3=0;
                                    $persyaratan = App\Models\Persyaratan::where('isu_id',$u->isu_id)->get();
                                  ?>
                                  @foreach ( $persyaratan as $per)
                                <?php 
                                $i3++;
                                ?>

                                  <tr>
                                    <td >{{(++$i2==1)?$i:''}}</td>
                                    <td>{{($i2==1)?$u->kamus_nama:''}}</td>
                                    <td>{{($i3==1)?$p->penerima_nama:''}}</td>
                                    <td> {{$per->persyaratan_nama}} </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                  </tr>
                              @endforeach
                            @endforeach
                          @endforeach
                        </tbody>
                       
                      </table>
                      <table width="100%">
                        <tr>
                          <td>
                            {{ $usulan->links() }}
                        </td>
                        </tr>
                      </table>
                  </div>
                 
              </div>
              <div class='clearfix'></div>

            </div>
          </div>
        </div>
      </div>
      <div class="col-12 other-page"></div>
      <div class="col-12 modal-dialog"></div>
    </div>
  </section>
@stop

@section('extended_js')
  <script type="text/javascript">
  
$('#skpd_id').on('change',function () {
  $this=$(this);
  if($this.val()!=''){
    window.location.href="{{route('serah-terima')}}?pd="+$this.val();
  }
})

$('.btn-print').on('click',function () {
  window.open('{{route('cetak-serah-terima')}}?pd={{app('request')->pd}}');
})
   
  </script>
@stop
